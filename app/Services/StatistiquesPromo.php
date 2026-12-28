<?php

namespace App\Services;

use App\Models\CodePromo;
use App\Models\Offre;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Statistiques des codes promo (cahier des charges, module 3) : qui rapporte
 * le plus de réservations et de chiffre d'affaires.
 *
 * Règles :
 *  - seules les réservations CONFIRMÉES comptent ; une annulation sort des
 *    statistiques ;
 *  - le chiffre d'affaires est ce que les clients ont réellement payé (les
 *    versements réussis), pas le montant attendu ;
 *  - les places se comptent par formule : les adultes au pass choisi, les
 *    enfants au Pass Enfant, comme au calcul du prix.
 *
 * L'écran et les exports lisent les mêmes lignes, donc ils disent la même chose.
 */
class StatistiquesPromo
{
    public const GROUPES = ['code' => 'Par code', 'beneficiaire' => 'Par bénéficiaire', 'type' => 'Par type de bénéficiaire'];

    public const TRIS = ['reservations' => 'Réservations', 'ca' => "Chiffre d'affaires"];

    public const BASES = ['reservation' => 'Date de réservation', 'croisiere' => 'Date de croisière'];

    /** @return array{du:?string, au:?string, base:string, type:string, beneficiaire:string, offre_id:?int, groupe:string, tri:string} */
    public function filtres(Request $request): array
    {
        $date = function ($v) {
            if (! is_string($v) || $v === '') {
                return null;
            }
            try {
                return \Carbon\Carbon::parse($v)->toDateString();
            } catch (\Throwable) {
                return null;
            }
        };

        $choix = fn ($v, array $permis, string $defaut) => is_string($v) && array_key_exists($v, $permis) ? $v : $defaut;

        return [
            'du' => $date($request->query('du')),
            'au' => $date($request->query('au')),
            'base' => $choix($request->query('base'), self::BASES, 'reservation'),
            'type' => is_string($request->query('type')) ? $request->query('type') : '',
            'beneficiaire' => is_string($request->query('beneficiaire')) ? $request->query('beneficiaire') : '',
            'offre_id' => $request->integer('offre_id') ?: null,
            'groupe' => $choix($request->query('groupe'), self::GROUPES, 'code'),
            'tri' => $choix($request->query('tri'), self::TRIS, 'reservations'),
        ];
    }

    /** Titres des formules, dans l'ordre du site : les colonnes de places. */
    public function formules(): array
    {
        return Offre::orderBy('ordre')->pluck('titre')->all();
    }

    /**
     * Lignes du classement, triées du meilleur au moins bon. Les codes sans
     * aucune réservation apparaissent aussi, en fin de liste : savoir qu'un
     * partenaire n'a rien apporté est une information.
     *
     * @return list<array<string, mixed>>
     */
    public function classement(array $f): array
    {
        $codes = CodePromo::query()
            ->when($f['type'] !== '', fn ($q) => $q->where('type_beneficiaire', $f['type']))
            ->when($f['beneficiaire'] !== '', fn ($q) => $q->where('beneficiaire', $f['beneficiaire']))
            ->get();

        $reservations = $this->reservations($f, true)
            ->whereIn('code_promo_id', $codes->pluck('id'))
            ->get()
            ->groupBy('code_promo_id');

        $lignes = [];
        foreach ($codes as $code) {
            [$cle, $libelle, $detail] = match ($f['groupe']) {
                'beneficiaire' => [mb_strtolower($code->type_beneficiaire.'|'.$code->beneficiaire), $code->beneficiaire, $code->type_beneficiaire],
                'type' => [mb_strtolower($code->type_beneficiaire), $code->type_beneficiaire, null],
                default => ['code:'.$code->id, $code->code, $code->beneficiaire.' · '.$code->type_beneficiaire],
            };

            $lignes[$cle] ??= [
                'libelle' => $libelle,
                'detail' => $detail,
                'code' => $f['groupe'] === 'code' ? $code : null,
                'codes' => [],
                'reservations' => 0,
                'places' => [],
                'places_total' => 0,
                'ca' => 0,
                'reductions' => 0,
                'derniere' => null,
            ];

            $lignes[$cle]['codes'][] = $code->code;
            $this->cumuler($lignes[$cle], $reservations->get($code->id, collect()));
        }

        $cle = $f['tri'] === 'ca' ? ['ca', 'reservations'] : ['reservations', 'ca'];
        usort($lignes, fn ($a, $b) => [$b[$cle[0]], $b[$cle[1]], $a['libelle']] <=> [$a[$cle[0]], $a[$cle[1]], $b['libelle']]);

        return $lignes;
    }

    /** Réservations avec code contre sans code, sur la même période et la même formule. */
    public function comparaison(array $f): array
    {
        $base = fn () => ['reservations' => 0, 'places' => [], 'places_total' => 0, 'ca' => 0, 'reductions' => 0, 'derniere' => null];
        $avec = $base();
        $sans = $base();

        $this->reservations($f, false)->get()->each(function (Reservation $r) use (&$avec, &$sans) {
            if ($r->code_promo_id) {
                $this->cumuler($avec, collect([$r]));
            } else {
                $this->cumuler($sans, collect([$r]));
            }
        });

        return ['avec' => $avec, 'sans' => $sans];
    }

    /** Totaux de l'ensemble des lignes. */
    public function totaux(array $lignes): array
    {
        return [
            'reservations' => array_sum(array_column($lignes, 'reservations')),
            'places_total' => array_sum(array_column($lignes, 'places_total')),
            'ca' => array_sum(array_column($lignes, 'ca')),
            'reductions' => array_sum(array_column($lignes, 'reductions')),
        ];
    }

    /** Places d'une réservation, par formule : adultes au pass choisi, enfants au Pass Enfant. */
    public static function placesParFormule(Reservation $r): array
    {
        $places = [];
        $enfants = (int) $r->nombre_enfants;
        $adultes = $r->nombre_adultes !== null ? (int) $r->nombre_adultes : max(0, (int) $r->nombre_personnes - $enfants);
        $pass = $r->pass_libelle ?: ($r->offre?->titre ?? 'Sans pass');

        if ($adultes > 0) {
            $places[$pass] = $adultes;
        }
        if ($enfants > 0) {
            // Une seule lecture par requête : la fonction tourne pour chaque réservation.
            $titre = once(fn () => Offre::passEnfant()?->titre) ?? $pass;
            $places[$titre] = ($places[$titre] ?? 0) + $enfants;
        }

        return $places;
    }

    // ─── Privé ───────────────────────────────────────────────────────────────

    private function cumuler(array &$ligne, Collection $reservations): void
    {
        foreach ($reservations as $r) {
            $ligne['reservations']++;
            foreach (self::placesParFormule($r) as $formule => $n) {
                $ligne['places'][$formule] = ($ligne['places'][$formule] ?? 0) + $n;
                $ligne['places_total'] += $n;
            }
            $ligne['ca'] += (int) $r->paye;
            $ligne['reductions'] += (int) $r->reduction_promo;
            if ($ligne['derniere'] === null || $r->created_at->gt($ligne['derniere'])) {
                $ligne['derniere'] = $r->created_at;
            }
        }
    }

    /** Réservations confirmées de la période et de la formule filtrées. */
    private function reservations(array $f, bool $avecCodeSeulement): Builder
    {
        $passEnfant = Offre::passEnfant();

        return Reservation::query()
            ->with('offre')
            ->withSum(['paiements as paye' => fn ($q) => $q->where('statut', 'reussi')], 'montant')
            ->where('statut', 'confirmee')
            ->when($avecCodeSeulement, fn ($q) => $q->whereNotNull('code_promo_id'))
            ->when($f['base'] === 'croisiere' && ($f['du'] || $f['au']), fn ($q) => $q->whereHas('croisiere', fn ($c) => $c
                ->when($f['du'], fn ($c) => $c->whereDate('date_heure', '>=', $f['du']))
                ->when($f['au'], fn ($c) => $c->whereDate('date_heure', '<=', $f['au']))))
            ->when($f['base'] === 'reservation', fn ($q) => $q
                ->when($f['du'], fn ($q) => $q->whereDate('created_at', '>=', $f['du']))
                ->when($f['au'], fn ($q) => $q->whereDate('created_at', '<=', $f['au'])))
            ->when($f['offre_id'], fn ($q) => $q->where(fn ($q) => $q
                ->where('offre_id', $f['offre_id'])
                ->when($passEnfant && (int) $passEnfant->id === $f['offre_id'], fn ($q) => $q->orWhere('nombre_enfants', '>', 0))));
    }
}
