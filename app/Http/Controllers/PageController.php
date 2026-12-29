<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Article;
use App\Models\Bateau;
use App\Models\BlocContenu;
use App\Models\Categorie;
use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\PageHero;
use App\Models\Photo;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function accueil()
    {
        $prochaineCroisiere = Croisiere::aVenir()->first();

        return view('pages.accueil', array_merge(
            compact('prochaineCroisiere'),
            $this->optionsFiltres(),
            [
                'stats' => $this->statistiques(),
                'hero' => PageHero::pour('accueil'),
                'occasions' => BlocContenu::section('occasions')->get(),
                // Cartes « Trois raisons » et leur titre, modifiables dans Contenus.
                'raisons' => BlocContenu::section('raisons')->get(),
                'enteteRaisons' => \App\Models\Reglage::enteteRaisons(),
                'references' => \App\Models\ReferenceClient::actives()->get(),
            ]
        ));
    }

    public function presentation()
    {
        $zones = [
            [
                'slug' => 'jacqueville',
                'image' => 'zones/jacqueville.webp',
                'nom' => 'Jacqueville',
                'description' => 'Une escale culturelle et culinaire à l\'ouest de la lagune, entre traditions locales et douceur du littoral.',
            ],
            [
                'slug' => 'abidjan',
                'image' => 'zones/abidjan.webp',
                'nom' => 'Abidjan',
                'description' => 'Le point de départ historique de Sunset Tour, au cœur de la lagune Ébrié, entre Cocody et la Riviera.',
            ],
            [
                'slug' => 'assinie',
                'image' => 'zones/assinie.webp',
                'nom' => 'Assinie',
                'description' => 'Des eaux plus larges à l\'est, entre lagune et océan, pour une croisière plus grand large.',
            ],
        ];

        return view('pages.presentation', compact('zones') + ['hero' => PageHero::pour('presentation')]);
    }

    public function nosCroisieres(Request $request)
    {
        // `enLigne` et non `aVenir` : une date passee ne quitte le site que
        // lorsqu'on l'archive en back-office. Elle reste donc listee, mais dans
        // un bloc separe, sans compte a rebours ni bouton de reservation.
        $toutes = Croisiere::enLigne()
            ->when($request->filled('zone'), fn ($query) => $query->where('lieu_depart', 'like', '%'.$request->input('zone').'%'))
            ->when($request->filled('theme'), fn ($query) => $query->where('theme', $request->input('theme')))
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date_heure', $request->input('date')))
            ->orderBy('date_heure')
            ->get();

        $croisieres = $toutes->reject(fn (Croisiere $c) => $c->estPassee())->values();
        $passees = $toutes->filter(fn (Croisiere $c) => $c->estPassee())->sortByDesc('date_heure')->values();

        return view('pages.nos-croisieres', array_merge(
            compact('croisieres', 'passees'),
            $this->optionsFiltres(),
            // Les PASS vivent desormais ici, aupres du calendrier : c'est au
            // moment de choisir une date qu'on veut connaitre les tarifs.
            ['offres' => Offre::actives()->get()]
        ));
    }

    public function nosOffres()
    {
        // Les cartes de PASS ont demenage sur Nos Croisieres, la ou l'on
        // achete. Cette page porte l'offre entreprise et aiguille vers les
        // deux parcours : billetterie a la date, ou privatisation.
        $services = BlocContenu::section('services')->get();

        return view('pages.nos-offres', compact('services') + [
            'prochaines' => Croisiere::aVenir()->take(3)->get(),
        ]);
    }

    public function vieABord()
    {
        $galerie = Photo::galerie('vie-a-bord')->get();

        return view('pages.vie-a-bord', compact('galerie'));
    }

    public function privatisation()
    {
        $galerie = Photo::galerie('privatisation')->get();

        return view('pages.privatisation', compact('galerie') + [
            'hero' => PageHero::pour('privatisation'),
            'prestations' => BlocContenu::section('prestations')->get(),
            'occasions' => BlocContenu::section('occasions')->get(),
            'chiffres' => BlocContenu::section('chiffres')->get(),
            'typesEvenement' => \App\Http\Controllers\PrivatisationController::typesEvenement(),
            'statutsDemandeur' => \App\Models\DemandePrivatisation::STATUTS_DEMANDEUR,
        ]);
    }

    public function flotte()
    {
        $bateaux = Bateau::actifs()->get();

        return view('pages.flotte', compact('bateaux'));
    }

    public function souvenirs()
    {
        $albums = Album::publies()
            ->with('photos')
            ->get()
            ->filter(fn (Album $album) => $album->photos->isNotEmpty())
            ->values();

        return view('pages.souvenirs', compact('albums'));
    }

    public function souvenir(Album $album)
    {
        abort_unless($album->publie, 404);

        $album->load('photos');

        return view('pages.souvenir', [
            'album' => $album,
            'viaLien' => false,
            'zipUrl' => class_exists('ZipArchive') ? route('souvenirs.zip', $album) : null,
        ]);
    }

    public function souvenirZip(Album $album)
    {
        abort_unless($album->publie, 404);

        return $this->genererZipAlbum($album);
    }

    /**
     * Accès à un album via son lien de partage privé (jeton), publié ou non.
     */
    public function souvenirParLien(string $token)
    {
        $album = Album::where('partage_token', $token)->firstOrFail();
        $album->load('photos');

        return view('pages.souvenir', [
            'album' => $album,
            'viaLien' => true,
            'zipUrl' => class_exists('ZipArchive') ? route('souvenirs.lien.zip', $token) : null,
        ]);
    }

    public function souvenirParLienZip(string $token)
    {
        $album = Album::where('partage_token', $token)->firstOrFail();

        return $this->genererZipAlbum($album);
    }

    /**
     * Construit à la volée une archive ZIP des photos de l'album (téléchargée
     * puis supprimée). L'extension PHP zip est requise ; sinon, 404 (le bouton
     * ZIP n'est de toute façon pas affiché, seul le téléchargement individuel).
     */
    private function genererZipAlbum(Album $album)
    {
        abort_unless(class_exists('ZipArchive'), 404);

        $album->loadMissing('photos');
        abort_if($album->photos->isEmpty(), 404);

        @set_time_limit(180);

        $zipPath = tempnam(sys_get_temp_dir(), 'sunset-zip-');
        $zip = new \ZipArchive;

        if ($zip->open($zipPath, \ZipArchive::OVERWRITE) !== true) {
            abort(500, "Impossible de créer l'archive.");
        }

        $i = 1;
        foreach ($album->photos as $photo) {
            $chemin = public_path('media/images/'.$photo->image);
            if (is_file($chemin)) {
                $zip->addFile($chemin, sprintf('sunset-tour-%s-%02d.jpg', $album->slug, $i++));
            }
        }

        // Aucune photo trouvée sur le disque : ZipArchive n'écrit alors aucun
        // fichier, et le téléchargement échouait en erreur 500.
        if ($i === 1) {
            $zip->close();
            @unlink($zipPath);
            abort(404);
        }

        $zip->close();

        return response()->download($zipPath, 'sunset-tour-'.$album->slug.'.zip')->deleteFileAfterSend(true);
    }

    public function blog(Request $request)
    {
        $categories = Categorie::ordonnees()
            ->withCount(['articles' => fn ($q) => $q->where('publie', true)
                ->whereNotNull('date_publication')
                ->where('date_publication', '<=', now())])
            ->get();

        $recherche = trim((string) $request->input('q'));
        $categorieSlug = $request->input('categorie');
        $categorieActive = $categorieSlug ? $categories->firstWhere('slug', $categorieSlug) : null;

        $query = Article::publies()->with('categorie')
            ->when($categorieActive, fn ($q) => $q->where('categorie_id', $categorieActive->id))
            ->when($recherche !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('titre', 'like', "%{$recherche}%")
                ->orWhere('chapo', 'like', "%{$recherche}%")
                ->orWhere('contenu', 'like', "%{$recherche}%")));

        $filtre = $recherche !== '' || $categorieActive !== null;

        // Article à la une : uniquement sur la vue non filtrée, 1re page.
        $aLaUne = null;
        if (! $filtre && (int) $request->input('page', 1) === 1) {
            $aLaUne = Article::publies()->with('categorie')->where('a_la_une', true)->first()
                ?? Article::publies()->with('categorie')->first();
            if ($aLaUne) {
                $query->where('id', '!=', $aLaUne->id);
            }
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('pages.blog', compact('categories', 'articles', 'aLaUne', 'recherche', 'categorieActive'));
    }

    public function article(Article $article)
    {
        abort_unless($article->publie && $article->date_publication && $article->date_publication <= now(), 404);

        $article->load('categorie');

        $similaires = Article::publies()->with('categorie')
            ->where('id', '!=', $article->id)
            ->when($article->categorie_id, fn ($q) => $q->where('categorie_id', $article->categorie_id))
            ->limit(3)
            ->get();

        return view('pages.article', compact('article', 'similaires'));
    }

    public function reservation(Request $request)
    {
        $croisieres = Croisiere::aVenir()->get();

        // Seuls les pass applicables a un adulte sont proposes au choix : le
        // Pass Enfant n'est pas une option du groupe, il s'applique
        // automatiquement a chaque enfant declare dans la composition.
        $offres = Offre::passAdultes();

        // ?croisiere=ID et ?offre=ID, combinables, pré-remplissent le formulaire :
        // c'est ce qui permet au chatbot de donner un lien menant directement à la
        // bonne date et à la bonne formule, plutôt qu'au formulaire vierge. Un id
        // inconnu ou périmé est simplement ignoré.
        // On renvoie l'entier de l'URL, pas l'id du modèle : selon le pilote, PDO
        // rend les clés primaires en chaîne (MySQL) ou en entier (SQLite), et une
        // comparaison stricte en vue échouerait silencieusement dans le premier cas.
        // `contains` compare de façon lâche, ce qui valide l'existence sans y être
        // sensible.
        $idCroisiere = $request->integer('croisiere');
        $croisiereSelectionnee = $croisieres->contains('id', $idCroisiere) ? $idCroisiere : null;

        $idOffre = $request->integer('offre');
        $offreSelectionnee = $offres->contains('id', $idOffre) ? $idOffre : null;

        $tarification = app(\App\Services\TarificationCroisiere::class);
        $gateway = app(\App\Services\PaymentGatewayService::class);

        return view('pages.reservation', compact(
            'croisieres', 'offres', 'croisiereSelectionnee', 'offreSelectionnee',
        ) + [
            'passEnfant' => Offre::passEnfant(),
            'grilleTarifs' => $tarification->grillePourJs(),
            'operateurs' => $gateway->operateurs(),
            'paiementActif' => $gateway->estConfigure(),
            'acompteActif' => \App\Models\Reglage::acompteActif(),
            'acomptePourcentage' => \App\Models\Reglage::acomptePourcentage(),
            'acompteMode' => \App\Models\Reglage::acompteMode(),
            'acompteFixe' => \App\Models\Reglage::acompteFixeParPersonne(),
            // ?promo=CODE (lien personnalisé d'un bénéficiaire) : le code est
            // saisi et appliqué dès l'ouverture. Il sera vérifié comme un autre.
            'promoInitial' => is_string($request->query('promo')) ? mb_substr(\App\Models\CodePromo::normaliser($request->query('promo')), 0, 40) : '',
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function mentionsLegales()
    {
        return view('pages.legal.mentions-legales');
    }

    public function cgv()
    {
        return view('pages.legal.cgv');
    }

    public function confidentialite()
    {
        return view('pages.legal.confidentialite');
    }

    private function optionsFiltres(): array
    {
        return [
            'zones' => Croisiere::aVenir()->pluck('lieu_depart')->filter()->unique()->values(),
            'themes' => Croisiere::aVenir()->pluck('theme')->filter()->unique()->values(),
        ];
    }

    /**
     * Statistiques calculées en direct depuis le back-office (aucun chiffre figé en dur).
     */
    private function statistiques(): array
    {
        return [
            'croisieres_programmees' => Croisiere::aVenir()->count(),
            'places_reservees_mois' => Croisiere::billetterie()->whereMonth('date_heure', now()->month)
                ->whereYear('date_heure', now()->year)
                ->sum('places_reservees'),
            'places_disponibles' => Croisiere::aVenir()->sum('capacite_totale'),
            'offres_actives' => Offre::actives()->count(),
        ];
    }
}
