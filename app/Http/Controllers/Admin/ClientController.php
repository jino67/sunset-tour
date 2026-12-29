<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Support\PdfTableau;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Répertoire des personnes ayant réservé une croisière.
 *
 * Il n'y a pas de table `clients` : un client est une agrégation de ses
 * réservations. Créer une table aurait imposé de dédoublonner à l'écriture,
 * alors que le formulaire public ne demande ni compte ni identifiant, et que
 * la même personne peut réserver avec un téléphone une fois, un email la fois
 * suivante. L'agrégation à la lecture reste juste quoi qu'il arrive.
 */
class ClientController extends Controller
{
    private const PAR_PAGE = 25;

    public function index(Request $request): View
    {
        $clients = $this->clients($request->string('recherche')->toString());

        $page = max(1, (int) $request->input('page', 1));

        return view('admin.clients.index', [
            'recherche' => $request->string('recherche')->toString(),
            'clients' => new LengthAwarePaginator(
                $clients->forPage($page, self::PAR_PAGE)->values(),
                $clients->count(),
                self::PAR_PAGE,
                $page,
                ['path' => $request->url(), 'query' => $request->query()],
            ),
            'totaux' => [
                'clients' => $clients->count(),
                'reservations' => $clients->sum('reservations'),
                'personnes' => $clients->sum('personnes'),
                'chiffre' => $clients->sum('montant'),
            ],
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        $clients = $this->clients($request->string('recherche')->toString());
        $nom = 'clients-sunset-tour-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($clients) {
            $sortie = fopen('php://output', 'w');

            // BOM UTF-8 : sans lui, Excel sous Windows ouvre le fichier en ANSI
            // et affiche « KouamÃ© » à la place de « Kouamé ».
            fwrite($sortie, "\xEF\xBB\xBF");

            // Le point-virgule est le séparateur attendu par Excel en locale
            // française ; la virgule y colle tout dans une seule colonne.
            fputcsv($sortie, [
                'Nom', 'Téléphone', 'Email', 'Réservations', 'Personnes',
                'Montant total (FCFA)', 'Confirmées', 'Annulées', 'Embarquements',
                'Première réservation', 'Dernière réservation', 'Dernière croisière',
            ], ';');

            foreach ($clients as $client) {
                fputcsv($sortie, [
                    $client['nom'],
                    $client['telephone'],
                    $client['email'],
                    $client['reservations'],
                    $client['personnes'],
                    $client['montant'],
                    $client['confirmees'],
                    $client['annulees'],
                    $client['embarquements'],
                    $client['premiere']?->format('d/m/Y'),
                    $client['derniere']?->format('d/m/Y'),
                    $client['derniere_croisiere'],
                ], ';');
            }

            fclose($sortie);
        }, $nom, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request): Response
    {
        $recherche = $request->string('recherche')->toString();
        $clients = $this->clients($recherche);

        $sousTitre = $clients->count().' client'.($clients->count() > 1 ? 's' : '')
            .' · export du '.now()->translatedFormat('j F Y')
            .($recherche !== '' ? ' · filtre « '.$recherche.' »' : '');

        $pdf = new PdfTableau('Clients Sunset Tour', $sousTitre, [
            ['titre' => 'Nom', 'largeur' => 150],
            ['titre' => 'Téléphone', 'largeur' => 100],
            ['titre' => 'Email', 'largeur' => 160],
            ['titre' => 'Résas', 'largeur' => 42, 'aligne' => 'droite'],
            ['titre' => 'Pers.', 'largeur' => 42, 'aligne' => 'droite'],
            ['titre' => 'Montant', 'largeur' => 88, 'aligne' => 'droite'],
            ['titre' => 'Dernière', 'largeur' => 62],
            ['titre' => 'Dernière croisière', 'largeur' => 134],
        ]);

        $lignes = $clients->map(fn (array $c) => [
            $c['nom'],
            $c['telephone'],
            $c['email'],
            $c['reservations'],
            $c['personnes'],
            $c['montant'] > 0 ? number_format($c['montant'], 0, ',', ' ') : '',
            $c['derniere']?->format('d/m/Y'),
            $c['derniere_croisiere'],
        ]);

        return response($pdf->rendre($lignes), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="clients-sunset-tour-'.now()->format('Y-m-d').'.pdf"',
        ]);
    }

    /**
     * Regroupe les réservations par personne.
     *
     * Clé de regroupement : l'email s'il est exploitable, sinon le téléphone
     * réduit à ses chiffres. Deux saisies du même numéro (« 07 11 11 16 26 » et
     * « +225 07 11 11 16 26 ») doivent compter pour un seul client, sinon le
     * répertoire se remplit de doublons.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function clients(string $recherche = ''): Collection
    {
        $reservations = Reservation::query()
            ->avecCoordonnees()
            ->when($recherche !== '', function ($q) use ($recherche) {
                $motif = '%'.$recherche.'%';
                $q->where(fn ($sous) => $sous
                    ->where('nom', 'like', $motif)
                    ->orWhere('email', 'like', $motif)
                    ->orWhere('telephone', 'like', $motif)
                    ->orWhere('reference', 'like', $motif));
            })
            ->orderBy('created_at')
            ->get();

        return $reservations
            ->groupBy(function (Reservation $r) {
                $email = mb_strtolower(trim((string) $r->email));
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return 'e:'.$email;
                }

                // « 07 11 11 16 26 » et « +225 07 11 11 16 26 » : un seul client.
                $telephone = \App\Support\Telephone::cle($r->telephone);

                return $telephone !== '' ? 't:'.$telephone : 'r:'.$r->reference;
            })
            ->map(function (Collection $groupe) {
                /** @var Reservation $derniere */
                $derniere = $groupe->last();

                return [
                    // La dernière orthographe saisie fait foi : c'est la plus récente
                    // que le client ait lui-même donnée.
                    'nom' => $derniere->nom,
                    'telephone' => $groupe->pluck('telephone')->filter()->last() ?? '',
                    'email' => $groupe->pluck('email')->filter()->last() ?? '',
                    'reservations' => $groupe->count(),
                    'personnes' => (int) $groupe->sum('nombre_personnes'),
                    // Seules les réservations confirmées comptent dans le chiffre :
                    // une demande en attente n'est pas un encaissement.
                    'montant' => (int) $groupe->where('statut', 'confirmee')->sum('montant'),
                    'confirmees' => $groupe->where('statut', 'confirmee')->count(),
                    'annulees' => $groupe->where('statut', 'annulee')->count(),
                    'embarquements' => $groupe->whereNotNull('embarque_le')->count(),
                    'premiere' => $groupe->first()->created_at,
                    'derniere' => $derniere->created_at,
                    'derniere_croisiere' => $groupe->pluck('croisiere_libelle')->filter()->last() ?? '',
                    'reference_recente' => $derniere->reference,
                ];
            })
            ->sortByDesc('derniere')
            ->values();
    }
}
