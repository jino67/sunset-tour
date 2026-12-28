<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Code promo attribué à un bénéficiaire (commercial, partenaire, influenceur…).
 *
 * Deux usages à la fois : une réduction pour le client, et le suivi de qui
 * rapporte des réservations. D'où la réduction à 0 % permise : le code sert
 * alors seulement au suivi.
 *
 * Règles du cahier des charges :
 *  - la casse est ignorée : le code est rangé en majuscules ;
 *  - la réduction s'applique PAR PLACE, et seulement aux formules prévues ;
 *  - une utilisation ne compte qu'une fois la réservation confirmée, et une
 *    annulation la libère ;
 *  - un code déjà utilisé ne se supprime pas, il se désactive.
 */
class CodePromo extends Model
{
    protected $table = 'codes_promo';

    public const TYPES_DEFAUT = ['Commercial', "Apporteur d'affaires", 'Partenaire', 'Influenceur', 'Autre'];

    public const REDUCTIONS = [
        'pourcentage' => 'Pourcentage (%)',
        'montant' => 'Montant fixe par place (FCFA)',
    ];

    public const STATUTS = [
        'actif' => 'Actif',
        'inactif' => 'Inactif',
        'programme' => 'Pas encore valable',
        'expire' => 'Expiré',
        'epuise' => 'Épuisé',
    ];

    protected $fillable = [
        'code', 'type_beneficiaire', 'beneficiaire', 'telephone', 'email',
        'reduction_type', 'reduction_valeur', 'formules', 'date_debut', 'date_fin',
        'max_utilisations', 'actif', 'note', 'commercial_id',
    ];

    protected function casts(): array
    {
        return [
            'formules' => 'array',
            'date_debut' => 'date',
            'date_fin' => 'date',
            'actif' => 'boolean',
            'reduction_valeur' => 'integer',
            'max_utilisations' => 'integer',
        ];
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function journal()
    {
        return $this->hasMany(CodePromoJournal::class)->latest('created_at');
    }

    // ─── Code ────────────────────────────────────────────────────────────────

    /** « carolle 10 » et « Carolle10 » désignent le même code. */
    public static function normaliser(?string $saisie): string
    {
        return mb_strtoupper(preg_replace('/\s+/u', '', trim((string) $saisie)) ?? '');
    }

    public static function trouver(?string $saisie): ?self
    {
        $code = self::normaliser($saisie);

        return $code === '' ? null : static::where('code', $code)->first();
    }

    /**
     * Code libre construit sur une base (préfixe, nom du bénéficiaire) :
     * « Awa Kouamé » donne AWAKOUAME, puis AWAKOUAME2 s'il est pris.
     */
    public static function genererDepuis(string $base, ?string $prefixe = null): string
    {
        $racine = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($base)) ?? '');
        $racine = substr($racine, 0, 16);
        $prefixe = $prefixe ? rtrim(self::normaliser($prefixe), '-').'-' : '';

        if ($racine === '') {
            $racine = strtoupper(Str::random(5));
        }

        $code = $prefixe.$racine;
        $n = 2;
        while (static::where('code', $code)->exists()) {
            $code = $prefixe.$racine.$n++;
        }

        return substr($code, 0, 40);
    }

    // ─── Types de bénéficiaire ───────────────────────────────────────────────

    /** Les types proposés, plus ceux encore portés par un code (un type retiré reste filtrable). */
    public static function types(): array
    {
        $enregistres = Reglage::typesBeneficiaire();
        $utilises = static::query()->distinct()->pluck('type_beneficiaire')->all();

        return array_values(array_unique(array_merge($enregistres, $utilises)));
    }

    // ─── Réduction ───────────────────────────────────────────────────────────

    /** La formule (le pass) est-elle couverte par ce code ? */
    public function concerne(?int $offreId): bool
    {
        if ($this->formules === null) {
            return true;
        }

        return $offreId !== null && in_array($offreId, array_map('intval', $this->formules), true);
    }

    /** Réduction sur UNE place d'un prix donné, arrondie au franc. */
    public function reductionSurPlace(int $prix): int
    {
        if ($this->reduction_type === 'montant') {
            return min($this->reduction_valeur, $prix);
        }

        return (int) round($prix * min(100, $this->reduction_valeur) / 100);
    }

    public function reductionLibelle(): string
    {
        if ($this->reduction_valeur === 0) {
            return '0 % (suivi seul)';
        }

        return $this->reduction_type === 'montant'
            ? '-'.number_format($this->reduction_valeur, 0, ',', ' ').' FCFA par place'
            : '-'.$this->reduction_valeur.' %';
    }

    /** Version courte, pour le message au client : « -10 % », « -5 000 FCFA ». */
    public function reductionCourte(): string
    {
        return $this->reduction_type === 'montant'
            ? '-'.number_format($this->reduction_valeur, 0, ',', ' ').' FCFA par place'
            : '-'.$this->reduction_valeur.' %';
    }

    public function formulesLibelle(): string
    {
        if ($this->formules === null) {
            return 'Toutes';
        }

        $titres = Offre::whereIn('id', $this->formules)->orderBy('ordre')->pluck('titre')->all();

        return $titres === [] ? 'Aucune' : implode(', ', $titres);
    }

    // ─── Validité ────────────────────────────────────────────────────────────

    /** Réservations qui comptent : confirmées. Une annulation libère l'utilisation. */
    public function utilisations(): int
    {
        return $this->reservations()->where('statut', 'confirmee')->count();
    }

    public function estUtilise(): bool
    {
        return $this->reservations()->exists();
    }

    /**
     * Pourquoi le code est refusé en dehors de toute formule, ou null s'il est
     * utilisable. Le contrôle de formule se fait au calcul du tarif.
     */
    public function refus(): ?string
    {
        $aujourdhui = now()->startOfDay();

        if (! $this->actif) {
            return 'Ce code n\'est plus actif.';
        }
        if ($this->date_debut && $this->date_debut->gt($aujourdhui)) {
            return 'Ce code n\'est pas encore valable.';
        }
        if ($this->date_fin && $this->date_fin->lt($aujourdhui)) {
            return 'Code expiré.';
        }
        if ($this->max_utilisations !== null && $this->utilisations() >= $this->max_utilisations) {
            return 'Nombre d\'utilisations atteint.';
        }

        return null;
    }

    public function statut(?int $utilisations = null): string
    {
        $aujourdhui = now()->startOfDay();

        return match (true) {
            ! $this->actif => 'inactif',
            $this->date_fin && $this->date_fin->lt($aujourdhui) => 'expire',
            $this->date_debut && $this->date_debut->gt($aujourdhui) => 'programme',
            $this->max_utilisations !== null && ($utilisations ?? $this->utilisations()) >= $this->max_utilisations => 'epuise',
            default => 'actif',
        };
    }

    public function statutLibelle(?int $utilisations = null): string
    {
        return self::STATUTS[$this->statut($utilisations)];
    }

    public function statutBadge(?int $utilisations = null): string
    {
        return match ($this->statut($utilisations)) {
            'actif' => 'bg-lagoongreen-600/10 text-lagoongreen-700',
            'programme' => 'bg-sunset-amber/20 text-lagoon-900',
            default => 'bg-lagoon-900/5 text-lagoon-800/60',
        };
    }

    public function periodeLibelle(): string
    {
        $du = $this->date_debut?->format('d/m/Y');
        $au = $this->date_fin?->format('d/m/Y');

        return match (true) {
            $du && $au => "Du $du au $au",
            (bool) $du => "À partir du $du",
            (bool) $au => "Jusqu'au $au",
            default => 'Sans limite de date',
        };
    }

    /** Lien à partager : le formulaire de réservation s'ouvre avec le code appliqué. */
    public function lienReservation(): string
    {
        return route('reserver', ['promo' => $this->code]);
    }

    // ─── Filtres ─────────────────────────────────────────────────────────────

    public function scopeRecherche(Builder $q, ?string $terme): Builder
    {
        $terme = trim((string) $terme);

        return $terme === '' ? $q : $q->where(fn ($q) => $q
            ->where('code', 'like', '%'.self::normaliser($terme).'%')
            ->orWhere('beneficiaire', 'like', '%'.$terme.'%')
            ->orWhere('email', 'like', '%'.$terme.'%')
            ->orWhere('telephone', 'like', '%'.$terme.'%'));
    }

    /** Codes valables au moins un jour de la période [du, au]. */
    public function scopeValablesEntre(Builder $q, ?string $du, ?string $au): Builder
    {
        return $q
            ->when($au, fn ($q) => $q->where(fn ($q) => $q->whereNull('date_debut')->orWhereDate('date_debut', '<=', $au)))
            ->when($du, fn ($q) => $q->where(fn ($q) => $q->whereNull('date_fin')->orWhereDate('date_fin', '>=', $du)));
    }

    public function scopeStatut(Builder $q, ?string $statut): Builder
    {
        $aujourdhui = now()->toDateString();

        return match ($statut) {
            'actif' => $q->where('actif', true)
                ->where(fn ($q) => $q->whereNull('date_fin')->orWhereDate('date_fin', '>=', $aujourdhui))
                ->where(fn ($q) => $q->whereNull('date_debut')->orWhereDate('date_debut', '<=', $aujourdhui)),
            'inactif' => $q->where('actif', false),
            'expire' => $q->where('actif', true)->whereDate('date_fin', '<', $aujourdhui),
            'programme' => $q->where('actif', true)->whereDate('date_debut', '>', $aujourdhui),
            default => $q,
        };
    }
}
