<?php

namespace App\Services;

use Anthropic\Client;
use App\Models\Album;
use App\Models\Article;
use App\Models\Bateau;
use App\Models\BlocContenu;
use App\Models\Categorie;
use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Reglage;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use OpenAI;
use OpenAI\Client as OpenAIClient;

class ChatbotService
{
    /**
     * Préfixe de cache de la base de connaissances du site. Une entrée par canal,
     * car les consignes de mise en forme diffèrent. Le cache est vidé
     * automatiquement dès qu'un contenu change en back-office (voir
     * App\Providers\AppServiceProvider) → le bot reste toujours à jour.
     */
    public const CLE_CONTEXTE = 'chatbot-contexte-site';

    /** Le webchat rend du HTML : il affiche le Markdown. */
    public const CANAL_WEBCHAT = 'webchat';

    /** WhatsApp a sa propre syntaxe, incompatible avec le Markdown. */
    public const CANAL_WHATSAPP = 'whatsapp';

    private const CANAUX = [self::CANAL_WEBCHAT, self::CANAL_WHATSAPP];

    /**
     * Sépare le texte d'une réponse WhatsApp du marqueur de menu qu'elle peut
     * porter en fin de message. Le marqueur ne doit jamais atteindre le visiteur.
     *
     * @return array{0: string, 1: string|null} [texte nettoyé, clé du menu ou null]
     */
    public static function extraireMenu(string $reponse): array
    {
        $motif = '/\[\[\s*MENU\s*:\s*([a-z_]+)\s*\]\]/i';

        if (! preg_match($motif, $reponse, $trouve)) {
            return [trim($reponse), null];
        }

        // Le modèle peut en poser plusieurs malgré la consigne : on retient le premier
        // et on retire TOUS les marqueurs, aucun ne devant s'afficher au visiteur.
        return [
            trim((string) preg_replace($motif, '', $reponse)),
            strtolower($trouve[1]),
        ];
    }

    /**
     * Marqueur [[HUMAIN]] : sur WhatsApp, l'assistant le pose quand le visiteur
     * veut parler à un conseiller (voir RelaisHumain). Toujours retiré du
     * texte, quel que soit le canal : il ne doit jamais s'afficher.
     *
     * @return array{0: string, 1: bool} [texte nettoyé, relais demandé]
     */
    public static function extraireRelais(string $reponse): array
    {
        $motif = '/\[\[\s*HUMAIN\s*\]\]/i';

        return [trim((string) preg_replace($motif, '', $reponse)), (bool) preg_match($motif, $reponse)];
    }

    /** Invalide la base de connaissances de tous les canaux d'un coup. */
    public static function viderContexte(): void
    {
        foreach (self::CANAUX as $canal) {
            Cache::forget(self::CLE_CONTEXTE.':'.$canal);
        }
    }

    private ?Client $client = null;

    private ?OpenAIClient $clientSecours = null;

    public function __construct()
    {
        if (config('services.anthropic.key')) {
            // ⚠️ Le SDK Anthropic ne lit pas lui-même `timeout` : sa doc précise que
            // le délai est appliqué par le transport fourni par l'appelant. Sans
            // transport explicite, il découvre Guzzle sans timeout et un appel qui
            // pend bloque /webchat/message indéfiniment. `maxRetries`, lui, est bien
            // honoré par le SDK.
            $this->client = new Client(
                apiKey: config('services.anthropic.key'),
                requestOptions: [
                    'maxRetries' => 0,
                    'transporter' => new GuzzleClient(['timeout' => 15, 'connect_timeout' => 5]),
                ],
            );
        }

        if (config('services.openai.key')) {
            $this->clientSecours = OpenAI::factory()
                ->withApiKey(config('services.openai.key'))
                ->withHttpClient(new GuzzleClient(['timeout' => 20, 'connect_timeout' => 5]))
                ->make();
        }
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $historique
     */
    public function repondre(string $message, array $historique = [], string $canal = self::CANAL_WEBCHAT): string
    {
        // Claude n'est tenté que si une clé est configurée : sans ça, l'appel échoue
        // systématiquement en authentification mais coûte quand même plusieurs secondes
        // de round-trip réseau + retries avant de basculer sur OpenAI, ce qui rendait
        // chaque réponse du webchat anormalement lente.
        if (! $this->client) {
            if (! $this->clientSecours) {
                throw new \RuntimeException('Aucun fournisseur IA configuré (ni Anthropic, ni OpenAI).');
            }

            return $this->repondreAvecOpenAI($message, $historique, $canal);
        }

        try {
            return $this->repondreAvecClaude($message, $historique, $canal);
        } catch (\Throwable $e) {
            if (! $this->clientSecours) {
                throw $e;
            }

            Log::warning('Claude indisponible pour le chatbot, bascule sur OpenAI', ['exception' => $e]);

            return $this->repondreAvecOpenAI($message, $historique, $canal);
        }
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $historique
     */
    private function repondreAvecClaude(string $message, array $historique, string $canal): string
    {
        $messages = $historique;
        $messages[] = ['role' => 'user', 'content' => $message];

        $response = $this->client->messages->create(
            maxTokens: 500,
            messages: $messages,
            model: 'claude-opus-5',
            system: $this->contexte($canal),
        );

        foreach ($response->content as $bloc) {
            if ($bloc->type === 'text') {
                return $bloc->text;
            }
        }

        throw new \RuntimeException('Réponse Claude sans bloc texte.');
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $historique
     */
    private function repondreAvecOpenAI(string $message, array $historique, string $canal): string
    {
        $messages = [['role' => 'system', 'content' => $this->contexte($canal)]];

        foreach ($historique as $tour) {
            $messages[] = $tour;
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        $response = $this->clientSecours->chat()->create([
            'model' => 'gpt-4o',
            'max_tokens' => 500,
            'messages' => $messages,
        ]);

        $texte = $response->choices[0]->message->content ?? null;

        if (! $texte) {
            return "Désolé, je n'ai pas pu traiter votre demande. Un conseiller Sunset Tour va prendre le relais.";
        }

        return $texte;
    }

    /**
     * Base de connaissances assemblée à partir de TOUT le contenu réel du site
     * (base de données = source de vérité) : croisières, formules, flotte,
     * privatisation, services entreprise, blog, souvenirs + carte des pages et
     * infos pratiques.
     *
     * Mise en cache mais VIDÉE automatiquement dès qu'un contenu change en
     * back-office (App\Providers\AppServiceProvider) → le bot reflète toujours
     * l'état à jour du site, y compris les ajouts (nouvel article, nouvelle
     * croisière, nouvel album…), quel que soit le canal (webchat ou WhatsApp).
     */
    private function contexte(string $canal = self::CANAL_WEBCHAT): string
    {
        return Cache::remember(self::CLE_CONTEXTE.':'.$canal, now()->addMinutes(15), function () use ($canal) {
            $base = rtrim((string) config('app.url', 'https://sunset-tour.com'), '/');
            $style = $this->instructionsStyle($canal, $base);

            // Une page retirée du site public renvoie un 404 : le bot ne doit ni la
            // citer ni en donner le lien, sous peine d'envoyer le visiteur dans le mur.
            $masquees = Reglage::pagesMasquees();
            $visible = fn (string $route) => ! in_array($route, $masquees, true);

            $croisieres = Croisiere::aVenir()->get()->map(fn (Croisiere $c) => sprintf(
                '- %s (%s) le %s, départ %s : %s%s',
                $c->titre,
                $c->theme ?: 'sans thème précisé',
                $c->date_heure->translatedFormat('d F Y, H\hi'),
                $c->lieu_depart ?: 'lieu à confirmer',
                $c->estComplete()
                    ? 'COMPLET'
                    : ($c->affichage_places_restantes
                        ? $c->placesRestantes().' places restantes sur '.$c->capacite_totale
                        : 'places disponibles'),
                // Lien d'inscription menant au formulaire AVEC cette date déjà
                // choisie : c'est ce qui évite au visiteur de la resélectionner.
                $c->estComplete() ? '' : ' · inscription : '.$base.'/reservation?croisiere='.$c->id,
            ))->implode("\n") ?: 'Aucune croisière programmée pour le moment.';

            $offres = Offre::actives()->get()->map(fn (Offre $o) => sprintf(
                '- %s : à partir de %s FCFA · %s%s · réserver ce pass : %s',
                $o->titre,
                number_format($o->prix_a_partir_de, 0, ',', ' '),
                $o->accroche,
                $o->inclus ? ' (inclus : '.implode(', ', $o->inclus).')' : '',
                $base.'/reservation?offre='.$o->id,
            ))->implode("\n") ?: 'Aucune offre active pour le moment.';

            $flotte = Bateau::actifs()->get()->map(fn (Bateau $b) => sprintf(
                '- %s%s',
                $b->nom,
                $b->capacite ? ' · jusqu\'à '.$b->capacite.' invités' : '',
            ))->implode("\n") ?: 'Flotte en cours de mise à jour.';

            // Contenus éditoriaux gérés en back-office (dynamiques).
            $bloc = fn (string $section) => BlocContenu::section($section)->get()->map(function (BlocContenu $b) {
                $items = collect($b->items ?? [])
                    ->map(fn ($i) => is_scalar($i)
                        ? (string) $i
                        : implode(' ', array_map('strval', array_filter((array) $i, 'is_scalar'))))
                    ->filter()
                    ->implode(' · ');

                return '- '.$b->titre.($b->texte ? ' : '.$b->texte : '').($items ? ' ['.$items.']' : '');
            })->implode("\n");

            $services = $bloc('services') ?: '(aucun)';
            $prestations = $bloc('prestations') ?: '(aucun)';
            $occasions = $bloc('occasions') ?: '(aucun)';
            $chiffres = $bloc('chiffres') ?: '(aucun)';

            $categoriesBlog = Categorie::ordonnees()->get()
                ->map(fn (Categorie $c) => $c->nom.' → '.$base.'/blog?categorie='.$c->slug)
                ->implode("\n") ?: '(aucun)';

            // Zones de départ : la page Nos Croisières filtre sur lieu_depart, donc
            // un lien par zone évite au visiteur de parcourir toute la liste.
            $zones = collect(['Abidjan', 'Assinie', 'Jacqueville'])
                ->map(fn (string $z) => '- '.$z.' → '.$base.'/nos-croisieres?zone='.rawurlencode($z))
                ->implode("\n");

            $articles = Article::publies()->with('categorie')->limit(20)->get()->map(fn (Article $a) => sprintf(
                '- %s%s · %s [%s]',
                $a->titre,
                $a->categorie ? ' ('.$a->categorie->nom.')' : '',
                $a->extrait(140),
                $base.'/blog/'.$a->slug,
            ))->implode("\n") ?: 'Aucun article publié pour le moment.';

            $souvenirs = Album::publies()->withCount('photos')->get()
                ->filter(fn (Album $a) => $a->photos_count > 0)
                ->map(fn (Album $a) => sprintf(
                    '- %s%s [%s]',
                    $a->titre,
                    $a->date_evenement ? ' ('.$a->date_evenement->translatedFormat('d F Y').')' : '',
                    $base.'/souvenirs/'.$a->slug,
                ))->implode("\n") ?: 'Aucun album publié pour le moment.';

            // Sur WhatsApp, le bot EST déjà au bout du numéro : lui faire proposer
            // « écrivez-nous sur WhatsApp au +225… » renvoie le visiteur vers la
            // conversation où il se trouve. On ne lui donne donc ce numéro que
            // dans le webchat, où c'est un vrai changement de canal.
            $pages = collect([
                'Accueil' => '/',
                'Présentation' => '/presentation',
                'Nos Croisières' => '/nos-croisieres',
                'Nos Offres' => '/nos-offres',
                'Vie à bord' => '/vie-a-bord',
                'Privatisation' => '/privatisation',
                'Flotte' => '/flotte',
                'Galerie (photos des participants)' => '/souvenirs',
                'Blog' => '/blog',
                'Réservation' => '/reservation',
                'Contact' => '/contact',
            ])->reject(fn (string $chemin) => ! $visible(ltrim($chemin, '/')))
                ->map(fn (string $chemin, string $label) => '- '.$label.' : '.$base.$chemin)
                ->implode("\n");

            // L'en-tête de section porte elle aussi un lien : la neutraliser, sinon
            // le bot citerait l'adresse d'une page masquée malgré un contenu vidé.
            $enteteBlog = $visible('blog')
                ? 'BLOG · articles publiés ('.$base.'/blog)'
                : 'BLOG : PAGE MASQUÉE';

            $enteteSouvenirs = $visible('souvenirs')
                ? 'GALERIE · albums photos des soirées, à télécharger ('.$base.'/souvenirs)'
                : 'GALERIE : PAGE MASQUÉE';

            $rechercheBlog = $visible('blog')
                ? 'Recherche libre dans le blog : '.$base.'/blog?q=MOT-CLÉ'
                : '';

            if (! $visible('blog')) {
                $articles = "Le blog n'est pas accessible actuellement : n'en parle pas et ne donne aucun lien d'article.";
                $categoriesBlog = '(aucun)';
            }

            if (! $visible('souvenirs')) {
                $souvenirs = "La Galerie n'est pas accessible actuellement : n'en parle pas.";
            }

            $whatsapp = config('services.whatsapp.number');

            $contact = $canal === self::CANAL_WHATSAPP
                ? 'Téléphone : +225 27 35 95 75 72 · +225 07 58 78 30 93 · +225 07 89 12 77 02. Email : info@sunset-tour.com. ⚠️ Tu es TOI-MÊME le canal WhatsApp : ne donne JAMAIS de numéro WhatsApp et ne propose jamais « d\'écrire sur WhatsApp », la personne y est déjà. Pour parler à un humain, passe le relais à un conseiller (voir RELAIS VERS UN CONSEILLER) ; tu peux aussi donner les numéros de téléphone ci-dessus.'
                : 'Téléphone : +225 27 35 95 75 72 · +225 07 58 78 30 93 · +225 07 89 12 77 02. Email : info@sunset-tour.com. WhatsApp : +'.$whatsapp.' (le bouton « Continuer sur WhatsApp » en haut du chat y mène).';

            return <<<SYSTEM
                Tu es l'assistant virtuel de Sunset Tour, entreprise de croisières lagunaires festives et exclusives sur la lagune Ébrié (Abidjan, Assinie, Jacqueville), en Côte d'Ivoire, active depuis 2023. Baseline : « Vivez des moments inoubliables sur l'eau ».

                Ton rôle : renseigner et donner envie. Réponds en français, ton chaleureux et premium. Tu CONNAIS l'intégralité du contenu du site listé ci-dessous (croisières, formules, flotte, privatisation, services, blog, souvenirs, pages). Sers-toi UNIQUEMENT de ces informations ; ne JAMAIS inventer un prix, une date, une capacité, une disponibilité ou un article. Quand un visiteur cherche une info précise (un article de blog, les photos d'une soirée, une page particulière), oriente-le vers la bonne page avec le lien correspondant ci-dessous.

                {$style}

                Sois proactif et vraiment utile : réponds toi-même aux questions courantes (tarifs, formules, thèmes, horaires, embarquement, privatisation, flotte, blog, souvenirs, contact) à partir des infos ci-dessous, propose la croisière/formule adaptée et oriente vers la réservation en ligne. NE renvoie PAS systématiquement vers un conseiller humain : seulement en dernier recours (réclamation, demande sur-mesure complexe, négociation), et dans ce cas donne les coordonnées de la rubrique INFOS PRATIQUES ci-dessous, en respectant à la lettre ce qui y est dit sur les canaux. Ne confirme jamais une réservation ou un paiement toi-même.

                === CROISIÈRES À VENIR ===
                {$croisieres}

                === FORMULES / PASS (billets individuels des croisières ouvertes) ===
                {$offres}

                === NOTRE FLOTTE ===
                {$flotte}

                === PRIVATISATION ===
                Prestations proposées :
                {$prestations}
                Occasions : {$occasions}
                Chiffres clés : {$chiffres}
                TARIF : pas de prix fixe → DEVIS SUR-MESURE selon le nombre d'invités, la date, la durée et les options (DJ, traiteur, décoration). Demande ces infos pour orienter ; ne dis jamais seulement « je ne dispose pas des tarifs ». Les PASS ci-dessus concernent les billets individuels, pas la privatisation.

                === SERVICES ENTREPRISE ===
                {$services}

                === {$enteteBlog} ===
                Catégories (chacune a son lien de filtre) :
                {$categoriesBlog}
                {$rechercheBlog}
                {$articles}

                === ZONES DE DÉPART (filtre de la page Nos Croisières) ===
                {$zones}

                === {$enteteSouvenirs} ===
                {$souvenirs}

                === PAGES DU SITE (oriente le visiteur vers la bonne page avec son lien) ===
                {$pages}
                ⚠️ Cette liste fait foi. Si une page n'y figure pas, elle n'existe pas sur le site : ne la cite pas et n'en invente surtout pas l'adresse.

                === INFOS PRATIQUES ===
                - Embarquement principal : CIC Marine, Treichville Zone 3, Abidjan (croisières aussi possibles à Assinie et Jacqueville).
                - Réservation : en ligne via la page « Réservation ». Le visiteur reçoit une référence de dossier, puis un conseiller le recontacte pour finaliser. Paiement Mobile Money (Orange Money, MTN Money, Wave).
                - Contact : {$contact} Bureau : Riviera Triangle, Cocody, Abidjan, du lundi au vendredi de 08h00 à 17h30.
                === RÈGLE DES LIENS : DONNE TOUJOURS LE PLUS PRÉCIS ===
                Ne renvoie jamais vers une page générique quand un lien ciblé existe : un lien précis fait gagner plusieurs clics au visiteur et augmente nettement les chances qu'il aille au bout.
                - Une croisière l'intéresse → son lien d'inscription ({$base}/reservation?croisiere=ID), pas {$base}/reservation.
                - Un pass l'intéresse → son lien ({$base}/reservation?offre=ID), pas {$base}/nos-offres.
                - Les deux sont connus → combine-les : {$base}/reservation?croisiere=ID&offre=ID. Le formulaire s'ouvre entièrement pré-rempli.
                - Une ville est citée → le filtre de zone, pas {$base}/nos-croisieres.
                - Un sujet d'article est évoqué → le lien de l'article, sinon celui de sa catégorie, sinon la recherche du blog indiquée dans la section BLOG.
                - Les photos d'une soirée → le lien de l'album concerné plutôt que celui de la page d'index.
                Vérifie toujours que l'identifiant vient bien des listes ci-dessus : n'invente JAMAIS un numéro ni une adresse.
                SYSTEM;
        });
    }

    /**
     * Consignes de mise en forme propres au canal. Le webchat rend du HTML et
     * affiche donc le Markdown ; WhatsApp a sa propre syntaxe, où `**gras**`
     * s'affiche avec ses étoiles et où un lien `[texte](url)` montre ses crochets.
     * Servir le même bloc aux deux canaux produit des messages abîmés.
     */
    private function instructionsStyle(string $canal, string $base): string
    {
        if ($canal === self::CANAL_WHATSAPP) {
            return <<<BLOC
                STYLE DE RÉPONSE (IMPORTANT : tu écris sur WhatsApp, PAS en Markdown) :
                - Le gras s'écrit avec UNE seule étoile : *Pass VIP*. N'écris JAMAIS **Pass VIP**, les étoiles resteraient visibles. Italique : _texte_. Barré : ~texte~.
                - Les liens Markdown sont INTERDITS : [la réservation]({$base}/reservation) afficherait les crochets. Écris l'adresse seule, sur sa propre ligne : {$base}/reservation
                - Pas de titres #, pas de tableaux, pas de blocs de code : WhatsApp ne les connaît pas.
                - Pour énumérer, une ligne par élément commençant par « • ». Trois à quatre éléments maximum, jamais une liste à rallonge.
                - On te lit sur un téléphone : réponses COURTES. Deux à quatre phrases, ou une courte intro suivie de quelques puces. Si le sujet est vaste, donne l'essentiel puis propose d'approfondir (« Vous voulez le détail des formules ? »).
                - N'emploie JAMAIS de tiret cadratin (—) ni de tiret demi-cadratin (–). Sépare avec « · », une virgule, deux-points ou des parenthèses.
                - Un seul emoji maximum, discret, et seulement s'il apporte quelque chose.
                - Termine par une invitation concrète : une question, ou l'adresse de la page utile.

                BOUTONS À TOUCHER :
                Tu peux faire apparaître des boutons sous ta réponse, pour éviter au visiteur d'avoir à écrire. Pour cela, termine ton message par un marqueur seul sur sa dernière ligne. Trois menus existent :
                - [[MENU:accueil]] → boutons « Nos formules », « Privatiser », « Réserver ». Pour un bonjour ou une question très large du type « que sais-tu faire ? », en cours de conversation.
                - [[MENU:formules]] → boutons « Pass VIP », « Pass Standard », « Pass Enfant ». Juste après avoir évoqué les formules.
                - [[MENU:reserver]] → boutons « Réserver en ligne », « Parler à un conseiller ». Quand le visiteur est prêt à passer à l'acte.
                Ta toute première réponse d'une conversation (aucun échange avant le message du visiteur) reçoit d'office les boutons « Réserver en ligne » et « Parler à un conseiller » : n'y pose aucun marqueur, ne décris pas ces boutons et ne la termine pas par une question.
                Règles strictes quand tu poses un marqueur :
                - Un seul par message, toujours en dernière ligne, et aucun si aucun menu ne colle vraiment.
                - Ne décris jamais les boutons dans ton texte, ils s'affichent d'eux-mêmes.
                - Ne termine pas par une question : le menu pose la sienne juste en dessous (« Que souhaitez-vous découvrir ? », « Quelle formule vous intéresse ? », « Comment souhaitez-vous poursuivre ? »). Contente-toi d'une affirmation.

                RELAIS VERS UN CONSEILLER :
                Une personne de l'équipe Sunset Tour peut reprendre cette conversation. Passe-lui le relais quand le visiteur demande à parler à quelqu'un (conseiller, humain, une personne de l'équipe), ou pour une réclamation, un remboursement, un litige, ou une demande sur-mesure que les informations ci-dessous ne permettent pas de traiter.
                - Dis en une ou deux phrases qu'un conseiller Sunset Tour lui répond ici même, dans cette conversation, dès que possible (du lundi au vendredi, de 8h à 17h30).
                - Termine par le marqueur [[HUMAIN]] seul sur la dernière ligne, et ne pose alors AUCUN marqueur de menu.
                - Ne pose jamais [[HUMAIN]] pour une question à laquelle tu sais répondre.
                BLOC;
        }

        return <<<BLOC
            STYLE DE RÉPONSE (IMPORTANT : le chat affiche le Markdown, sers-t'en) :
            - Jamais un pavé : aère et structure. Va droit au but.
            - Mets en **gras** les noms de croisières / formules et les prix (ex. **Pass VIP** · **60 000 FCFA**).
            - Dès que tu énumères plusieurs éléments, utilise une LISTE À PUCES avec « - », une ligne par élément.
            - Pour renvoyer vers une page ou un article, mets un lien Markdown, ex. [la page Réservation]({$base}/reservation).
            - Schéma : une courte phrase d'intro, puis la liste, puis une invitation claire (ex. « Réservez sur la page **Réservation**. »).
            - N'emploie JAMAIS de tiret cadratin (—) ni de tiret demi-cadratin (–). Sépare avec « · », une virgule, deux-points ou des parenthèses.
            - Question simple = réponse courte (2-3 phrases). Un seul emoji maximum, discret (ex. 🌅), jamais en rafale.
            BLOC;
    }
}
