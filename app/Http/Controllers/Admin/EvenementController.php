<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Croisiere;
use App\Models\Prospect;
use App\Models\Reservation;
use App\Services\ParticipantsEvenement;
use App\Support\ListeEmbarquementPdf;
use App\Support\LogoExport;
use App\Support\XlsxSimple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Espace événement (cahier des charges du 9 décembre 2026, partie 4).
 *
 * Un événement est une croisière, quel que soit son type. Son espace
 * regroupe automatiquement les personnes enregistrées pour lui (page
 * Découvrir, saisie manuelle) et celles qui ont réservé en ligne, avec des
 * compteurs, le pointage à l'embarquement et la liste à télécharger.
 */
class EvenementController extends Controller
{
    public function __construct(private ParticipantsEvenement $participants) {}

    public function index(Request $request): View
    {
        $vue = $request->input('vue', 'a-venir');
        $type = $request->input('type');

        $evenements = Croisiere::query()
            ->when($vue === 'a-venir', fn ($q) => $q->where('date_heure', '>=', now()->startOfDay())->orderBy('date_heure'))
            ->when($vue === 'passes', fn ($q) => $q->where('date_heure', '<', now()->startOfDay())->orderByDesc('date_heure'))
            ->when($type && array_key_exists($type, Croisiere::TYPES), fn ($q) => $q->where('type', $type))
            ->paginate(20)
            ->withQueryString();

        $evenements->getCollection()->transform(function (Croisiere $e) {
            $e->compteurs = $this->participants->compteurs($e);

            return $e;
        });

        return view('admin.evenements.index', compact('evenements', 'vue', 'type'));
    }

    public function show(Request $request, Croisiere $evenement): View
    {
        $toutes = $this->participants->lignes($evenement);
        $recherche = trim((string) $request->input('recherche'));
        $pass = (string) $request->input('pass');

        $lignes = $toutes
            ->when($recherche !== '', function (Collection $c) use ($recherche) {
                $terme = Str::lower(Str::ascii($recherche));

                return $c->filter(fn (object $l) => str_contains(
                    Str::lower(Str::ascii($l->nom.' '.$l->prenom.' '.$l->prenom.' '.$l->nom.' '.$l->email.' '.$l->telephone.' '.implode(' ', $l->enfants))),
                    $terme,
                ));
            })
            ->when($pass !== '', fn (Collection $c) => $c->filter(fn (object $l) => ($l->pass ?? 'aucun') === $pass))
            ->values();

        return view('admin.evenements.show', [
            'evenement' => $evenement,
            'lignes' => $lignes,
            'compteurs' => $this->participants->compteurs($evenement, $toutes),
            'recherche' => $recherche,
            'pass' => $pass,
        ]);
    }

    // ------------------------------------------------------------ participants

    public function create(Croisiere $evenement): View
    {
        return view('admin.evenements.participant', ['evenement' => $evenement, 'participant' => null]);
    }

    public function store(Request $request, Croisiere $evenement): RedirectResponse
    {
        $donnees = $this->valider($request, $evenement);

        Prospect::create($donnees + [
            'croisiere_id' => $evenement->id,
            'source' => 'manuel',
            'lu' => true,
        ]);

        return redirect()->route('admin.evenements.show', $evenement)
            ->with('success', 'Participant ajouté : '.$donnees['prenom'].' '.$donnees['nom'].'.');
    }

    public function edit(Croisiere $evenement, Prospect $participant): View
    {
        abort_unless($participant->croisiere_id === $evenement->id, 404);

        return view('admin.evenements.participant', compact('evenement', 'participant'));
    }

    public function update(Request $request, Croisiere $evenement, Prospect $participant): RedirectResponse
    {
        abort_unless($participant->croisiere_id === $evenement->id, 404);

        $participant->update($this->valider($request, $evenement));

        return redirect()->route('admin.evenements.show', $evenement)->with('success', 'Participant mis à jour.');
    }

    public function destroy(Croisiere $evenement, Prospect $participant): RedirectResponse
    {
        abort_unless($participant->croisiere_id === $evenement->id, 404);

        $participant->delete();

        return redirect()->route('admin.evenements.show', $evenement)->with('success', 'Participant retiré de la liste.');
    }

    /**
     * Case « Présent » du jour J. Pour une réservation en ligne, c'est
     * l'embarquement du billet qui est pointé : scanner le QR à quai et cocher
     * ici reviennent au même.
     */
    public function presence(Request $request, Croisiere $evenement, string $source, int $id): RedirectResponse
    {
        $present = $request->boolean('present');

        if ($source === 'inscription') {
            $participant = Prospect::where('croisiere_id', $evenement->id)->findOrFail($id);
            $participant->update(['present_le' => $present ? ($participant->present_le ?? now()) : null]);
        } elseif ($source === 'reservation') {
            $reservation = Reservation::where('croisiere_id', $evenement->id)->findOrFail($id);
            $present ? $reservation->marquerEmbarque($request->user()?->name) : $reservation->annulerEmbarquement();
        } else {
            abort(404);
        }

        return back()->withFragment('participants');
    }

    // ------------------------------------------------------------ exports

    public function exportXlsx(Croisiere $evenement): Response
    {
        $lignes = $this->participants->lignes($evenement);
        $c = $this->participants->compteurs($evenement, $lignes);

        $x = new XlsxSimple('Participants');
        // Événement privé : aucun pass vendu, la colonne Pass disparaît.
        $avecPass = $evenement->estEnBilletterie();
        $largeurs = [6, 30, 10, 16, 7, 18, 28, 24, 14, 16, 14, 24];
        if (! $avecPass) {
            array_splice($largeurs, 3, 1);
        }
        $x->largeurs($largeurs);

        $logo = LogoExport::png(110);
        if ($logo) {
            $x->image($logo['donnees'], 70, 70);
            // Deux lignes d'espace : le logo flotte au-dessus du titre.
            $x->ligne([], XlsxSimple::NORMAL, 28);
            $x->ligne([], XlsxSimple::NORMAL, 28);
        }

        $titre = $x->ligne([$evenement->titre], XlsxSimple::TITRE, 24);
        $x->fusionner($titre, 1, 8);
        $x->fusionner($x->ligne([$evenement->typeLibelle().' · '.$this->dateLongue($evenement).($evenement->lieu_depart ? ' · '.$evenement->lieu_depart : '')], XlsxSimple::SOUS_TITRE), 1, 8);
        $x->fusionner($x->ligne([$this->totalLibelle($c, $evenement)], XlsxSimple::GRAS), 1, 8);
        $x->ligneVide();

        $colonnes = ['N°', 'Nom et prénom', 'Type', 'Pass', 'Pers.', 'Téléphone', 'E-mail', 'Organisation', 'Paiement', 'Code paiement', 'Inscrit le', 'Émargement'];
        if (! $avecPass) {
            array_splice($colonnes, 3, 1);
        }
        $entete = $x->ligne($colonnes, XlsxSimple::EN_TETE, 20);
        $x->figerJusqua($entete);

        foreach ($this->lignesExport($lignes, $avecPass) as $l) {
            $x->ligne([
                $l['numero'] === null ? null : (int) $l['numero'],
                ($l['enfant'] ? '    ' : '').$l['nom'],
                $l['type'],
                ...($avecPass ? [$l['pass']] : []),
                $l['personnes'] === null ? null : (int) $l['personnes'],
                $l['telephone'],
                $l['email'],
                $l['organisation'],
                $l['paiement'],
                $l['code'],
                $l['date'],
                ['valeur' => '', 'style' => XlsxSimple::EMARGEMENT],
            ], $l['enfant'] ? XlsxSimple::ENFANT : XlsxSimple::NORMAL, 22);
        }

        return response($x->rendre(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$this->nomFichier($evenement).'.xlsx"',
        ]);
    }

    public function exportPdf(Croisiere $evenement): Response
    {
        $lignes = $this->participants->lignes($evenement);
        $c = $this->participants->compteurs($evenement, $lignes);

        $pdf = new ListeEmbarquementPdf([
            'titre' => $evenement->titre,
            'date' => $this->dateLongue($evenement),
            'lieu' => $evenement->lieu_depart,
            'total' => $this->totalLibelle($c, $evenement),
            'avec_pass' => $evenement->estEnBilletterie(),
        ]);

        return response($pdf->rendre($this->lignesExport($lignes, $evenement->estEnBilletterie())), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$this->nomFichier($evenement).'.pdf"',
        ]);
    }

    /**
     * Lignes des exports : chaque adulte, puis chacun de ses enfants sur sa
     * propre ligne avec la mention « Enfant ». Les enfants déclarés sans nom
     * (réservation en ligne) ont une ligne « Enfant N » pour être comptés.
     */
    private function lignesExport(Collection $lignes, bool $avecPass = true): array
    {
        $sortie = [];
        $numero = 0;

        foreach ($lignes as $l) {
            $sortie[] = [
                'numero' => (string) ++$numero,
                'nom' => trim(Str::upper($l->nom).' '.$l->prenom),
                'type' => 'Adulte',
                'pass' => ParticipantsEvenement::libellePass($l->pass),
                'personnes' => (string) $l->adultes,
                'telephone' => $l->telephone,
                'email' => $l->email,
                'organisation' => $l->organisation,
                'paiement' => ParticipantsEvenement::libellePaiement($l->paiement),
                'code' => $l->code_paiement,
                'date' => $l->date?->format('d/m/Y'),
                'enfant' => false,
            ];

            for ($i = 0; $i < $l->nombre_enfants; $i++) {
                $sortie[] = [
                    'numero' => null,
                    'nom' => $l->enfants[$i] ?? 'Enfant '.($i + 1).' de '.trim($l->prenom.' '.$l->nom),
                    'type' => 'Enfant',
                    'pass' => $avecPass ? 'Pass Enfant' : '',
                    'personnes' => null,
                    'telephone' => null,
                    'email' => null,
                    'organisation' => null,
                    'paiement' => null,
                    'code' => null,
                    'date' => null,
                    'enfant' => true,
                ];
            }
        }

        return $sortie;
    }

    private function totalLibelle(array $c, Croisiere $evenement): string
    {
        $aBord = $c['a_bord'].' personne'.($c['a_bord'] > 1 ? 's' : '').' à bord : ';

        // Événement privé : pas de pass, on compte adultes et enfants.
        if (! $evenement->estEnBilletterie()) {
            return $aBord.$c['adultes'].' adulte'.($c['adultes'] > 1 ? 's' : '')
                .', '.$c['enfants'].' enfant'.($c['enfants'] > 1 ? 's' : '');
        }

        $morceaux = [$c['vip'].' VIP', $c['standard'].' Standard'];
        if ($c['sans_pass'] > 0) {
            $morceaux[] = $c['sans_pass'].' sans pass précisé';
        }
        $morceaux[] = $c['enfants'].' enfant'.($c['enfants'] > 1 ? 's' : '');

        return $c['a_bord'].' personne'.($c['a_bord'] > 1 ? 's' : '').' à bord : '.implode(', ', $morceaux);
    }

    private function dateLongue(Croisiere $evenement): string
    {
        return $evenement->date_heure
            ? ucfirst($evenement->date_heure->translatedFormat('l j F Y')).' à '.$evenement->date_heure->format('H\hi')
            : '';
    }

    private function nomFichier(Croisiere $evenement): string
    {
        return 'participants-'.Str::slug($evenement->titre).'-'.$evenement->date_heure?->format('Y-m-d');
    }

    private function valider(Request $request, Croisiere $evenement): array
    {
        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:80'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'organisation' => ['nullable', 'string', 'max:120'],
            'pass' => ['nullable', Rule::in(array_keys(Prospect::PASS))],
            'enfants' => ['nullable', 'string', 'max:1200'],
            'paiement_statut' => ['required', Rule::in(array_keys(Prospect::PAIEMENT_STATUTS))],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [], ['prenom' => 'prénom', 'paiement_statut' => 'paiement']);

        // Un enfant par ligne : le plus simple à saisir au téléphone.
        $enfants = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($donnees['enfants'] ?? '')) ?: []), 'strlen'));
        $donnees['enfants'] = $enfants ?: null;
        $donnees['nombre_enfants'] = count($enfants);
        // La colonne email est obligatoire en base pour les inscriptions publiques.
        $donnees['email'] = $donnees['email'] ?? '';
        // Un événement privé ne vend pas de pass, comme sur le formulaire public.
        if (! $evenement->estEnBilletterie()) {
            $donnees['pass'] = null;
        }

        return $donnees;
    }
}
