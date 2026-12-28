<?php

namespace App\Services;

use App\Models\Croisiere;
use App\Models\Prospect;
use App\Models\Reservation;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Liste des participants d'un événement, telle que l'espace événement,
 * l'export Excel et la liste d'embarquement PDF la présentent.
 *
 * Deux sources alimentent un événement :
 *  - les inscriptions de la page Découvrir (ou saisies à la main), qui
 *    portent le pass et le nom des enfants ;
 *  - les réservations payées en ligne, qui portent le règlement.
 *
 * Une même personne passe souvent par les deux. Elle n'apparaît alors qu'une
 * fois : la ligne d'inscription, complétée par le règlement de la
 * réservation. Le rapprochement se fait sur l'email, puis sur les dix derniers
 * chiffres du téléphone (« 07 11 11 16 26 » et « +225 0711111626 » sont le
 * même numéro). Une réservation sans inscription a sa propre ligne : la liste
 * d'embarquement ne doit oublier personne qui a payé.
 */
class ParticipantsEvenement
{
    /**
     * @return Collection<int, object> lignes triées : VIP d'abord, puis Standard,
     *                                 puis pass non précisé ; par nom ensuite.
     */
    public function lignes(Croisiere $evenement): Collection
    {
        $inscriptions = Prospect::where('croisiere_id', $evenement->id)->get();
        $reservations = Reservation::with('paiements')
            ->where('croisiere_id', $evenement->id)
            ->where('statut', '!=', 'annulee')
            ->get();

        $rattachees = [];
        $lignes = collect();

        foreach ($inscriptions as $inscription) {
            $reservation = $reservations->first(fn (Reservation $r) => ! isset($rattachees[$r->id]) && $this->memePersonne($inscription, $r));
            if ($reservation) {
                $rattachees[$reservation->id] = true;
            }
            $lignes->push($this->depuisInscription($inscription, $reservation));
        }

        foreach ($reservations as $reservation) {
            if (! isset($rattachees[$reservation->id])) {
                $lignes->push($this->depuisReservation($reservation));
            }
        }

        return $lignes->sortBy(fn (object $l) => sprintf(
            '%d|%s|%s',
            ['vip' => 0, 'standard' => 1][$l->pass] ?? 2,
            Str::lower(Str::ascii($l->nom)),
            Str::lower(Str::ascii($l->prenom)),
        ))->values();
    }

    /**
     * Compteurs affichés en tête de l'espace et des exports.
     *
     * Les places restantes tiennent compte du plus grand des deux chiffres :
     * personnes inscrites, ou places décomptées sur l'événement, qui
     * comprennent les ventes enregistrées à la main.
     */
    public function compteurs(Croisiere $evenement, ?Collection $lignes = null): array
    {
        $lignes ??= $this->lignes($evenement);

        $vip = (int) $lignes->where('pass', 'vip')->sum('adultes');
        $standard = (int) $lignes->where('pass', 'standard')->sum('adultes');
        $adultes = (int) $lignes->sum('adultes');
        $enfants = (int) $lignes->sum('nombre_enfants');
        $aBord = $adultes + $enfants;

        return [
            'inscrits' => $lignes->count(),
            'vip' => $vip,
            'standard' => $standard,
            'sans_pass' => $adultes - $vip - $standard,
            'adultes' => $adultes,
            'enfants' => $enfants,
            'a_bord' => $aBord,
            'presents' => $lignes->where('present', true)->count(),
            'places_restantes' => max(0, (int) $evenement->capacite_totale - max($aBord, (int) $evenement->places_reservees)),
        ];
    }

    private function memePersonne(Prospect $p, Reservation $r): bool
    {
        $emailP = Str::lower(trim((string) $p->email));
        if ($emailP !== '' && $emailP === Str::lower(trim((string) $r->email))) {
            return true;
        }

        $telP = $this->chiffres($p->telephone);

        return strlen($telP) >= 8 && $telP === $this->chiffres($r->telephone);
    }

    private function chiffres(?string $telephone): string
    {
        return substr(preg_replace('/\D/', '', (string) $telephone), -10);
    }

    private function depuisInscription(Prospect $p, ?Reservation $r): object
    {
        $enfants = $p->nomsEnfants();

        return (object) [
            'source' => 'inscription',
            'id' => $p->id,
            'inscription' => $p,
            'reservation' => $r,
            'nom' => (string) $p->nom,
            'prenom' => (string) $p->prenom,
            'telephone' => $p->telephone ?: $r?->telephone,
            'email' => $p->email ?: $r?->email,
            'organisation' => $p->organisation,
            'pass' => $p->pass ?: ($r ? $this->passDeReservation($r) : null),
            'adultes' => max(1, (int) ($r?->nombre_adultes ?? 1)),
            'nombre_enfants' => max(count($enfants), (int) $p->nombre_enfants, (int) ($r?->nombre_enfants ?? 0)),
            'enfants' => $enfants,
            'paiement' => $r ? $this->reglementReservation($r) : ($p->paiement_statut ?: 'non_paye'),
            'code_paiement' => $r?->code_paiement,
            'present' => $p->present_le !== null || ($r?->embarque_le !== null),
            'date' => $p->created_at,
        ];
    }

    private function depuisReservation(Reservation $r): object
    {
        return (object) [
            'source' => 'reservation',
            'id' => $r->id,
            'inscription' => null,
            'reservation' => $r,
            'nom' => (string) $r->nom,
            'prenom' => (string) $r->prenom,
            'telephone' => $r->telephone,
            'email' => $r->email,
            'organisation' => null,
            'pass' => $this->passDeReservation($r),
            'adultes' => max(1, (int) ($r->nombre_adultes ?: ($r->nombre_personnes - (int) $r->nombre_enfants))),
            'nombre_enfants' => (int) $r->nombre_enfants,
            'enfants' => [],
            'paiement' => $this->reglementReservation($r),
            'code_paiement' => $r->code_paiement,
            'present' => $r->embarque_le !== null,
            'date' => $r->created_at,
        ];
    }

    /** Le pass d'une réservation se lit à son intitulé, comme partout ailleurs. */
    private function passDeReservation(Reservation $r): ?string
    {
        $libelle = Str::lower(Str::ascii((string) ($r->pass_libelle ?: $r->offre?->titre)));

        return match (true) {
            str_contains($libelle, 'vip') => 'vip',
            str_contains($libelle, 'standard') => 'standard',
            default => null,
        };
    }

    /** non_paye, acompte ou solde : le vocabulaire de l'espace événement. */
    private function reglementReservation(Reservation $r): string
    {
        $paye = (int) $r->paiements->where('statut', 'reussi')->sum('montant');

        if (($r->montant > 0 && $paye >= $r->montant) || $r->paiement_statut === 'payee') {
            return 'solde';
        }

        return $paye > 0 || $r->paiement_statut === 'acompte' ? 'acompte' : 'non_paye';
    }

    public static function libellePaiement(string $cle): string
    {
        return Prospect::PAIEMENT_STATUTS[$cle] ?? Prospect::PAIEMENT_STATUTS['non_paye'];
    }

    public static function libellePass(?string $cle): string
    {
        return Prospect::PASS[$cle] ?? 'Pass non précisé';
    }
}
