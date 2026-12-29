<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $fillable = [
        'reference',
        'code_paiement',
        'code_envoye_le',
        'solde_le',
        'solde_par',
        'croisiere_id',
        'croisiere_libelle',
        'offre_id',
        'code_promo_id',
        'code_promo',
        'promo_beneficiaire',
        'montant_initial',
        'reduction_promo',
        'pass_libelle',
        'nom',
        'prenom',
        'telephone',
        'email',
        'nombre_personnes',
        'nombre_adultes',
        'nombre_enfants',
        'commentaire',
        'moyen_paiement',
        'montant',
        'statut',
        'paiement_statut',
        'paiement_reference',
        'paiement_reseau',
        'paiement_telephone',
        'places_decomptees',
        'source',
        'notes',
        'qr_token',
        'embarque_le',
        'embarque_par',
        'recap_envoye_le',
    ];

    protected $casts = [
        'nombre_personnes' => 'integer',
        'nombre_adultes' => 'integer',
        'nombre_enfants' => 'integer',
        'montant_initial' => 'integer',
        'reduction_promo' => 'integer',
        'montant' => 'integer',
        'places_decomptees' => 'boolean',
        'embarque_le' => 'datetime',
        'recap_envoye_le' => 'datetime',
        'code_envoye_le' => 'datetime',
        'solde_le' => 'datetime',
    ];

    /**
     * Alphabet des codes de paiement : sans O ni 0, sans I ni 1, les
     * caractères qu'on confond en recopiant un code depuis un SMS.
     */
    public const ALPHABET_CODE = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Code de paiement court, façon ST-7K4P9. Il ne doit pas non plus
     * coïncider avec une référence de réservation, qui a la même forme.
     */
    public static function genererCodePaiement(): string
    {
        do {
            $code = 'ST-';
            for ($i = 0; $i < 5; $i++) {
                $code .= self::ALPHABET_CODE[random_int(0, strlen(self::ALPHABET_CODE) - 1)];
            }
        } while (static::where('code_paiement', $code)->orWhere('reference', $code)->exists());

        return $code;
    }

    /**
     * Normalise une saisie de code : casse, espaces, tiret oublié. « st 7k4p9 »
     * et « ST7K4P9 » désignent le même code.
     */
    public static function normaliserCode(string $saisie): string
    {
        $brut = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $saisie) ?? '');
        if (str_starts_with($brut, 'ST')) {
            $brut = substr($brut, 2);
        }

        return 'ST-'.substr($brut, 0, 8);
    }

    public const STATUTS = [
        'en_attente' => 'En attente',
        'confirmee' => 'Confirmée',
        'annulee' => 'Annulée',
    ];

    /**
     * Etat du reglement, seul vocabulaire admis pour `paiement_statut`.
     *
     * Le back-office ecrivait autrefois `paye`, la passerelle `payee` : une
     * reservation payee en ligne s'imprimait alors en proforma, et l'enregistrer
     * depuis sa fiche la faisait retomber en « Non paye ». Une seule liste,
     * partagee par le formulaire, la facture et la passerelle, evite que cela
     * revienne.
     */
    public const PAIEMENT_STATUTS = [
        'non_paye' => 'Non payé',
        'en_cours' => 'Paiement en cours',
        'acompte' => 'Acompte versé',
        'payee' => 'Payé',
        'echec' => 'Paiement échoué',
    ];

    public function croisiere()
    {
        return $this->belongsTo(Croisiere::class);
    }

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function codePromo()
    {
        return $this->belongsTo(CodePromo::class);
    }

    /** Bénéficiaire du code utilisé : la copie faite à la réservation, sinon le code actuel. */
    public function beneficiairePromo(): ?string
    {
        return $this->promo_beneficiaire ?: $this->codePromo?->beneficiaire;
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class)->orderBy('created_at');
    }

    /**
     * Total deja encaisse. Deduit des versements, jamais stocke : une somme
     * recopiee dans une colonne finit par diverger de ses lignes.
     */
    public function montantPaye(): int
    {
        return (int) $this->paiements()->reussis()->sum('montant');
    }

    public function resteAPayer(): int
    {
        return max(0, (int) $this->montant - $this->montantPaye());
    }

    public function estSoldee(): bool
    {
        return $this->montant > 0 && $this->resteAPayer() === 0;
    }

    public function aUnAcompte(): bool
    {
        return $this->montantPaye() > 0 && ! $this->estSoldee();
    }

    /** Etat du reglement en un mot, pour les listes et les pastilles. */
    public function reglementLibelle(): string
    {
        if ($this->estSoldee()) {
            return 'Soldé';
        }

        return $this->montantPaye() > 0 ? 'Acompte payé' : 'Non payé';
    }

    public function reglementBadge(): string
    {
        if ($this->estSoldee()) {
            return 'bg-lagoongreen-600/15 text-lagoongreen-700';
        }

        return $this->montantPaye() > 0
            ? 'bg-sunset-amber/25 text-lagoon-900'
            : 'bg-lagoon-900/10 text-lagoon-800/70';
    }

    /** Nom complet, prenom d'abord, en tolerant un prenom absent. */
    public function nomComplet(): string
    {
        return trim(($this->prenom ?? '').' '.$this->nom);
    }

    /**
     * Composition du groupe en clair, ou null si elle n'a pas ete saisie
     * (les reservations anterieures a ce formulaire n'en ont pas).
     */
    public function compositionLibelle(): ?string
    {
        if ($this->nombre_adultes === null && $this->nombre_enfants === null) {
            return null;
        }

        $parts = [];
        if ($this->nombre_adultes) {
            $parts[] = $this->nombre_adultes.' adulte'.($this->nombre_adultes > 1 ? 's' : '');
        }
        if ($this->nombre_enfants) {
            $parts[] = $this->nombre_enfants.' enfant'.($this->nombre_enfants > 1 ? 's' : '');
        }

        return $parts === [] ? null : implode(' et ', $parts);
    }

    /**
     * Lien WhatsApp pre-rempli pour rappeler le client depuis le back-office.
     *
     * Le numero est reduit a ses chiffres, et l'indicatif ivoirien est ajoute
     * s'il manque : le zero initial d'un numero ivoirien se conserve apres
     * l'indicatif (07 11 11 16 26 donne 2250711111626), le retirer a
     * l'europeenne produit un numero que WhatsApp ne trouve pas.
     */
    public function lienWhatsApp(): ?string
    {
        // « +33 6 12… » garde son indicatif ; un numéro sans indicatif
        // (saisi avant la liste des pays) est ivoirien.
        $numero = \App\Support\Telephone::international($this->telephone);

        if ($numero === null) {
            return null;
        }

        $lignes = array_filter([
            'Bonjour '.trim(($this->prenom ?? '').' '.$this->nom).',',
            'Sunset Tour au sujet de votre reservation '.$this->reference.'.',
            $this->croisiere_libelle ? 'Croisiere : '.$this->croisiere_libelle : null,
        ]);

        return 'https://wa.me/'.$numero.'?text='.rawurlencode(implode(PHP_EOL, $lignes));
    }

    /**
     * Référence lisible et unique, façon ST-8F3K2 : sert de numéro de dossier
     * et de futur numéro de facture.
     */
    public static function genererReference(): string
    {
        do {
            $reference = 'ST-'.strtoupper(Str::random(5));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function statutLibelle(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function paiementStatutLibelle(): string
    {
        return self::PAIEMENT_STATUTS[$this->paiement_statut] ?? (string) $this->paiement_statut;
    }

    /**
     * Le reglement est complet : la facture remplace la proforma.
     *
     * Les versements font foi quand il y en a ; le statut saisi a la main
     * couvre les reservations reglees hors du site avant l'arrivee des
     * versements.
     */
    public function estPayee(): bool
    {
        return $this->estSoldee() || $this->paiement_statut === 'payee';
    }

    /**
     * Retire les places de la croisiere, une seule fois quoi qu'il arrive.
     *
     * Tous les chemins qui reservent une place (confirmation manuelle,
     * versement sur le quai, paiement en ligne) passent par ici : avant, la
     * confirmation manuelle ignorait le drapeau, et un versement enregistre
     * ensuite decomptait le meme groupe une seconde fois.
     *
     * A appeler sur une instance verrouillee (`lockForUpdate`) quand deux
     * chemins peuvent se croiser. N'enregistre pas la reservation.
     */
    public function reserverPlaces(): void
    {
        if ($this->places_decomptees || ! $this->croisiere || $this->nombre_personnes <= 0) {
            return;
        }

        $this->croisiere->increment('places_reservees', $this->nombre_personnes);
        $this->places_decomptees = true;
    }

    /** Rend les places a la croisiere, si elles avaient ete retirees. */
    public function libererPlaces(): void
    {
        if (! $this->places_decomptees) {
            return;
        }

        if ($this->croisiere) {
            $croisiere = $this->croisiere;
            $croisiere->places_reservees = max(0, $croisiere->places_reservees - $this->nombre_personnes);
            $croisiere->save();
        }

        $this->places_decomptees = false;
    }

    /**
     * Classes de badge (littérales pour que Tailwind les génère).
     */
    public function statutBadge(): string
    {
        return match ($this->statut) {
            'confirmee' => 'bg-lagoongreen-600/15 text-lagoongreen-700',
            'annulee' => 'bg-red-500/10 text-red-600',
            default => 'bg-sunset-amber/15 text-sunset-amber',
        };
    }

    /**
     * Jeton du QR code d'embarquement, créé à la demande.
     *
     * Il n'est pas généré dans `create()` : les réservations déjà en base avant
     * cette fonctionnalité doivent pouvoir obtenir leur billet, et une référence
     * sans jeton ne doit jamais faire échouer un envoi de récapitulatif.
     */
    public function qrToken(): string
    {
        if (blank($this->qr_token)) {
            do {
                $jeton = bin2hex(random_bytes(20));
            } while (static::where('qr_token', $jeton)->exists());

            $this->forceFill(['qr_token' => $jeton])->save();
        }

        return $this->qr_token;
    }

    /** URL encodée dans le QR code : la page publique du billet. */
    public function urlBillet(): string
    {
        return route('billet', $this->qrToken());
    }

    public function estEmbarque(): bool
    {
        return $this->embarque_le !== null;
    }

    /**
     * Valide l'embarquement. Renvoie false si le billet avait déjà été scanné.
     *
     * L'écriture est conditionnée en base (`whereNull`) plutôt que testée en PHP :
     * à l'embarquement deux agents peuvent scanner le même billet dans la même
     * seconde, et seul le premier doit passer.
     */
    public function marquerEmbarque(?string $par = null): bool
    {
        $lignes = static::whereKey($this->getKey())
            ->whereNull('embarque_le')
            ->update(['embarque_le' => now(), 'embarque_par' => $par, 'updated_at' => now()]);

        $this->refresh();

        return $lignes === 1;
    }

    public function annulerEmbarquement(): void
    {
        $this->forceFill(['embarque_le' => null, 'embarque_par' => null])->save();
    }

    /** Un billet ne vaut droit d'embarquement que si la réservation est confirmée. */
    public function billetValide(): bool
    {
        return $this->statut === 'confirmee' && ! $this->estEmbarque();
    }

    public function scopeAvecCoordonnees($query)
    {
        return $query->where(fn ($q) => $q->whereNotNull('email')->orWhereNotNull('telephone'));
    }

    public function scopeRecentes($query)
    {
        return $query->orderByDesc('created_at');
    }

    public function scopeParStatut($query, ?string $statut)
    {
        return $query->when($statut, fn ($q) => $q->where('statut', $statut));
    }
}
