<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prospect;
use App\Services\QrCodeService;
use App\Support\PdfTableau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Contacts recueillis par la page de découverte, et le QR code qui y mène.
 */
class ProspectController extends Controller
{
    public function index(Request $request, QrCodeService $qr): View
    {
        $recherche = $request->string('recherche')->toString();
        $campagne = trim((string) $request->query('campagne'));

        $lien = $this->lienPartage($campagne);

        return view('admin.prospects.index', [
            'prospects' => Prospect::with('croisiere')->recherche($recherche)
                ->when($campagne !== '', fn ($q) => $q->where('campagne', $campagne))
                ->recents()
                ->paginate(25)
                ->withQueryString(),
            'recherche' => $recherche,
            'campagne' => $campagne,
            'lien' => $lien,
            'qrDataUri' => $this->qrSilencieux($qr, $lien),
            'campagnes' => Prospect::whereNotNull('campagne')->distinct()->pluck('campagne'),
            'totaux' => [
                'tous' => Prospect::count(),
                'non_lus' => Prospect::nonLus()->count(),
                'ce_mois' => Prospect::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
            ],
        ]);
    }

    /** Le QR code en PNG, à télécharger pour l'imprimer sur un flyer. */
    public function qr(Request $request, QrCodeService $qr): Response
    {
        $campagne = trim((string) $request->query('campagne'));

        // 1000 px : assez pour une impression A4 sans escalier sur les modules.
        $png = $qr->png($this->lienPartage($campagne), 1000);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-sunset-tour'
                .($campagne !== '' ? '-'.\Illuminate\Support\Str::slug($campagne) : '').'.png"',
        ]);
    }

    public function show(Prospect $prospect): View
    {
        if (! $prospect->lu) {
            $prospect->update(['lu' => true]);
        }

        return view('admin.prospects.show', compact('prospect'));
    }

    public function destroy(Prospect $prospect): RedirectResponse
    {
        $prospect->delete();

        return redirect()
            ->route('admin.prospects.index')
            ->with('success', 'Contact supprimé.');
    }

    public function csv(Request $request): StreamedResponse
    {
        $prospects = Prospect::with('croisiere')->recherche($request->string('recherche')->toString())->recents()->get();

        return response()->streamDownload(function () use ($prospects) {
            $sortie = fopen('php://output', 'w');
            fwrite($sortie, "\xEF\xBB\xBF");

            fputcsv($sortie, [
                'Date', 'Prénom', 'Nom', 'Email', 'Téléphone',
                'Organisation', 'Fonction', 'Intérêt', 'Sortie', 'Pass', "Nombre d'enfants", 'Enfants',
                'Campagne', 'Attentes',
            ], ';');

            foreach ($prospects as $p) {
                fputcsv($sortie, [
                    $p->created_at?->format('d/m/Y H:i'),
                    $p->prenom, $p->nom, $p->email, $p->telephone,
                    $p->organisation, $p->fonction, $p->interet,
                    $p->croisiere?->libelleSortie(), $p->passLibelle(), $p->nombre_enfants ?: 0,
                    implode(', ', $p->nomsEnfants()), $p->campagne,
                    str_replace(["\r", "\n"], ' ', (string) $p->message),
                ], ';');
            }

            fclose($sortie);
        }, 'contacts-sunset-tour-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function pdf(Request $request): Response
    {
        $recherche = $request->string('recherche')->toString();
        $prospects = Prospect::recherche($recherche)->recents()->get();

        $sousTitre = $prospects->count().' contact'.($prospects->count() > 1 ? 's' : '')
            .' · export du '.now()->translatedFormat('j F Y')
            .($recherche !== '' ? ' · filtre « '.$recherche.' »' : '');

        $pdf = new PdfTableau('Contacts Sunset Tour', $sousTitre, [
            ['titre' => 'Date', 'largeur' => 62],
            ['titre' => 'Nom', 'largeur' => 140],
            ['titre' => 'Email', 'largeur' => 165],
            ['titre' => 'Téléphone', 'largeur' => 96],
            ['titre' => 'Organisation', 'largeur' => 140],
            ['titre' => 'Intérêt', 'largeur' => 110],
            ['titre' => 'Campagne', 'largeur' => 65],
        ]);

        return response($pdf->rendre($prospects->map(fn (Prospect $p) => [
            $p->created_at?->format('d/m/Y'),
            $p->nomComplet(),
            $p->email,
            $p->telephone,
            $p->organisation,
            $p->interet,
            $p->campagne,
        ])), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="contacts-sunset-tour-'.now()->format('Y-m-d').'.pdf"',
        ]);
    }

    /** Lien partagé, avec sa campagne quand il y en a une. */
    private function lienPartage(string $campagne): string
    {
        return $campagne !== ''
            ? route('decouvrir', ['c' => $campagne])
            : route('decouvrir');
    }

    private function qrSilencieux(QrCodeService $qr, string $lien): ?string
    {
        if (! $qr->disponible()) {
            return null;
        }

        try {
            return $qr->dataUri($lien, 420);
        } catch (\Throwable) {
            return null;
        }
    }
}
