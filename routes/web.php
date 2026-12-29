<?php

use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BateauController as AdminBateauController;
use App\Http\Controllers\Admin\CategorieController as AdminCategorieController;
use App\Http\Controllers\Admin\CodePromoController as AdminCodePromoController;
use App\Http\Controllers\Admin\CommercialController as AdminCommercialController;
use App\Http\Controllers\Admin\FormulaireController as AdminFormulaireController;
use App\Http\Controllers\Admin\SaisieController as AdminSaisieController;
use App\Http\Controllers\Admin\StatistiquesPromoController as AdminStatistiquesPromoController;
use App\Http\Controllers\Admin\CompteController as AdminCompteController;
use App\Http\Controllers\Admin\BlocContenuController as AdminBlocContenuController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\CroisiereController as AdminCroisiereController;
use App\Http\Controllers\Admin\EmbarquementController as AdminEmbarquementController;
use App\Http\Controllers\Admin\EvenementController as AdminEvenementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OffreController as AdminOffreController;
use App\Http\Controllers\Admin\PageHeroController as AdminPageHeroController;
use App\Http\Controllers\Admin\ProspectController as AdminProspectController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\ConversationController as AdminConversationController;
use App\Http\Controllers\Admin\ReferenceClientController as AdminReferenceClientController;
use App\Http\Controllers\Admin\ReglageController as AdminReglageController;
use App\Http\Controllers\Admin\MessageContactController as AdminMessageContactController;
use App\Http\Controllers\Admin\DemandePrivatisationController as AdminDemandePrivatisationController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\BilletController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DecouverteController;
use App\Http\Controllers\EspaceCommercialController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PrivatisationController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SoldeController;
use App\Http\Controllers\WebchatController;
use App\Http\Controllers\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/presentation', [PageController::class, 'presentation'])->name('presentation');
Route::get('/nos-croisieres', [PageController::class, 'nosCroisieres'])->name('nos-croisieres');
Route::get('/nos-offres', [PageController::class, 'nosOffres'])->name('nos-offres');
Route::get('/vie-a-bord', [PageController::class, 'vieABord'])->name('vie-a-bord');
Route::get('/privatisation', [PageController::class, 'privatisation'])->name('privatisation');
// Demande de proforma pour une privatisation. Formulaire distinct de la
// reservation de croisiere : ni pass, ni place a decompter, ni billet.
Route::post('/privatisation', [PrivatisationController::class, 'store'])->name('privatisation.store')->middleware('throttle:10,1');
Route::get('/flotte', [PageController::class, 'flotte'])->name('flotte');
// Espace commercial (module 4 du cahier des charges des codes promo) : hors
// du menu public, accès par identifiant et code personnels.
Route::prefix('espace-commercial')->name('espace.')->group(function () {
    Route::get('/', [EspaceCommercialController::class, 'connexion'])->name('connexion');
    Route::post('/connexion', [EspaceCommercialController::class, 'seConnecter'])->name('se-connecter')->middleware('throttle:20,1');
    Route::post('/deconnexion', [EspaceCommercialController::class, 'deconnexion'])->name('deconnexion');

    Route::middleware(\App\Http\Middleware\EspaceCommercial::class)->group(function () {
        Route::get('/accueil', [EspaceCommercialController::class, 'accueil'])->name('accueil');
        Route::get('/presence', fn () => response()->noContent())->name('presence');
        Route::get('/saisies', [EspaceCommercialController::class, 'saisies'])->name('saisies');
        Route::get('/saisies/{saisie}', [EspaceCommercialController::class, 'modifier'])->whereNumber('saisie')->name('modifier');
        Route::put('/saisies/{saisie}', [EspaceCommercialController::class, 'mettreAJour'])->whereNumber('saisie')->name('mettre-a-jour');
        Route::get('/remplir/{formulaire}', [EspaceCommercialController::class, 'creer'])->name('creer');
        Route::post('/remplir/{formulaire}', [EspaceCommercialController::class, 'enregistrer'])->name('enregistrer');

        // Conversations du webchat et de WhatsApp : boîte partagée avec le
        // back-office (prendre la main, répondre, rendre la main).
        Route::get('/conversations', [\App\Http\Controllers\EspaceConversationController::class, 'index'])->name('conversations.index');
        Route::get('/conversations/{conversation}', [\App\Http\Controllers\EspaceConversationController::class, 'show'])->whereNumber('conversation')->name('conversations.show');
        Route::post('/conversations/{conversation}/repondre', [\App\Http\Controllers\EspaceConversationController::class, 'repondre'])->whereNumber('conversation')->name('conversations.repondre')->middleware('throttle:30,1');
        Route::post('/conversations/{conversation}/prendre', [\App\Http\Controllers\EspaceConversationController::class, 'prendreLaMain'])->whereNumber('conversation')->name('conversations.prendre');
        Route::post('/conversations/{conversation}/rendre', [\App\Http\Controllers\EspaceConversationController::class, 'rendreLaMain'])->whereNumber('conversation')->name('conversations.rendre');
    });
});

Route::get('/reservation', [PageController::class, 'reservation'])->name('reservation');
// Lien court des codes promo : /reserver?promo=CODE ouvre le formulaire avec le
// code appliqué. Les autres paramètres (croisiere, offre) suivent.
Route::get('/reserver', fn (\Illuminate\Http\Request $request) => redirect()->route('reservation', $request->query()))->name('reserver');
Route::post('/reservation/promo', [ReservationController::class, 'promo'])->name('reservation.promo')->middleware('throttle:30,1');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store')->middleware('throttle:10,1');
// Paiement Mobile Money sans redirection. La reservation visee est celle que
// porte la session, jamais un identifiant d'URL : sinon n'importe qui pourrait
// sonder l'etat de paiement d'autrui en essayant des references, et chaque
// appel declencherait en plus une requete vers la passerelle.
// 20 par minute : une relance apres un code errone est le cas courant, et la
// limite precedente arretait un client de bonne foi au bout de dix essais.
Route::post('/reservation/paiement', [ReservationController::class, 'relancerPaiement'])->name('reservation.paiement')->middleware('throttle:20,1');
// Suivi pendant que le client valide sur son telephone : appele toutes les
// quelques secondes, d'ou une limite plus large.
Route::get('/reservation/paiement/statut', [ReservationController::class, 'statut'])->name('reservation.paiement.statut')->middleware('throttle:90,1');
Route::get('/reservation/payment-return', [PaymentWebhookController::class, 'paymentReturn'])->name('reservation.payment-return')->middleware('throttle:20,1');
Route::get('/reservation/payment-cancel', [PaymentWebhookController::class, 'paymentCancel'])->name('reservation.payment-cancel');

// Solder mon paiement : le code reçu après l'acompte ouvre la réservation en
// session ; paiement et suivi ne visent jamais qu'elle.
Route::get('/solder', [SoldeController::class, 'show'])->name('solder');
Route::post('/solder', [SoldeController::class, 'valider'])->name('solder.valider')->middleware('throttle:20,1');
Route::post('/solder/quitter', [SoldeController::class, 'quitter'])->name('solder.quitter');
Route::post('/solder/payer', [SoldeController::class, 'payer'])->name('solder.payer')->middleware('throttle:10,1');
Route::get('/solder/statut', [SoldeController::class, 'statut'])->name('solder.statut')->middleware('throttle:90,1');
// Billet d'embarquement : page publique visée par le QR code. Le jeton tient
// lieu de clé, la limite de débit décourage le balayage de jetons.
Route::get('/billet/{token}', [BilletController::class, 'show'])->name('billet')->middleware('throttle:30,1');

// Page d'accroche visee par le QR code partage sur les flyers et les affiches.
Route::get('/decouvrir', [DecouverteController::class, 'show'])->name('decouvrir');
Route::post('/decouvrir', [DecouverteController::class, 'store'])->name('decouvrir.store')->middleware('throttle:10,1');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

Route::get('/souvenirs', [PageController::class, 'souvenirs'])->name('souvenirs');
// Lien de partage privé (jeton) — défini AVANT la route slug générique pour éviter les collisions.
Route::get('/souvenirs/lien/{token}/zip', [PageController::class, 'souvenirParLienZip'])->name('souvenirs.lien.zip');
Route::get('/souvenirs/lien/{token}', [PageController::class, 'souvenirParLien'])->name('souvenirs.lien');
Route::get('/souvenirs/{album:slug}/zip', [PageController::class, 'souvenirZip'])->name('souvenirs.zip');
Route::get('/souvenirs/{album:slug}', [PageController::class, 'souvenir'])->name('souvenirs.show');

Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{article:slug}', [PageController::class, 'article'])->name('blog.article');

Route::get('/mentions-legales', [PageController::class, 'mentionsLegales'])->name('mentions-legales');
Route::get('/cgv', [PageController::class, 'cgv'])->name('cgv');
Route::get('/confidentialite', [PageController::class, 'confidentialite'])->name('confidentialite');

Route::post('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'handle'])->name('webhooks.whatsapp');
// Chaque appel déclenche une requête sortante vers l'API de confirmation : sans
// limite, l'endpoint devient un levier d'amplification pour un tiers.
Route::post('/webhooks/payment', [PaymentWebhookController::class, 'webhook'])->name('webhooks.payment')->middleware('throttle:60,1');

Route::post('/webchat/message', [WebchatController::class, 'envoyer'])->name('webchat.message')->middleware('throttle:20,1');
// Relevé des réponses d'un conseiller par la fenêtre du visiteur (toutes les
// quelques secondes tant qu'elle est ouverte, moins souvent sinon).
Route::get('/webchat/messages', [WebchatController::class, 'messages'])->name('webchat.messages')->middleware('throttle:40,1');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    // `AuthenticateSession` compare le mot de passe en session a celui en base a
    // chaque requete : c'est lui qui donne son effet au changement de mot de
    // passe, en invalidant les sessions ouvertes ailleurs. Les sessions deja en
    // cours ne sont pas coupees, le middleware pose simplement l'empreinte
    // manquante au premier passage.
    Route::middleware(['auth', \Illuminate\Session\Middleware\AuthenticateSession::class])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        // Compte de la personne connectee et acces de l'equipe.
        Route::get('/compte', [AdminCompteController::class, 'edit'])->name('compte.edit');
        Route::patch('/compte', [AdminCompteController::class, 'update'])->name('compte.update');
        Route::patch('/compte/mot-de-passe', [AdminCompteController::class, 'updateMotDePasse'])->name('compte.mot-de-passe');
        Route::post('/compte/utilisateurs', [AdminCompteController::class, 'storeUtilisateur'])->name('compte.utilisateurs.store');
        Route::delete('/compte/utilisateurs/{utilisateur}', [AdminCompteController::class, 'destroyUtilisateur'])->name('compte.utilisateurs.destroy');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::patch('/croisieres/{croisiere}/toggle-places', [AdminCroisiereController::class, 'togglePlaces'])->name('croisieres.toggle-places');
        // Retrait du site / remise en ligne. Rien n'est supprime : une date
        // passee reste affichee tant que personne ne l'archive.
        Route::patch('/croisieres/{croisiere}/archiver', [AdminCroisiereController::class, 'archiver'])->name('croisieres.archiver');
        Route::resource('croisieres', AdminCroisiereController::class)->except(['show']);

        // Espace événement : participants, pointage, listes à télécharger.
        // Codes promo : routes fixes AVANT la ressource, sinon « statistiques »
        // serait pris pour l'identifiant d'un code.
        Route::get('/codes-promo/statistiques', [AdminStatistiquesPromoController::class, 'index'])->name('codes-promo.statistiques');
        Route::get('/codes-promo/statistiques.xlsx', [AdminStatistiquesPromoController::class, 'xlsx'])->name('codes-promo.statistiques.xlsx');
        Route::get('/codes-promo/statistiques.csv', [AdminStatistiquesPromoController::class, 'csv'])->name('codes-promo.statistiques.csv');
        Route::get('/codes-promo/generation', [AdminCodePromoController::class, 'generation'])->name('codes-promo.generation');
        Route::post('/codes-promo/generation', [AdminCodePromoController::class, 'generer'])->name('codes-promo.generer');
        Route::get('/codes-promo/journal', [AdminCodePromoController::class, 'journal'])->name('codes-promo.journal');
        Route::post('/codes-promo/types', [AdminCodePromoController::class, 'types'])->name('codes-promo.types');
        Route::patch('/codes-promo/{codePromo}/basculer', [AdminCodePromoController::class, 'basculer'])->name('codes-promo.basculer');
        Route::resource('codes-promo', AdminCodePromoController::class)->parameters(['codes-promo' => 'codePromo']);

        // Espace commercial : saisies, comptes, formulaires.
        Route::prefix('espace-commercial')->name('espace.')->group(function () {
            Route::get('/saisies', [AdminSaisieController::class, 'index'])->name('saisies.index');
            Route::get('/saisies/{saisie}', [AdminSaisieController::class, 'show'])->name('saisies.show');
            Route::get('/export/{formulaire}.xlsx', [AdminSaisieController::class, 'xlsx'])->name('saisies.xlsx');

            Route::get('/commerciaux', [AdminCommercialController::class, 'index'])->name('commerciaux.index');
            Route::get('/commerciaux/nouveau', [AdminCommercialController::class, 'create'])->name('commerciaux.create');
            Route::post('/commerciaux', [AdminCommercialController::class, 'store'])->name('commerciaux.store');
            Route::get('/commerciaux/{commercial}', [AdminCommercialController::class, 'edit'])->name('commerciaux.edit');
            Route::put('/commerciaux/{commercial}', [AdminCommercialController::class, 'update'])->name('commerciaux.update');
            Route::post('/commerciaux/{commercial}/code', [AdminCommercialController::class, 'reinitialiser'])->name('commerciaux.code');
            Route::patch('/commerciaux/{commercial}/basculer', [AdminCommercialController::class, 'basculer'])->name('commerciaux.basculer');

            Route::get('/formulaires', [AdminFormulaireController::class, 'index'])->name('formulaires.index');
            Route::post('/formulaires', [AdminFormulaireController::class, 'store'])->name('formulaires.store');
            Route::get('/formulaires/{formulaire}', [AdminFormulaireController::class, 'edit'])->name('formulaires.edit');
            Route::put('/formulaires/{formulaire}', [AdminFormulaireController::class, 'update'])->name('formulaires.update');
            Route::post('/formulaires/{formulaire}/champs', [AdminFormulaireController::class, 'storeChamp'])->name('formulaires.champs.store');
            Route::put('/formulaires/{formulaire}/champs/{champ}', [AdminFormulaireController::class, 'updateChamp'])->name('formulaires.champs.update');
            Route::patch('/formulaires/{formulaire}/champs/{champ}/deplacer', [AdminFormulaireController::class, 'deplacer'])->name('formulaires.champs.deplacer');
            Route::delete('/formulaires/{formulaire}/champs/{champ}', [AdminFormulaireController::class, 'destroyChamp'])->name('formulaires.champs.destroy');
        });

        Route::get('/evenements', [AdminEvenementController::class, 'index'])->name('evenements.index');
        Route::get('/evenements/{evenement}', [AdminEvenementController::class, 'show'])->name('evenements.show');
        Route::get('/evenements/{evenement}/participants.xlsx', [AdminEvenementController::class, 'exportXlsx'])->name('evenements.xlsx');
        Route::get('/evenements/{evenement}/participants.pdf', [AdminEvenementController::class, 'exportPdf'])->name('evenements.pdf');
        Route::get('/evenements/{evenement}/participants/ajouter', [AdminEvenementController::class, 'create'])->name('evenements.participants.create');
        Route::post('/evenements/{evenement}/participants', [AdminEvenementController::class, 'store'])->name('evenements.participants.store');
        Route::get('/evenements/{evenement}/participants/{participant}', [AdminEvenementController::class, 'edit'])->name('evenements.participants.edit');
        Route::put('/evenements/{evenement}/participants/{participant}', [AdminEvenementController::class, 'update'])->name('evenements.participants.update');
        Route::delete('/evenements/{evenement}/participants/{participant}', [AdminEvenementController::class, 'destroy'])->name('evenements.participants.destroy');
        Route::patch('/evenements/{evenement}/presence/{source}/{id}', [AdminEvenementController::class, 'presence'])
            ->whereIn('source', ['inscription', 'reservation'])->whereNumber('id')->name('evenements.presence');

        Route::resource('offres', AdminOffreController::class)->except(['show']);

        // Flotte (embarcations) : le nom de ressource "bateaux" est explicitement
        // lié au paramètre {bateau} pour un binding propre (pas de singularisation
        // hasardeuse d'un mot français par l'inflecteur anglais).
        Route::resource('bateaux', AdminBateauController::class)->parameters(['bateaux' => 'bateau'])->except(['show']);

        // Galeries photos (Vie à bord, Privatisation).
        Route::resource('photos', AdminPhotoController::class)->except(['show']);

        // Albums "Souvenirs" (photos des participants par soirée) + upload AJAX.
        Route::resource('albums', AdminAlbumController::class)->except(['show']);
        Route::post('albums/{album}/photos', [AdminAlbumController::class, 'storePhoto'])->name('albums.photos.store');
        Route::delete('albums/{album}/photos/{photo}', [AdminAlbumController::class, 'destroyPhoto'])->name('albums.photos.destroy');
        Route::patch('albums/{album}/couverture/{photo}', [AdminAlbumController::class, 'setCover'])->name('albums.couverture');
        Route::post('albums/{album}/lien', [AdminAlbumController::class, 'genererLien'])->name('albums.lien.generer');
        Route::delete('albums/{album}/lien', [AdminAlbumController::class, 'revoquerLien'])->name('albums.lien.revoquer');

        // Blog : articles (+ upload d'images inline pour l'éditeur Trix) et catégories.
        Route::post('articles/upload', [AdminArticleController::class, 'upload'])->name('articles.upload');
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('categories', AdminCategorieController::class)->parameters(['categories' => 'categorie'])->except(['show']);

        // Contenus éditoriaux (services entreprise, prestations, occasions, chiffres).
        // Avant la ressource : sinon « entete-raisons » serait pris pour un bloc.
        Route::put('contenus/entete-raisons', [AdminBlocContenuController::class, 'enregistrerEntete'])->name('contenus.entete');
        Route::resource('contenus', AdminBlocContenuController::class)->parameters(['contenus' => 'contenu'])->except(['show']);

        // Bannières de hero éditables (Accueil, Présentation, Privatisation) — jeu fixe,
        // uniquement consultable + modifiable (ni création ni suppression).
        Route::get('heros', [AdminPageHeroController::class, 'index'])->name('heros.index');
        Route::get('heros/{hero}/edit', [AdminPageHeroController::class, 'edit'])->name('heros.edit');
        Route::put('heros/{hero}', [AdminPageHeroController::class, 'update'])->name('heros.update');

        // Messages du formulaire de contact.
        Route::get('/messages', [AdminMessageContactController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [AdminMessageContactController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{message}', [AdminMessageContactController::class, 'destroy'])->name('messages.destroy');

        // Jeu fixe d'interrupteurs : ni création ni suppression, seulement la lecture
        // et la mise à jour groupée.
        Route::get('/reglages', [AdminReglageController::class, 'index'])->name('reglages.index');
        Route::patch('/reglages', [AdminReglageController::class, 'update'])->name('reglages.update');
        Route::patch('/reglages/emails', [AdminReglageController::class, 'updateEmails'])->name('reglages.emails');
        Route::patch('/reglages/theme', [AdminReglageController::class, 'updateTheme'])->name('reglages.theme');
        Route::patch('/reglages/acompte', [AdminReglageController::class, 'updateAcompte'])->name('reglages.acompte');
        Route::patch('/reglages/webchat', [AdminReglageController::class, 'updateWebchat'])->name('reglages.webchat');

        // Contacts recueillis par le QR code, et le QR lui-meme.
        // Les routes fixes passent avant {prospect}, sinon « qr » serait pris
        // pour un identifiant.
        Route::get('/prospects/qr', [AdminProspectController::class, 'qr'])->name('prospects.qr');
        Route::get('/prospects/export-csv', [AdminProspectController::class, 'csv'])->name('prospects.csv');
        Route::get('/prospects/export-pdf', [AdminProspectController::class, 'pdf'])->name('prospects.pdf');
        Route::get('/prospects', [AdminProspectController::class, 'index'])->name('prospects.index');
        Route::get('/prospects/{prospect}', [AdminProspectController::class, 'show'])->name('prospects.show');
        Route::delete('/prospects/{prospect}', [AdminProspectController::class, 'destroy'])->name('prospects.destroy');

        // Répertoire des clients (agrégation des réservations) et ses exports.
        Route::get('/clients', [AdminClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/export-csv', [AdminClientController::class, 'csv'])->name('clients.csv');
        Route::get('/clients/export-pdf', [AdminClientController::class, 'pdf'])->name('clients.pdf');

        // Contrôle des billets à l'embarquement.
        Route::get('/embarquement', [AdminEmbarquementController::class, 'index'])->name('embarquement.index');
        Route::post('/embarquement/recherche', [AdminEmbarquementController::class, 'rechercher'])->name('embarquement.recherche');
        Route::post('/embarquement/{reservation}', [AdminEmbarquementController::class, 'valider'])->name('embarquement.valider');
        Route::delete('/embarquement/{reservation}', [AdminEmbarquementController::class, 'annuler'])->name('embarquement.annuler');

        // Clients et partenaires affiches dans « Ils nous font confiance ».
        Route::resource('references', AdminReferenceClientController::class)
            ->parameters(['references' => 'reference'])
            ->except(['show']);

        // Suivi des echanges de l'assistant, webchat et WhatsApp. Un conseiller
        // peut repondre d'ici sur les deux canaux : sur WhatsApp avec le numero
        // officiel (chaque reponse est un message Twilio facture), sur le
        // webchat dans la fenetre du visiteur.
        Route::get('/conversations', [AdminConversationController::class, 'index'])->name('conversations.index');
        Route::get('/conversations/{conversation}', [AdminConversationController::class, 'show'])->name('conversations.show');
        // Relais humain : réponse d'un conseiller, pause de l'assistant.
        Route::post('/conversations/{conversation}/repondre', [AdminConversationController::class, 'repondre'])->name('conversations.repondre')->middleware('throttle:30,1');
        Route::post('/conversations/{conversation}/prendre', [AdminConversationController::class, 'prendreLaMain'])->name('conversations.prendre');
        Route::post('/conversations/{conversation}/rendre', [AdminConversationController::class, 'rendreLaMain'])->name('conversations.rendre');
        Route::delete('/conversations/{conversation}', [AdminConversationController::class, 'destroy'])->name('conversations.destroy');

        // Demandes de privatisation (bouton « Demander une proforma »).
        Route::get('/privatisations', [AdminDemandePrivatisationController::class, 'index'])->name('privatisations.index');
        Route::get('/privatisations/{privatisation}', [AdminDemandePrivatisationController::class, 'show'])->name('privatisations.show');
        Route::patch('/privatisations/{privatisation}', [AdminDemandePrivatisationController::class, 'update'])->name('privatisations.update');
        Route::delete('/privatisations/{privatisation}', [AdminDemandePrivatisationController::class, 'destroy'])->name('privatisations.destroy');

        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
        Route::patch('/reservations/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
        Route::delete('/reservations/{reservation}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');
        Route::get('/reservations/{reservation}/facture', [AdminReservationController::class, 'facture'])->name('reservations.facture');
        Route::post('/reservations/{reservation}/recapitulatif', [AdminReservationController::class, 'renvoyerRecap'])->name('reservations.recap');
        // Versement encaisse hors du site : especes sur le quai, virement.
        Route::post('/reservations/{reservation}/paiement', [AdminReservationController::class, 'ajouterPaiement'])->name('reservations.paiement');
        // Relit aupres de la passerelle un paiement en ligne reste en attente.
        Route::post('/reservations/{reservation}/verifier-paiement', [AdminReservationController::class, 'verifierPaiement'])->name('reservations.verifier-paiement');
        Route::post('/reservations/{reservation}/envoyer-code', [AdminReservationController::class, 'envoyerCode'])->name('reservations.envoyer-code');
    });
});
