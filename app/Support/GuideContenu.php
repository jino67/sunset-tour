<?php

namespace App\Support;

/**
 * Le guide d'utilisation du site, sous forme de blocs.
 *
 * Une seule source pour les deux formats livrés : le PDF et le document Word
 * sont rendus à partir de ce tableau, donc ils ne peuvent pas diverger.
 *
 * Types de blocs : `section`, `soustitre`, `texte`, `liste`, `etapes`,
 * `tableau`, `encadre`.
 */
class GuideContenu
{
    public static function titre(): string
    {
        return 'Guide d\'utilisation';
    }

    public static function sousTitre(): string
    {
        return 'Site et back-office Sunset Tour';
    }

    /** @return list<array<string, mixed>> */
    public static function blocs(): array
    {
        return array_merge(
            self::demarrer(),
            self::reservations(),
            self::privatisations(),
            self::conversations(),
            self::evenements(),
            self::codesPromo(),
            self::espaceCommercial(),
            self::embarquement(),
            self::clientsEtContacts(),
            self::contenu(),
            self::reglages(),
            self::depannage(),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function demarrer(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Prendre en main'],

            ['type' => 'texte', 'contenu' => "Ce guide s'adresse aux personnes qui vont faire vivre le site au quotidien. Aucune connaissance technique n'est nécessaire : tout se fait depuis un navigateur, sur ordinateur comme sur téléphone."],

            ['type' => 'texte', 'contenu' => "L'espace de gestion s'appelle le back-office. C'est la partie privée du site, invisible pour les visiteurs. Vous y ajoutez les croisières, suivez les réservations, publiez des photos et des articles."],

            ['type' => 'soustitre', 'titre' => 'Se connecter'],
            ['type' => 'texte', 'contenu' => "Rendez-vous sur sunset-tour.com/admin, entrez votre email et votre mot de passe, puis Se connecter. Cochez Rester connecté sur votre appareil personnel pour ne pas retaper le mot de passe chaque jour. Pour sortir : Déconnexion, tout en bas du menu de gauche."],

            ['type' => 'encadre', 'titre' => 'À faire dès le premier jour', 'contenu' => "Changez le mot de passe de départ depuis Mon compte, en bas du menu. Et créez un accès par personne plutôt que d'en partager un seul : chacun garde son mot de passe, et retirer quelqu'un de l'équipe ne force pas tout le monde à en changer."],

            ['type' => 'soustitre', 'titre' => 'Mon compte'],
            ['type' => 'texte', 'contenu' => "Cet écran, tout en bas du menu, sert à trois choses : changer votre nom et votre adresse de connexion, changer votre mot de passe, et gérer les accès de l'équipe."],
            ['type' => 'texte', 'contenu' => "Pour changer de mot de passe, il faut d'abord saisir l'actuel : c'est ce qui empêche quelqu'un qui trouverait votre session ouverte de vous verrouiller dehors. Le nouveau doit faire au moins 10 caractères, avec des lettres et des chiffres. Dès qu'il est changé, tous les autres appareils connectés à votre compte sont déconnectés."],
            ['type' => 'texte', 'contenu' => "Pour ajouter un collègue, remplissez son nom, son email et un mot de passe de départ. Communiquez-le lui de vive voix, et demandez-lui de le changer à sa première connexion. Vous ne pouvez ni supprimer votre propre accès, ni supprimer le dernier restant."],

            ['type' => 'soustitre', 'titre' => 'Le menu'],
            ['type' => 'texte', 'contenu' => "Le menu de gauche ne change jamais. Il est rangé dans l'ordre du quotidien : ce que vous consultez souvent est en haut, ce que vous modifiez rarement est en bas."],
            ['type' => 'texte', 'contenu' => "Sur téléphone et sur tablette, ce menu se replie : touchez le bouton à trois barres en haut à droite pour l'ouvrir. Tout le back-office s'utilise depuis un téléphone, ce qui est commode le jour d'une croisière, à l'embarcadère."],

            ['type' => 'tableau', 'entetes' => ['Entrée', 'À quoi ça sert'], 'largeurs' => [0.3, 0.7], 'lignes' => [
                ['Tableau de bord', "Vue d'ensemble en un coup d'œil"],
                ['Réservations', 'Les demandes de place sur une croisière'],
                ['Privatisations', 'Les demandes de proforma pour un événement privé'],
                ['Événements', 'Les participants de chaque sortie, listes à télécharger'],
                ['Embarquement', 'Vérifier les billets le jour de la croisière'],
                ['Espace commercial', 'Les saisies des commerciaux, leurs comptes, leurs formulaires'],
                ['Codes promo', 'Codes, bénéficiaires et statistiques'],
                ['Clients', 'Répertoire des personnes qui ont réservé'],
                ['Contacts QR', 'Les coordonnées recueillies par le QR code partagé'],
                ['Messages', 'Messages reçus par le formulaire de contact'],
                ['Conversations', "Les échanges de l'assistant ; vous y prenez la main et répondez, sur WhatsApp comme sur le webchat"],
                ['Croisières', 'Les sorties que vous programmez'],
                ['Offres', 'Les formules PASS et leurs tarifs'],
                ['Flotte', 'Vos bateaux'],
                ['Photos des pages', 'Les photos de Vie à bord et de Privatisation'],
                ['Galerie', 'Les albums photos de vos soirées'],
                ['Blog et Catégories', 'Vos articles et leurs rubriques'],
                ['Bannières', 'Les grandes images en haut des pages'],
                ['Contenus', "Les listes de textes réutilisées sur le site, et les cartes « Trois raisons » de l'accueil"],
                ['Ils nous font confiance', "Les clients et partenaires affichés sur l'accueil"],
                ['Réglages', 'Pages à afficher ou cacher, adresses email, habillage'],
                ['Mon compte', "Votre mot de passe et les accès de l'équipe"],
            ]],

            ['type' => 'soustitre', 'titre' => 'Le tableau de bord'],
            ['type' => 'texte', 'contenu' => "Six chiffres, tous cliquables : chacun mène directement à la liste concernée. Le premier, Réservations en attente, est celui à regarder chaque matin. Le deuxième, Croisières à venir, est le plus important à surveiller : s'il tombe à zéro, le site n'a plus rien à montrer et l'assistant n'a plus de date à proposer."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function reservations(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Les réservations'],

            ['type' => 'texte', 'contenu' => "Voici le parcours complet, du formulaire rempli par le visiteur jusqu'à l'embarquement."],

            ['type' => 'etapes', 'items' => [
                'Le visiteur choisit sa date, se présente, compose son groupe et choisit son pass.',
                "S'il paie en ligne, il valide sur son téléphone et sa réservation passe seule en « Confirmée ».",
                "Sinon elle arrive en « En attente », et c'est vous qui encaissez.",
                "Le client reçoit aussitôt un email récapitulatif avec son billet et son QR code.",
                'Vous recevez la même information par email, avec un bouton pour le joindre sur WhatsApp.',
                'Vous le rappelez, encaissez, puis passez la réservation en « Confirmée ».',
                'Le client reçoit un second email : son billet est maintenant valable.',
            ]],

            ['type' => 'soustitre', 'titre' => 'Ce que le client remplit'],
            ['type' => 'texte', 'contenu' => "Nom, prénoms, numéro et e-mail, puis la composition de son groupe : combien d'adultes, combien d'enfants. Le nombre de personnes s'additionne tout seul, il n'a pas à le saisir. Il choisit enfin son pass et peut laisser un commentaire, que vous retrouvez sur sa fiche."],
            ['type' => 'encadre', 'titre' => "L'adresse email est obligatoire", 'contenu' => "C'est par elle que partent le billet et son QR code. Sans adresse, le client n'a aucun justificatif à présenter à l'embarquement."],
            ['type' => 'encadre', 'titre' => 'Les numéros et leur indicatif', 'contenu' => "Partout où le site demande un numéro (réservation, privatisation, page Découvrir, espace commercial et back-office), une liste propose l'indicatif du pays, réglée sur +225 Côte d'Ivoire. Un visiteur de l'étranger choisit son pays ; si le sien n'y figure pas, il tape son numéro complet en commençant par « + ». Le numéro est enregistré avec son indicatif, par exemple +225 07 58 78 30 93, et le bouton WhatsApp des fiches le compose sans retouche. Les numéros enregistrés avant cette liste n'ont pas d'indicatif : ils sont lus comme ivoiriens."],

            ['type' => 'soustitre', 'titre' => 'Comment le prix est calculé'],
            ['type' => 'texte', 'contenu' => "Le pass choisi s'applique aux adultes, et chaque enfant est facturé au tarif du Pass Enfant. Un groupe de deux adultes en Pass Standard et trois enfants paie donc deux fois 35 000 et trois fois 15 000, soit 115 000 francs. Vous n'avez aucun calcul à faire, et le client voit le détail avant de payer."],
            ['type' => 'texte', 'contenu' => "Les montants viennent toujours des prix inscrits dans Offres. Changer un tarif là-bas change aussitôt le calcul, sans toucher à rien d'autre."],

            ['type' => 'soustitre', 'titre' => 'Le paiement par Mobile Money'],
            ['type' => 'texte', 'contenu' => "Le client ne quitte jamais le site. Il choisit son opérateur, saisit son numéro, et reçoit la demande de paiement directement sur son téléphone. Orange Money demande en plus un code de validation, que le client génère lui-même depuis son téléphone ; les autres opérateurs valident sans code."],
            ['type' => 'texte', 'contenu' => "Mobile Money ne fonctionne qu'avec un numéro ivoirien : le champ du numéro de paiement porte +225 d'office. Un client qui a donné un numéro étranger indique le numéro ivoirien qui va payer ; s'il n'en a pas, le site le lui dit et il peut poursuivre sur WhatsApp."],
            ['type' => 'texte', 'contenu' => "Si le paiement échoue parce que le code est erroné ou le solde insuffisant, le client le voit écrit et peut réessayer sans tout ressaisir : sa réservation reste la même, aucun doublon n'est créé."],
            ['type' => 'encadre', 'titre' => 'Si le paiement en ligne est indisponible', 'contenu' => "Le site ne bloque jamais le visiteur : sa demande est enregistrée, il reçoit sa référence et son récapitulatif, et un bouton lui propose de poursuivre sur WhatsApp. Vous encaissez alors comme d'habitude."],

            ['type' => 'soustitre', 'titre' => 'Les trois statuts'],
            ['type' => 'tableau', 'entetes' => ['Statut', 'Ce que ça veut dire'], 'largeurs' => [0.25, 0.75], 'lignes' => [
                ['En attente', 'Demande reçue, place pas encore bloquée'],
                ['Confirmée', 'Place bloquée sur la croisière, billet valable'],
                ['Annulée', 'Place relâchée, billet invalide'],
            ]],

            ['type' => 'encadre', 'titre' => 'Les places se comptent toutes seules', 'contenu' => "Passer une réservation en Confirmée retire automatiquement les places de la croisière. Revenir en arrière les remet. Vous n'avez jamais à compter à la main."],

            ['type' => 'soustitre', 'titre' => 'Ouvrir une réservation'],
            ['type' => 'texte', 'contenu' => "Cliquez sur une ligne de la liste. Vous y trouvez les coordonnées du client et un bouton pour lui écrire sur WhatsApp, la composition de son groupe, le pass retenu, son commentaire, son billet avec le QR code, un bouton Facture ou Proforma à imprimer, et le bloc Gestion pour changer le statut, le montant, le paiement et les notes internes. Pensez à cliquer sur Enregistrer."],
            ['type' => 'texte', 'contenu' => "Le bouton WhatsApp ouvre une conversation déjà écrite, avec le nom du client et sa référence. Vous le trouvez aussi sur le tableau de bord, dans la liste des réservations, et dans l'email que vous recevez à chaque demande."],

            ['type' => 'soustitre', 'titre' => "L'acompte"],
            ['type' => 'texte', 'contenu' => "Vous pouvez laisser le client ne régler qu'une partie en ligne et solder le jour du départ. C'est un réglage : Réglages, section Acompte. Tant qu'il est décoché, le client règle la totalité, comme avant."],
            ['type' => 'texte', 'contenu' => "Vous y fixez aussi le minimum, de deux façons au choix. En pourcentage du total : trente pour cent sur une réservation de 115 000 francs donne un acompte minimum de 34 500 francs. Ou en montant fixe par personne : 10 000 francs par personne pour un groupe de cinq donne 50 000 francs. Le client peut verser plus, jamais moins."],

            ['type' => 'encadre', 'titre' => "L'acompte réserve la place", 'contenu' => "Dès le premier versement, la réservation passe en Confirmée et les places sont retirées de la croisière. Le client a donc sa place, même s'il doit encore le solde. Les places ne sont jamais décomptées deux fois, quel que soit le nombre de versements."],

            ['type' => 'soustitre', 'titre' => 'Suivre les versements'],
            ['type' => 'texte', 'contenu' => "La fiche d'une réservation affiche trois chiffres : le total, ce qui est déjà encaissé, et le reste à payer. En dessous, chaque versement est listé avec sa date, son moyen et, pour un encaissement sur le quai, le nom de la personne qui l'a pris."],
            ['type' => 'etapes', 'items' => [
                "Le client verse son acompte en ligne : le versement apparaît tout seul.",
                "Le jour du départ, l'écran Embarquement affiche le reste à payer à côté de son nom.",
                "Vous encaissez, puis vous le saisissez sur sa fiche : montant, moyen, et c'est enregistré à votre nom.",
                "Quand le reste tombe à zéro, la réservation passe en Soldée.",
            ]],
            ['type' => 'texte', 'contenu' => "La liste des réservations porte la même indication : Soldé, Acompte payé, ou Non payé, avec le reste à encaisser. C'est de là que vous voyez en un coup d'œil ce qui reste à récupérer."],

            ['type' => 'soustitre', 'titre' => 'Le code de paiement et le solde en ligne'],
            ['type' => 'texte', 'contenu' => "Dès que l'acompte est encaissé, en ligne ou au quai, la réservation reçoit un code de paiement unique, du type ST-7K4QX. Le client le reçoit par e-mail et par WhatsApp, et le voit sur la page de confirmation. Avec ce code, il solde lui-même le reste sur la page Solder mon paiement, accessible depuis le menu du site, même à bord depuis son téléphone."],
            ['type' => 'etapes', 'items' => [
                "Le client saisit son code : il voit sa réservation, ce qu'il a déjà payé et le reste.",
                "Il choisit son opérateur et valide sur son téléphone, comme pour l'acompte.",
                "La réservation passe en Soldé et le client reçoit son reçu final par e-mail.",
            ]],
            ['type' => 'texte', 'contenu' => "Sur la fiche de la réservation, vous voyez le code, la date d'envoi et un bouton pour le renvoyer. Si le client paie le reste en espèces, le bouton Marquer comme soldé encaisse le montant exact à votre nom. La liste des réservations se fouille aussi par code de paiement."],
            ['type' => 'encadre', 'titre' => 'Un code ne se devine pas', 'contenu' => "Après cinq codes faux, la page bloque l'appareil pendant quinze minutes. Une réservation annulée ne s'ouvre plus avec son code."],

            ['type' => 'soustitre', 'titre' => 'Renvoyer un billet'],
            ['type' => 'texte', 'contenu' => "Le client a perdu son email, ou s'était trompé d'adresse ? Corrigez l'adresse si besoin, enregistrez, puis cliquez sur Renvoyer le récapitulatif. Un message vous confirme si l'envoi est parti, ou vous explique pourquoi il ne l'est pas."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function conversations(): array
    {
        return [
            ['type' => 'section', 'titre' => "Les échanges de l'assistant"],

            ['type' => 'texte', 'contenu' => "L'assistant répond tout seul aux visiteurs, sur le webchat du site comme sur WhatsApp. L'écran Conversations vous montre ce qu'il a dit, et à qui, et c'est de là qu'un conseiller prend le relais, sur WhatsApp comme sur le webchat. Les commerciaux ont le même écran dans leur espace."],

            ['type' => 'soustitre', 'titre' => 'Chaque nouvelle conversation vous est signalée'],
            ['type' => 'texte', 'contenu' => "Dès qu'un visiteur écrit pour la première fois, ou revient après 24 heures de silence, un e-mail « nouvelle conversation » part aux adresses de notification des Réglages, avec ses premiers messages. Son bouton ouvre le fil ; un second lien l'ouvre dans l'espace commercial. Vous n'avez pas à attendre que le visiteur demande quelqu'un : cliquez sur « Prendre la main » et répondez-lui vous-même."],
            ['type' => 'texte', 'contenu' => "Au-delà de 30 nouvelles conversations dans l'heure, les suivantes ne font plus d'e-mail : une protection contre les robots. Elles restent toutes dans l'écran Conversations."],

            ['type' => 'soustitre', 'titre' => 'Lire un échange'],
            ['type' => 'texte', 'contenu' => "La liste montre les fils les plus récents en premier, avec le début du dernier message. Une pastille signale ceux que personne n'a encore ouverts, comme pour les messages de contact. Les onglets Webchat et WhatsApp séparent les deux canaux."],
            ['type' => 'texte', 'contenu' => "Dans un fil, le visiteur est à gauche ; à droite, l'assistant en foncé et les conseillers en doré, avec leur nom."],

            ['type' => 'soustitre', 'titre' => 'Quand un client demande un conseiller (WhatsApp)'],
            ['type' => 'texte', 'contenu' => "Sur WhatsApp, un client peut demander à parler à une personne : en touchant le bouton « Parler à un conseiller », proposé dès la première réponse de l'assistant, ou en l'écrivant. L'assistant passe aussi la main de lui-même pour une réclamation, un remboursement ou une demande qu'il ne sait pas traiter, et quand il est en panne."],
            ['type' => 'liste', 'items' => [
                "Le client est prévenu qu'un conseiller lui répond dans la même conversation, du lundi au vendredi de 8h à 17h30.",
                "Vous recevez un e-mail « demande un conseiller », aux adresses de notification des Réglages, avec ses derniers messages.",
                "L'assistant se tait sur ce fil : il ne répond plus par-dessus vous.",
                "Le fil porte l'étiquette « Conseiller demandé » et reste compté dans le menu tant que personne n'a répondu.",
                "Si le client écrit encore en attendant, un rappel part au plus toutes les 5 minutes, pour ne pas inonder votre boîte. Après votre réponse, son message suivant vous est signalé tout de suite.",
            ]],

            ['type' => 'soustitre', 'titre' => 'Répondre au client'],
            ['type' => 'texte', 'contenu' => "Ouvrez le fil (le bouton de l'e-mail y mène), écrivez dans « Répondre au client » et envoyez. Sur WhatsApp, le message part du numéro officiel Sunset Tour : le client vous lit dans la même conversation que l'assistant. Sur le webchat, il s'affiche dans la fenêtre de discussion du visiteur, signé « Conseiller Sunset Tour »."],
            ['type' => 'texte', 'contenu' => "Quand vous avez terminé, cliquez sur « Rendre la main à l'assistant ». Si vous oubliez, il reprend de lui-même 24 heures après votre dernier message. Le bouton « Prendre la main » fait taire l'assistant sur un fil, même sans demande du client."],
            ['type' => 'encadre', 'titre' => 'La règle des 24 heures', 'contenu' => "WhatsApp n'autorise une réponse libre que dans les 24 heures qui suivent le dernier message du client. Au-delà, la zone de réponse est remplacée par son numéro : appelez-le, ou attendez qu'il réécrive. Chaque message envoyé compte dans le forfait WhatsApp."],
            ['type' => 'texte', 'contenu' => "Sur le webchat, le visiteur voit votre réponse en quelques secondes s'il est encore sur le site ; sa fenêtre de discussion s'ouvre d'elle-même. Sinon, il la trouve à son prochain passage, s'il revient avec le même navigateur. Pendant que vous avez la main, ses messages vous attendent dans le fil et l'assistant se tait."],

            ['type' => 'soustitre', 'titre' => 'Effacer un échange'],
            ['type' => 'texte', 'contenu' => "Chaque fil a un bouton Supprimer. À utiliser si une personne demande l'effacement de ses messages, ou pour faire le ménage. La suppression est définitive."],
            ['type' => 'texte', 'contenu' => "La page Confidentialité du site indique que ces échanges sont conservés et qu'on peut en demander la suppression. C'est la contrepartie du suivi."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function evenements(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Les événements'],

            ['type' => 'texte', 'contenu' => "Un événement est une croisière d'un type particulier : billetterie, privatisation, team building, excursion, anniversaire ou célébration. Vous le créez dans Croisières, en choisissant son type. Seule la billetterie est vendue sur le site ; les autres types sont des sorties privées, qui n'apparaissent que sur la page Découvrir, où les invités s'enregistrent."],

            ['type' => 'soustitre', 'titre' => "L'espace d'un événement"],
            ['type' => 'texte', 'contenu' => "Dans Événements, chaque sortie a sa page. Les personnes enregistrées sur la page Découvrir et celles qui ont réservé en ligne s'y retrouvent ensemble, triées par pass : VIP d'abord, puis Standard. Les enfants apparaissent sous leur parent. Un événement privé ne vend pas de pass : sa page, ses compteurs et ses listes comptent simplement des adultes et des enfants."],
            ['type' => 'liste', 'items' => [
                "Les compteurs en haut : inscrits, à bord, places restantes.",
                "Une recherche par nom ou téléphone, et un filtre par pass.",
                "Ajouter, modifier ou retirer un participant à la main.",
                "Cocher la présence à l'embarquement.",
                "Télécharger la liste en Excel ou en PDF, avec le logo et une case d'émargement.",
            ]],
            ['type' => 'encadre', 'titre' => 'Partager le lien', 'contenu' => "Le lien de partage d'une sortie privée ouvre la page Découvrir avec cette sortie déjà choisie : c'est lui qu'on envoie aux invités."],

            ['type' => 'soustitre', 'titre' => 'Le formulaire de la page Découvrir'],
            ['type' => 'texte', 'contenu' => "La personne choisit d'abord l'« Événement du jour ». Le reste du formulaire s'adapte aussitôt :"],
            ['type' => 'liste', 'items' => [
                "Croisière en billetterie : la sortie (parmi les croisières en billetterie ouvertes), le pass VIP ou Standard, et les enfants.",
                "Événement privé (privatisation, team building, excursion, anniversaire) : la sortie de ce type et les enfants, sans pass.",
                "Aucun événement de ce type n'est ouvert : la personne laisse seulement ses coordonnées ; pour un événement privé, un lien l'invite à demander une proforma.",
            ]],
            ['type' => 'texte', 'contenu' => "Le site refuse une inscription incohérente, par exemple une croisière en billetterie choisie sous « Privatisation »."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function codesPromo(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Les codes promo'],

            ['type' => 'texte', 'contenu' => "Un code promo sert à deux choses : offrir une réduction au client qui vient par un commercial, un partenaire ou un influenceur, et savoir précisément qui vous rapporte des réservations. Un code à 0 % est permis : il ne sert alors qu'au suivi."],

            ['type' => 'soustitre', 'titre' => 'Créer un code'],
            ['type' => 'texte', 'contenu' => "Codes promo, puis Nouveau code. Vous indiquez le bénéficiaire et son type, la réduction en pourcentage ou en montant fixe par place, les formules concernées, et si besoin des dates et un nombre maximum d'utilisations. Laissez le champ Code vide pour qu'il soit tiré du nom du bénéficiaire. Majuscules et minuscules ne comptent pas."],
            ['type' => 'tableau', 'entetes' => ['Action', 'Comment'], 'largeurs' => [0.3, 0.7], 'lignes' => [
                ['Dupliquer', "Le formulaire s'ouvre rempli avec les mêmes conditions : il reste à changer le bénéficiaire."],
                ['Générer plusieurs codes', "Un préfixe commun et un bénéficiaire par ligne : INFLU et Awa donnent INFLU-AWA."],
                ['Désactiver', "Un clic dans la liste : le code est aussitôt refusé sur le site."],
                ['Supprimer', "Seulement s'il n'a jamais servi. Sinon, désactivez-le : son historique reste."],
                ['Types de bénéficiaire', "En bas de la liste des codes : un type par ligne."],
            ]],

            ['type' => 'soustitre', 'titre' => 'Le lien à partager'],
            ['type' => 'texte', 'contenu' => "Chaque code a son lien, du type sunset-tour.com/reserver?promo=CAROLLE10, avec un bouton Copier. Le client qui l'ouvre arrive sur le formulaire de réservation avec le code déjà saisi et appliqué."],

            ['type' => 'soustitre', 'titre' => 'Ce que voit le client'],
            ['type' => 'texte', 'contenu' => "À la dernière étape de la réservation, la question Avez-vous un code promo ? propose Oui ou Non. En choisissant Oui, il saisit son code et clique sur Appliquer : le prix initial, la réduction et le nouveau total s'affichent aussitôt. Un code refusé est expliqué : code inconnu, expiré, non valable pour cette formule, ou nombre d'utilisations atteint."],
            ['type' => 'encadre', 'titre' => 'La réduction se compte par place', 'contenu' => "Un code de 5 000 francs sur trois places VIP retire 15 000 francs. Un code réservé au Pass VIP ne réduit ni les places Standard ni les places Enfant du même groupe. Tout est revérifié au moment de payer."],
            ['type' => 'texte', 'contenu' => "Le code, le bénéficiaire et la réduction s'affichent sur la fiche de la réservation, sur la facture et dans l'e-mail du client. Une utilisation ne compte qu'une fois la réservation confirmée ; une annulation la libère."],

            ['type' => 'soustitre', 'titre' => 'Les statistiques'],
            ['type' => 'texte', 'contenu' => "L'onglet Statistiques classe les codes, les bénéficiaires ou les types de bénéficiaire, par nombre de réservations ou par chiffre d'affaires réellement encaissé. Pour chacun : les places vendues par formule, le total des réductions accordées et la date de la dernière utilisation. En haut, une comparaison des réservations avec et sans code sur la période."],
            ['type' => 'texte', 'contenu' => "Les filtres portent sur la période (date de réservation ou date de croisière), le type de bénéficiaire, le bénéficiaire et la formule. Les exports Excel et CSV reprennent exactement ce que vous voyez. Un clic sur un code ouvre la liste de ses réservations."],
            ['type' => 'texte', 'contenu' => "L'onglet Journal garde la trace de chaque création, modification, activation, désactivation et suppression : qui, quoi, quand."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function espaceCommercial(): array
    {
        return [
            ['type' => 'section', 'titre' => "L'espace commercial"],

            ['type' => 'texte', 'contenu' => "Les commerciaux remplissent leurs documents de suivi en ligne, à l'adresse sunset-tour.com/espace-commercial, depuis un ordinateur ou un téléphone. Cette page n'apparaît dans aucun menu du site."],

            ['type' => 'soustitre', 'titre' => 'Créer un compte'],
            ['type' => 'etapes', 'items' => [
                "Espace commercial, onglet Commerciaux, puis Nouveau commercial.",
                "Indiquez son nom ; l'identifiant et le code d'accès se créent tout seuls. Vous pouvez lui lier son code promo.",
                "Le code d'accès s'affiche une seule fois, en jaune : transmettez-le au commercial avec son identifiant.",
            ]],
            ['type' => 'encadre', 'titre' => "Code oublié, départ d'un commercial", 'contenu' => "Réinitialiser le code en crée un nouveau, affiché une fois, et ferme les sessions ouvertes avec l'ancien. Désactiver le compte coupe la connexion tout en gardant toutes ses saisies."],

            ['type' => 'soustitre', 'titre' => 'Ce que fait le commercial'],
            ['type' => 'liste', 'items' => [
                "Il remplit le suivi commercial (un échange avec un client par saisie) et le suivi communication.",
                "Il peut enregistrer en brouillon et compléter plus tard ; l'envoi exige les champs marqués d'une étoile.",
                "Il retrouve et corrige ses propres saisies ; il ne voit jamais celles des autres.",
                "Son accueil liste ses relances du jour et en retard, et les résultats de son code promo.",
                "Il gère les conversations du webchat et de WhatsApp comme vous : il prend la main, répond et rend la main. Ses réponses sont signées de son nom. Seule la suppression d'une conversation reste au back-office.",
            ]],
            ['type' => 'texte', 'contenu' => "Par sécurité, cinq codes faux bloquent la connexion pendant quinze minutes, et la session se ferme après trente minutes sans activité."],

            ['type' => 'soustitre', 'titre' => 'Consulter et exporter'],
            ['type' => 'texte', 'contenu' => "L'onglet Saisies montre tout ce que les commerciaux ont rempli, avec des filtres par commercial, par document, par statut et par période. Chaque document s'exporte en Excel, avec les filtres appliqués."],

            ['type' => 'soustitre', 'titre' => 'Modifier un formulaire'],
            ['type' => 'texte', 'contenu' => "L'onglet Formulaires permet d'ajouter un champ, de changer une liste de choix, de rendre un champ obligatoire ou de changer l'ordre avec les flèches. Un champ qui a déjà des réponses ne se supprime pas : désactivez-le, ses réponses restent dans les saisies et les exports. Vous pouvez aussi créer un nouveau document."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function privatisations(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Les demandes de privatisation'],

            ['type' => 'texte', 'contenu' => "Réserver une place et privatiser un bateau sont deux métiers différents : le premier a un tarif affiché, le second se négocie. Ils ont donc chacun leur formulaire, et leur liste."],

            ['type' => 'texte', 'contenu' => "Le bouton Demander une proforma, présent dans le menu du site, sur la page Flotte et sur Nos Offres, mène au formulaire en haut de la page Privatisation. Le visiteur y indique s'il écrit en tant que particulier ou pour une entreprise, le type d'événement, le nombre de personnes, la date souhaitée et son projet."],

            ['type' => 'soustitre', 'titre' => 'Traiter une demande'],
            ['type' => 'etapes', 'items' => [
                "Une pastille apparaît sur Privatisations dans le menu tant que personne n'a ouvert la demande.",
                'Ouvrez la fiche : vous y trouvez son projet dans ses mots, et un bouton WhatsApp déjà rempli.',
                'Rappelez-le, puis faites avancer le statut pour que votre équipe sache où en est le dossier.',
                'Notez dans les notes internes le montant proposé ou la date retenue.',
            ]],

            ['type' => 'tableau', 'entetes' => ['Statut', 'Ce que ça veut dire'], 'largeurs' => [0.3, 0.7], 'lignes' => [
                ['Nouvelle', "Personne ne s'en est encore occupé"],
                ['En cours', 'Vous avez pris contact, la discussion est ouverte'],
                ['Proforma envoyée', "Le devis est parti, vous attendez la réponse"],
                ['Confirmée', "L'événement est vendu"],
                ['Sans suite', "La piste est close, mais la trace reste"],
            ]],

            ['type' => 'encadre', 'titre' => 'La proforma se rédige hors du site', 'contenu' => "Le site recueille la demande et vous donne tout pour rappeler vite. Le document chiffré, lui, se prépare comme vous en avez l'habitude : chaque privatisation est un cas particulier."],

            ['type' => 'texte', 'contenu' => "La liste des types d'événement proposés au visiteur vient de Contenus, section Occasions. Ajoutez-y une occasion et elle apparaît aussitôt dans le menu déroulant du formulaire."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function embarquement(): array
    {
        return [
            ['type' => 'section', 'titre' => "L'embarquement"],

            ['type' => 'texte', 'contenu' => "C'est l'écran du jour de la croisière, pensé pour être utilisé debout, sur un téléphone, à l'embarcadère."],

            ['type' => 'soustitre', 'titre' => 'La méthode la plus rapide'],
            ['type' => 'etapes', 'items' => [
                "Connectez-vous au back-office sur le téléphone qui servira au contrôle. Une seule fois, le matin.",
                "Visez le QR code du client avec l'appareil photo : la page du billet s'ouvre toute seule.",
                'Lisez la bande de couleur en haut de la page, puis validez.',
            ]],
            ['type' => 'texte', 'contenu' => "Aucune application à installer. L'appareil photo du téléphone suffit."],

            ['type' => 'tableau', 'entetes' => ['Couleur', 'Message', 'Que faire'], 'largeurs' => [0.14, 0.3, 0.56], 'lignes' => [
                ['Vert', 'Billet valide', "Appuyez sur Valider l'embarquement, laissez monter"],
                ['Rouge', 'Billet déjà utilisé', "Le code a déjà servi. L'heure et la personne qui l'a validé sont indiquées"],
                ['Rouge', 'Billet annulé', 'La réservation a été annulée'],
                ['Orange', 'En attente de confirmation', 'Vérifiez le paiement avant de laisser monter'],
            ]],

            ['type' => 'soustitre', 'titre' => 'Si le téléphone du client est déchargé'],
            ['type' => 'texte', 'contenu' => "Allez dans Embarquement et tapez sa référence, par exemple ST-8F3K2. Le champ est tolérant : avec ou sans le ST-, en majuscules ou en minuscules. Vous pouvez aussi y coller le lien complet du billet."],

            ['type' => 'encadre', 'titre' => 'Deux garde-fous', 'contenu' => "Un billet ne peut être validé qu'une seule fois : si deux personnes scannent le même code en même temps, seule la première validation passe. En cas d'erreur, ouvrez le billet et cliquez sur Annuler l'embarquement, il redevient valable."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function clientsEtContacts(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Clients et contacts'],

            ['type' => 'soustitre', 'titre' => 'Le répertoire clients'],
            ['type' => 'texte', 'contenu' => "Il rassemble toutes les personnes ayant réservé au moins une fois. Il n'y a rien à remplir : la liste se construit seule à partir des réservations, regroupées par email ou par téléphone. Deux écritures du même numéro, avec ou sans +225, comptent pour un seul client."],
            ['type' => 'texte', 'contenu' => "Pour chacun : le nombre de réservations, le nombre de personnes amenées, le montant total et sa dernière croisière. Le montant ne compte que les réservations confirmées."],

            ['type' => 'soustitre', 'titre' => 'Le QR code à partager'],
            ['type' => 'texte', 'contenu' => "Dans Contacts QR, vous trouvez un QR code et un lien qui mènent tous deux à une page de découverte. Cette page commence par un court formulaire d'enregistrement, puis présente vos prochaines sorties."],

            ['type' => 'etapes', 'items' => [
                "Imprimez le QR code sur vos flyers, vos affiches ou vos cartes : le bouton Télécharger en PNG donne une image de qualité impression.",
                "Ou envoyez simplement le lien par message, par email ou sur vos réseaux.",
                "Les personnes qui remplissent le formulaire apparaissent dans la liste, avec une pastille tant que personne ne les a ouvertes.",
            ]],

            ['type' => 'encadre', 'titre' => 'Savoir quel support fonctionne', 'contenu' => "Avant de générer le QR, donnez-lui un nom de campagne, par exemple salon-2026. Ce nom s'ajoute au lien et apparaît ensuite en face de chaque contact. Un QR par affiche, et vous saurez laquelle a rapporté."],

            ['type' => 'texte', 'contenu' => "Seuls le prénom, le nom, l'adresse email et l'événement du jour sont demandés. Le téléphone, l'organisation, la fonction et le projet restent facultatifs : un formulaire qui réclame trop se fait abandonner."],

            ['type' => 'soustitre', 'titre' => 'Exporter'],
            ['type' => 'texte', 'contenu' => "Les deux listes, Clients et Contacts QR, s'exportent en CSV pour Excel et en PDF pour l'impression. L'export reprend ce que vous voyez à l'écran : si une recherche est active, seules les lignes affichées sortent. Videz la recherche pour tout exporter."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function contenu(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Le contenu du site'],

            ['type' => 'soustitre', 'titre' => 'Les croisières'],
            ['type' => 'texte', 'contenu' => "C'est le cœur du site. Sans sortie programmée, la page Nos Croisières est vide et l'assistant n'a aucune date à proposer. Pour en créer une : Croisières, puis Nouvelle croisière."],

            ['type' => 'tableau', 'entetes' => ['Champ', 'Conseil'], 'largeurs' => [0.3, 0.7], 'lignes' => [
                ['Titre', 'Le nom de la soirée, par exemple Salsa Kizomba Cruise Party'],
                ['Thème', 'Une ou deux ambiances'],
                ['Date et heure', "L'heure de départ réelle"],
                ['Lieu de départ', 'Commencez par la ville : Abidjan, CIC Marine, Treichville Zone 3. Ce début range la croisière dans la bonne zone'],
                ['Capacité totale', 'Le nombre de places du bateau'],
                ['Places réservées', 'Laissez le site le calculer, sauf ventes faites hors du site'],
                ['Statut', 'Ouverte, ou Complète pour fermer les inscriptions'],
                ['Image', 'Une photo nette, format portrait de préférence'],
                ['Places restantes', "Affichées, elles créent un sentiment d'urgence. À désactiver si le bateau se remplit lentement"],
            ]],

            ['type' => 'soustitre', 'titre' => 'Partager une croisière'],
            ['type' => 'texte', 'contenu' => "Dans la liste des croisières, chaque ligne a un bouton Copier. Il copie un lien qui ouvre le formulaire de réservation déjà réglé sur cette date. C'est ce lien qu'on colle dans un message, un statut ou une publication : la personne qui le reçoit n'a plus qu'à se présenter et payer."],

            ['type' => 'soustitre', 'titre' => 'Les dates passées'],
            ['type' => 'texte', 'contenu' => "Une croisière dont la date est passée quitte la liste des prochains départs, mais reste affichée plus bas, dans Nos sorties récentes, sans compte à rebours ni bouton de réservation. Elle montre ainsi vos thèmes et votre rythme aux visiteurs qui découvrent le site entre deux programmations."],
            ['type' => 'texte', 'contenu' => "Quand vous ne voulez plus la montrer, cliquez sur Archiver. Elle sort du site, et rien n'est perdu : ses réservations, ses chiffres et sa photo restent. Un bouton Remettre en ligne la fait revenir. Les trois onglets En ligne, Archivées et Toutes vous disent d'un coup d'œil ce que le site affiche encore."],
            ['type' => 'encadre', 'titre' => 'Archiver plutôt que supprimer', 'contenu' => "Supprimer une croisière efface aussi le lien avec ses réservations passées. Archiver la retire du site en gardant tout. Dans le doute, archivez."],

            ['type' => 'soustitre', 'titre' => 'Les offres, la flotte, les galeries'],
            ['type' => 'texte', 'contenu' => "Les offres sont les formules PASS : titre, accroche, prix de départ, liste de ce qui est inclus, image et ordre d'affichage. Le prix sert aussi au calcul d'une réservation. L'interrupteur Actif retire une formule du site sans la supprimer."],
            ['type' => 'texte', 'contenu' => "La flotte liste vos bateaux. Photos des pages regroupe les visuels de Vie à bord et de Privatisation : pour chacun, indiquez son format, portrait ou paysage. Ce choix décide de la place qu'il prend, et un mauvais format donne une photo rognée."],
            ['type' => 'texte', 'contenu' => "Les tarifs des PASS s'affichent sur la page Nos Croisières, auprès du calendrier : c'est au moment de choisir une date qu'un visiteur veut connaître les prix. La page Nos Offres présente votre offre entreprise et oriente vers l'un des deux parcours."],

            ['type' => 'soustitre', 'titre' => "La page d'enregistrement"],
            ['type' => 'texte', 'contenu' => "C'est la page que vise le QR code imprimé sur vos flyers et vos affiches. Elle commence par le formulaire : la personne qui scanne a déjà l'affiche sous les yeux, lui représenter l'offre ne ferait que rallonger le chemin."],
            ['type' => 'texte', 'contenu' => "Elle recueille le nom, l'e-mail et l'événement du jour, qui décide de la suite du formulaire (voir « Le formulaire de la page Découvrir »). Le téléphone, la date de naissance, la fonction et l'organisation restent facultatifs. La date de naissance sert aux attentions d'anniversaire. Une case distincte, décochée par défaut, demande l'accord pour recevoir vos offres : s'enregistrer et accepter la publicité sont deux choses différentes."],
            ['type' => 'texte', 'contenu' => "Les personnes enregistrées apparaissent dans Contacts QR, exportables en CSV et en PDF."],

            ['type' => 'soustitre', 'titre' => 'La galerie'],
            ['type' => 'texte', 'contenu' => "Créez un album, donnez-lui un titre et la date de l'événement, puis ajoutez les photos. Vous pouvez en sélectionner beaucoup d'un coup : elles montent une par une, sont redimensionnées et redressées automatiquement. Cochez Publié quand l'album est prêt."],
            ['type' => 'texte', 'contenu' => "Pour envoyer un album à un client sans le publier, cliquez sur Générer un lien. Vous obtenez une adresse unique qui fonctionne même si l'album reste privé, et n'apparaît nulle part sur le site. Révoquer le lien coupe l'accès."],

            ['type' => 'encadre', 'titre' => 'Les visages', 'contenu' => "Les pages de la Galerie sont volontairement invisibles pour Google. Prévenez tout de même vos clients que leurs photos sont en ligne, et demandez leur accord avant de publier."],

            ['type' => 'soustitre', 'titre' => 'Le blog'],
            ['type' => 'texte', 'contenu' => "L'éditeur fonctionne comme un traitement de texte. Le chapô est l'accroche reprise dans la liste et sur les réseaux. Un seul article peut être à la une : en cocher un décoche le précédent. Décoché, Publié garde l'article en brouillon, et une date de publication future le garde caché jusqu'à ce jour."],

            ['type' => 'soustitre', 'titre' => 'Ils nous font confiance'],
            ['type' => 'texte', 'contenu' => "Les clients et partenaires affichés sur la page d'accueil. Pour en ajouter un : Ils nous font confiance, puis Ajouter une référence."],
            ['type' => 'tableau', 'entetes' => ['Champ', 'Conseil'], 'largeurs' => [0.3, 0.7], 'lignes' => [
                ['Nom', "Le nom de l'entreprise ou de la famille, tel qu'il doit s'afficher"],
                ['Mention', "Un mot qui situe la collaboration : Privatisation, Team building. Facultatif"],
                ['Adresse de leur site', "Rend le logo cliquable. Facultatif"],
                ['Ordre', 'Le plus petit nombre passe en premier'],
                ['Logo', "Un logo sur fond transparent ou blanc rend le mieux"],
            ]],
            ['type' => 'encadre', 'titre' => 'Sans logo, ça marche quand même', 'contenu' => "Si vous n'avez pas le logo, laissez le champ vide : les initiales s'affichent dans un carré aux couleurs du site. Mieux vaut une initiale propre qu'une case vide, et vous pourrez déposer le vrai logo plus tard."],
            ['type' => 'texte', 'contenu' => "Tant qu'aucune référence n'est enregistrée, la section n'apparaît pas sur le site : une rangée vide dirait l'inverse de ce qu'elle doit dire. Décocher « Afficher sur le site » retire une référence sans la supprimer."],

            ['type' => 'soustitre', 'titre' => 'Bannières et contenus'],
            ['type' => 'texte', 'contenu' => "Les bannières sont les grandes images en haut de l'Accueil, de la Présentation et de la Privatisation : sur-titre, titre, mot d'accent en écriture dorée, sous-titre et image. Un champ laissé vide reprend le texte d'origine. Sur l'Accueil, si le champ vidéo reste vide, c'est l'image qui s'affiche en grand."],
            ['type' => 'texte', 'contenu' => "Les contenus sont les listes de textes réutilisées à plusieurs endroits : services entreprise, prestations, occasions, chiffres clés. Modifiez-les ici plutôt que de demander une intervention technique."],

            ['type' => 'soustitre', 'titre' => 'Les cartes « Trois raisons » de l\'accueil'],
            ['type' => 'texte', 'contenu' => "Dans Contenus, l'onglet « Trois raisons » regroupe les cartes photo de l'accueil et le titre de la section."],
            ['type' => 'liste', 'items' => [
                "Le titre : sur-titre, titre et mot en écriture manuscrite, en haut de l'onglet. Un champ vidé reprend le texte d'origine.",
                "Une carte : « Modifier » pour changer son titre, son texte ou sa photo. Sans nouvelle photo, l'actuelle reste en place.",
                "La photo : JPG, PNG ou WebP, 8 Mo au plus. La carte est en hauteur, donc une photo verticale, ou dont le sujet est au centre, rend le mieux. Le site la redimensionne lui-même.",
                "L'ordre d'affichage range les cartes ; la deuxième est légèrement décalée vers le bas, c'est voulu.",
                "Décocher « Visible sur le site » retire une carte sans la supprimer. Sans aucune carte visible, toute la section disparaît de l'accueil.",
            ]],
            ['type' => 'encadre', 'titre' => 'Des visages sur les photos', 'contenu' => "Une photo où l'on reconnaît des personnes demande leur accord avant d'être mise en avant sur l'accueil."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function reglages(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Les réglages'],

            ['type' => 'soustitre', 'titre' => 'Afficher ou cacher une page'],
            ['type' => 'texte', 'contenu' => "Décochez une page pour la retirer du site : elle disparaît du menu, du pied de page, et son adresse renvoie une erreur. L'assistant cesse également d'en parler. Rien n'est perdu, recochez et tout revient."],
            ['type' => 'texte', 'contenu' => "Pages concernées : Vie à bord, Flotte, Privatisation, Galerie, Blog. L'Accueil, le Contact, la Réservation et les pages légales ne peuvent pas être cachés."],

            ['type' => 'soustitre', 'titre' => "L'acompte"],
            ['type' => 'texte', 'contenu' => "Une case à cocher et un minimum. Décoché, le client règle la totalité en ligne. Coché, il choisit entre la totalité et un acompte, dont le minimum est soit un pourcentage du total, soit un montant fixe par personne : vous choisissez le mode ici. Le détail du suivi est expliqué dans la partie Réservations."],

            ['type' => 'soustitre', 'titre' => 'La bulle de chat'],
            ['type' => 'texte', 'contenu' => "Une petite étiquette apparaît à côté de la bulle de chat pour inviter les visiteurs à poser leurs questions. Vous choisissez son texte, ou vous la retirez, dans la section Bulle de chat. Un visiteur qui la ferme ne la revoit plus de sa visite."],

            ['type' => 'soustitre', 'titre' => "Changer l'habillage du site"],
            ['type' => 'texte', 'contenu' => "Trois déclinaisons des mêmes couleurs de marque vous sont proposées. Cliquez sur celle que vous préférez, puis sur Appliquer ce thème : le changement est immédiat, sur le site public comme dans le back-office, et se défait aussi facilement."],
            ['type' => 'tableau', 'entetes' => ['Thème', 'Ce que ça donne'], 'largeurs' => [0.25, 0.75], 'lignes' => [
                ['Or & blanc', "Vos deux jaunes sur du blanc, avec du noir pour le texte. C'est le réglage actuel"],
                ['Or & nuit', 'Les mêmes jaunes sur des noirs chauds, plus feutré'],
                ['Lagune', 'Le bleu nuit des débuts, avec les mêmes accents dorés'],
            ]],

            ['type' => 'soustitre', 'titre' => 'Qui reçoit les réservations'],
            ['type' => 'texte', 'contenu' => "L'adresse principale est celle de Sunset Tour. Les copies sont les autres personnes à prévenir, une par ligne ou séparées par des virgules. Un encadré récapitule en permanence la liste des destinataires : une adresse mal écrite est ignorée, vérifiez qu'elle apparaît bien dans cet encadré. Ces mêmes adresses reçoivent les alertes « demande un conseiller » et « nouvelle conversation ». Pour qu'un commercial les reçoive, ajoutez son adresse aux copies."],

            ['type' => 'soustitre', 'titre' => "L'assistant automatique"],
            ['type' => 'texte', 'contenu' => "Un assistant répond aux visiteurs dans la bulle de chat du site et sur WhatsApp. Il ne connaît que ce que contient le back-office : vos croisières, vos tarifs, vos articles, vos albums. Dès que vous modifiez quelque chose, il le sait dans la minute, et il ne peut rien inventer."],
            ['type' => 'texte', 'contenu' => "Conséquence au quotidien : si une information manque sur le site, l'assistant ne pourra pas la donner. Un tarif absent, une croisière non programmée, et il répondra qu'il n'a pas l'information."],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function depannage(): array
    {
        return [
            ['type' => 'section', 'titre' => 'Que faire si'],

            ['type' => 'tableau', 'entetes' => ['Situation', 'Solution'], 'largeurs' => [0.35, 0.65], 'lignes' => [
                ["Le site n'affiche aucune date à venir", "Toutes les dates sont passées. Programmez de nouvelles sorties : en attendant, le site propose la privatisation"],
                ['Une vieille croisière est encore affichée', "C'est voulu, elle reste jusqu'à ce que vous l'archiviez. Croisières, puis Archiver"],
                ["Un client dit que le paiement n'a pas marché", "Regardez sa fiche : si le paiement n'est pas passé, elle est restée En attente. Rappelez-le, encaissez, puis passez-la en Confirmée"],
                ['Le client ne reçoit pas la demande sur son téléphone', "Vérifiez le numéro Mobile Money saisi : c'est celui qui porte le compte, pas forcément son numéro de contact"],
                ['Un client étranger ne peut pas payer en ligne', "Mobile Money n'accepte que les numéros ivoiriens. Il indique le numéro ivoirien qui paie, sinon encaissez-le autrement : WhatsApp, virement ou au quai"],
                ['Orange Money refuse le code', "Le code expire vite. Demandez-lui d'en générer un nouveau et de réessayer aussitôt"],
                ["Un client n'a pas reçu son email", "Vérifiez son adresse dans sa réservation, puis Renvoyer le récapitulatif. Faites-lui regarder ses courriers indésirables"],
                ["Le QR code ne s'ouvre pas", "Le téléphone qui scanne doit être connecté à internet. Sinon, tapez la référence à la main"],
                ['Une photo apparaît coupée', 'Son format est mal renseigné. Corrigez portrait ou paysage dans Photos des pages'],
                ['Les places restantes sont fausses', "Elles se calculent sur les réservations confirmées. Vérifiez qu'aucune réservation payée n'est restée en attente"],
                ['Je me suis trompé de statut', 'Remettez le bon statut, les places se réajustent automatiquement'],
                ["Je ne vois pas le choix de l'acompte sur le site", 'Il est désactivé par défaut. Réglages, section Acompte, cochez la case'],
                ['Un client a payé le solde en espèces', "Ouvrez sa fiche, bloc Règlement, saisissez le montant et le moyen, puis Encaisser"],
                ['Le reste à payer me semble faux', "Il se calcule sur les versements listés plus bas dans la fiche. Vérifiez qu'aucun encaissement en espèces n'a été oublié"],
                ['Personne ne remplit le formulaire du QR', 'Vérifiez que le QR imprimé est net et assez grand, et que le lien ouvre bien la page'],
                ["L'assistant a mal répondu à quelqu'un", "Ouvrez Conversations, relisez le fil, cliquez sur « Prendre la main » et répondez au client depuis le fil"],
                ["La section Ils nous font confiance n'apparaît pas", "Elle ne s'affiche que si au moins une référence est enregistrée et cochée"],
                ["Je ne reçois pas l'alerte « demande un conseiller »", "Vérifiez que votre adresse figure dans l'encadré des destinataires, dans Réglages, et regardez vos courriers indésirables. Pendant qu'un client attend, un rappel part au plus toutes les 5 minutes"],
            ]],

            ['type' => 'texte', 'contenu' => "Si un visiteur se trompe d'adresse, il tombe sur une page aux couleurs du site qui lui propose le menu et quatre raccourcis. Vous n'avez rien à faire : c'est automatique."],

            ['type' => 'section', 'titre' => 'Les bons réflexes'],
            ['type' => 'liste', 'items' => [
                'Traitez les réservations en attente chaque matin.',
                "Programmez vos croisières à l'avance : le site n'affiche que ce qui existe.",
                'Demandez leur accord aux participants avant de publier leurs photos.',
                "Exportez la liste des clients de temps en temps : c'est votre fichier commercial.",
                'Donnez un nom de campagne à chaque QR code que vous imprimez.',
                "Archivez une vieille croisière plutôt que de la supprimer.",
                'Partagez le lien copié depuis la liste des croisières : il mène droit à la bonne date.',
                "Un accès par personne, et un mot de passe que personne d'autre ne connaît.",
            ]],

            // Signature et contact technique. Elle vit dans le guide, remis a
            // l'equipe, et non sur le site public d'ou le client l'a fait
            // retirer. Pas de symbole hors Windows-1252 ici : le PDF est ecrit
            // a la main et convertit son texte dans ce jeu, un coeur en
            // ressortirait en caractere parasite.
            ['type' => 'encadre', 'titre' => 'Une question technique ?', 'contenu' => "Ce site a été crafted by zoldyck. Pour une question technique, un réglage délicat ou une évolution du site, écrivez directement sur WhatsApp : wa.me/22667477535"],
        ];
    }
}
