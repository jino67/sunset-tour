# Sunset Tour — Proposition de refonte immersive
### Vers un site vitrine "signature", niveau agence premium

---

## Cadrage

Contrat GOOD FOR YOU SARL : 550 000 FCFA TTC, périmètre de base (socle Laravel MVC, back-office, pages Offres/Croisières, pages légales, webchat, chatbot WhatsApp). Le délai a été repoussé côté client, donc le calendrier n'est plus la contrainte bloquante qu'il était — le scope ci-dessous est traité comme **un seul livrable complet**, pas en paliers séparés : la couche immersive (motion, vidéo, loader) et une bonne partie des idées avancées (carte interactive, réservation en ligne avec paiement, compteurs live) sont incluses dès la construction, pas repoussées en post-livraison. Seul le remplacement des clips vidéo IA par du vrai tournage drone reste une amélioration ultérieure naturelle (ça ne dépend pas de nous, ça dépend d'un shooting local).

---

## 1. Vision

Sunset Tour vend une expérience — coucher de soleil, eau, fête, exclusivité — sur la lagune Ébrié. Le site actuel (neuf sections, ton "cadre idéal pour vos célébrations") ne rend pas justice à ce positionnement : c'est un site vitrine classique, pas une expérience.

L'objectif : que le visiteur ressente **avant même de lire un mot** qu'il est sur le point de vivre quelque chose d'exclusif. Le site doit fonctionner comme un teaser cinématographique de la croisière elle-même — eau qui bouge, lumière dorée, embarcation qui glisse, transitions fluides — pas comme un catalogue de prestations.

Trois références qui cadrent bien la direction (issues de `inspi/`) :

| Référence | Ce qu'on en garde |
|---|---|
| **Umbrella** (location bateaux) | Hero plein cadre en vue aérienne, typo serif éditoriale, sobriété chromatique |
| **Sud Nivernais Tourisme** | Découpes organiques en vagues entre sections, cartes d'agenda/événements, nav par icônes |
| **RC Marine** | Hero sombre avec grand visuel bateau, bloc "Événements nautiques" en carte flottante — modèle direct pour "Nos Croisières" |

Plus les 3 planches Pinterest sauvegardées dans `idees-brouillons.txt` (à garder comme moodboard de référence continue pendant le design).

---

## 2. Direction artistique

**Palette** — Partir du sunset déjà présent dans l'identité actuelle, mais le structurer :
- Fond profond : bleu-nuit lagune (`#0B1F2B` à `#0F2B3D`) — pour les hero et le header
- Dégradé signature coucher de soleil : corail → ambre → rose poudré, utilisé en accents (CTA, séparateurs, hover states) — jamais en fond plein
- Sable/blanc cassé pour les sections de contenu clair
- Un vert lagune profond en touche secondaire (rappel de l'eau, contraste avec le corail)

**Typographie** — Pairing éditorial/voyage haut de gamme :
- Une serif display élégante pour les titres (type Fraunces, Canela, Cormorant — à tester) → donne le ton "carte de vœux exclusive" vu chez Umbrella
- Une sans-serif géométrique discrète pour le corps de texte et l'UI (type Inter, General Sans)

**Ton visuel** — Photographie/vidéo drone et golden hour, jamais de stock générique "tourisme". Grain cinématographique léger, pas de filtres criards. Les découpes de section en vagues douces (référence Sud Nivernais) remplacent les séparateurs droits classiques — cohérent avec le thème nautique et sert aussi de repère de navigation visuelle.

**Curseur & micro-détails** — Un curseur personnalisé qui laisse un sillage discret façon sillage de bateau au survol des zones interactives (subtil, désactivé sur mobile/tactile).

---

## 3. Architecture du site

Reprend la structure existante (que les visiteurs et référencement connaissent déjà) et les pages imposées par le contrat, réorganisées autour d'un parcours de conversion clair :

```
Accueil
Présentation (l'histoire, la lagune, la promesse)
Nos Croisières      ← page dynamique, contractuelle
Nos Offres           ← grille tarifaire responsive, contractuelle
Vie à bord            (galerie immersive, ambiance)
Privatisation         (événementiel haut de gamme)
Flotte                (les embarcations)
Réservation           (tunnel de réservation + relais WhatsApp)
Contact
Mentions légales / CGV / Politique de confidentialité   ← pages légales, contractuelles
[Back-office admin]   ← non public, contractuel
```

---

## 4. Détail page par page

### Accueil
- **Hero plein écran en vidéo boucle** (voir section 7) : vue aérienne lente d'une lagune au coucher de soleil, un bateau qui glisse, léger grain cinéma. Overlay dégradé bleu-nuit → transparent pour garder le texte lisible.
- Accroche courte, typo serif large : quelque chose comme *"La lagune, autrement."* ou *"Le coucher de soleil ne se regarde pas. Il se vit."* (à affiner avec le client).
- CTA unique et clair : *Réserver ma croisière* — pas de dilution en 5 boutons.
- Scroll-storytelling en 3-4 blocs qui déroulent la promesse : la lagune → l'embarcation → l'ambiance à bord → l'exclusivité de la privatisation — chaque bloc se révèle au scroll avec parallax léger (photos qui se décalent à vitesses différentes, texte qui glisse en fondu).
- Bloc "prochaine croisière" en avant-première teasant la page Nos Croisières (compte à rebours + places restantes si l'admin l'active).
- Bandeau réseaux sociaux / avis clients en fin de page.

### Présentation
- Récit de marque : pourquoi Sunset Tour, depuis 2023, la lagune Ébrié comme terrain de jeu. Mise en page éditoriale (grandes images, texte en colonne étroite, citations extraites en typo serif géante).
- Une carte interactive stylisée (pas un simple embed Google Maps) montrant Abidjan / Assinie / Jacqueville comme zones desservies, avec des points cliquables qui révèlent un aperçu (courte description + lien vers l'offre correspondante), dans l'esprit de la carte vue chez Sud Nivernais.

### Nos Croisières *(page contractuelle — cœur de l'idée "places restantes")*
- Grille/agenda dynamique des croisières programmées, filtrable par date ou type (thématique, groupe, dimanche).
- Chaque croisière = une carte avec : date, thème, capacité totale, **places restantes en temps réel**, CTA réservation. L'affichage du compteur de places est **activable/désactivable par l'admin** (toggle back-office), comme demandé dans les brouillons.
- Pour les croisières du dimanche récurrentes : mise en avant visuelle distincte (badge "Croisière du dimanche"), cohérente avec la demande initiale.
- Inspiration directe du bloc "Événements nautiques" de RC Marine, mais en carte plus généreuse avec visuel par croisière plutôt qu'une simple liste texte.
- État "complet" clairement différencié (carte grisée, CTA remplacé par "Liste d'attente" ou masqué selon choix client).

### Nos Offres *(page contractuelle — grille tarifaire)*
- Grille responsive de formules (ex. Croisière groupe / Privatisation / Événement sur-mesure), présentée comme des "expériences" plutôt que des lignes de tarif brutes — cartes avec visuel, courte accroche, ce qui est inclus, à partir de X FCFA.
- Table comparative optionnelle en accordéon sur desktop pour le détail complet, repliée par défaut pour ne pas alourdir visuellement.

### Vie à bord
- Galerie immersive : mélange photo/vidéo courtes en boucle (ambiance, musique, coucher de soleil, convives), en grille asymétrique façon moodboard plutôt qu'un carrousel classique.
- Lightbox plein écran fluide au clic, transitions douces entre médias.

### Privatisation
- Page à part, positionnement plus premium encore (mariages, anniversaires, entreprises). Ambiance visuelle plus feutrée, dorée, avec un formulaire de demande dédié ("Composez votre soirée") plutôt qu'un simple formulaire de contact générique.

### Flotte
- Présentation de chaque embarcation en fiche : visuel(s), capacité, équipements, ambiance. Carousel avec léger effet de profondeur/parallax au survol (les cartes bateau réagissent légèrement au mouvement de la souris — clin d'œil discret au "flottement" sans faire de vraie 3D lourde ici).

### Réservation
- Tunnel complet en ligne (3-4 étapes) : choix de la croisière/offre (avec places restantes visibles en direct) → informations passager → **paiement en ligne** → confirmation, avec relais vers le chatbot WhatsApp Business pour toute question ou finalisation manuelle si le client préfère.
- Pour le paiement, options adaptées au marché ivoirien : Mobile Money (Orange Money, MTN Money, Wave) via un agrégateur comme **CinetPay** ou **PayDunya** — évite de gérer plusieurs intégrations opérateur séparément, et couvre aussi carte bancaire si besoin.
- Barre de progression stylisée en forme de trajectoire de bateau (petit clin d'œil motion, pas juste un stepper générique).
- Confirmation par e-mail + message WhatsApp automatique récapitulant la réservation (utile aussi pour la gestion des places restantes côté back-office).

### Contact / pages légales
- Contact : formulaire + carte + les 3 numéros + horaires actuels, webchat intégré en bulle flottante redessinée aux couleurs de la marque (pas le widget par défaut du fournisseur).
- Pages légales : sobres, lisibles, cohérentes visuellement avec le reste (pas un simple export Word collé dans une page blanche).

---

## 5. Le loader et la navigation — les deux idées du brouillon

**Loader d'entrée** — Au premier chargement : une petite embarcation en SVG qui flotte sur une surface d'eau qui semble réaliste (vagues douces, reflets de lumière), pendant 1-2 secondes max, puis se fond dans le hero vidéo. Techniquement : un shader d'eau procédural léger (pas de vidéo ici, pour que ce soit instantané) + le bateau en SVG animé par-dessus. Doit rester **sautable** (pas de loader qui bloque un retour visiteur) et **désactivé après la première visite** (cookie/session) pour ne pas ralentir la navigation interne.

**Navigation** — Au survol/sélection de chaque item de menu, un fond discret avec une petite illustration de bateau "3D" (isométrique, style vecteur soigné) apparaît derrière le libellé, différente selon la section (ancre, voile, gouvernail...). Effet léger, jamais intrusif, désactivé sur mobile où l'espace ne le permet pas.

---

## 6. Système de motion design

- **Scroll-driven storytelling** sur l'accueil et la page Présentation : les blocs se révèlent en fondu/translation au scroll, avec du parallax multi-couches (arrière-plan plus lent que le premier plan).
- **Smooth scroll** global (inertie douce type Lenis) pour que toute la navigation ait la même sensation "liquide" que l'eau du thème.
- **Transitions de page** fluides (fondu enchaîné avec léger effet de vague) plutôt que des rechargements bruts — donne une sensation d'app plutôt que de site multi-pages classique.
- **Micro-interactions** : boutons avec léger effet de "vague" au clic, cartes flotte/croisière qui se soulèvent légèrement au survol (ombre + translation Y), compteurs animés qui s'incrémentent à l'entrée dans le viewport — branchés sur des données réelles du back-office (nombre de croisières déjà organisées, places réservées ce mois-ci) plutôt que des chiffres figés en dur, pour que le site reste crédible et vivant sans retouche manuelle.
- **Fallback accessibilité** : tout le système de motion doit respecter `prefers-reduced-motion` — versions statiques/instantanées pour les visiteurs qui le demandent.

---

## 7. Vidéo & 3D en arrière-plan — comment les traiter

Deux approches complémentaires, à ne pas confondre :

1. **Vidéo cinématique** pour les hero (accueil, privatisation, vie à bord) — émotion et texture, mais coûteux en poids/perf, à traiter en boucle courte (6-10s), compressée, avec une image statique de repli sur mobile/connexion lente.
2. **Eau procédurale (shader léger)** pour le loader et les petits éléments récurrents (fond du menu, arrière-plan discret sous certaines cartes) — instantané, aucun poids de fichier vidéo, animable en continu sans boucle visible.

---

## 8. Assets à générer — prompts et outils

Le client n'a probablement pas de tournage drone professionnel disponible. Recommandation : **générer les plans qui ne montrent pas de vrais visages/personnes réelles avec de la vidéo IA** (paysage, eau, bateau vide) — fiable et sans souci de droit à l'image — et **garder de la vraie photo/vidéo (fournie par le client ou un shooting local)** pour tout ce qui montre des convives, du personnel, ou la marque elle-même, pour rester crédible et éviter l'uncanny valley sur des visages.

| Asset | Usage | Outil recommandé | Prompt suggéré |
|---|---|---|---|
| Hero lagune coucher de soleil (boucle 8-10s) | Vidéo hero Accueil | **Google Veo 3** (via Flow/Gemini) ou **Runway Gen-4** | *"Cinematic aerial drone shot slowly gliding over a calm lagoon at golden hour sunset, a sleek white boat cruising and leaving a soft wake, warm orange and pink sky reflected on the water, tropical shoreline softly out of focus in the background, slow smooth left-to-right camera movement, photorealistic, warm cinematic color grade, no text, no logos, seamless loopable motion, 4K"* |
| Eau en gros plan pour le loader (boucle courte, silencieuse) | Fond du loader | **Google Veo 3** ou **Kling 2.0** | *"Extreme close-up, top-down shot of gentle turquoise lagoon water surface, soft ripples catching golden sunset light, ultra realistic water texture, slow motion, seamless loop, no boats, no people, calm premium mood, 4K"* |
| Plan large lagune / rive (fond page Présentation) | Section "notre histoire" | **Runway Gen-4** ou **Luma Dream Machine** | *"Wide establishing shot of a calm lagoon at dusk, small boats moored near a wooden pier, warm golden light, gentle breeze moving palm leaves, cinematic travel documentary style, photorealistic, no people, no text"* |
| Ambiance festive à bord (si pas de tournage réel disponible) | Page Vie à bord (à utiliser seulement en placeholder, à remplacer par du vrai contenu client dès que possible) | **Runway Gen-4** | *"Slow-motion cinematic shot of a boat deck at golden hour, string lights swaying gently, drinks on a wooden table, warm light flare, ocean breeze, lifestyle commercial aesthetic, no visible faces in focus, no logos or text"* |
| Bateau/photo produit pour la Flotte | Fiches bateaux | **Midjourney v6.1** ou **Flux 1.1 Pro** | *"Professional yacht photography, sleek white cruise boat on calm turquoise lagoon at golden hour, three-quarter front angle, warm cinematic lighting, soft reflection on water, editorial travel magazine style, ultra sharp, 16:9"* |
| Illustration bateau "3D" pour le menu/loader | Nav + loader | **Recraft V3** (bon rendu vectoriel propre) ou **Midjourney** puis vectorisation manuelle | *"Minimalist isometric illustration of a small cruise boat, soft gradient shading, sunset color palette (coral, amber, deep teal), clean vector style, centered composition, transparent background, icon design, no text"* — à décliner en 4-5 variantes (ancre, voile, gouvernail, vague) pour les différents items de menu |
| Motif/texture vague pour séparateurs de section | Découpes SVG entre sections | Pas d'IA nécessaire — tracé vectoriel simple (Figma/Illustrator) à partir des captures Sud Nivernais comme référence de style | — |
| Ambiance sonore discrète (optionnel, off par défaut) | Micro-son au clic/hover si activé par le visiteur | **ElevenLabs Sound Effects** ou banque sous licence (Epidemic Sound) — éviter l'IA pour tout ce qui ressemble à de la musique composée, préférer du son sous licence claire | *"Soft, subtle water splash and gentle wave lapping, short 1-2 second UI sound effect, no music, clean and premium"* |

**Points de vigilance sur les assets IA :**
- Toujours vérifier les conditions d'usage commercial de l'outil choisi (Veo 3 via Gemini a des conditions différentes selon le plan ; Runway/Kling ont des licences business dédiées).
- Ne jamais utiliser de génération IA pour représenter le personnel réel, le gérant, ou des clients existants identifiables — uniquement pour des plans "impersonnels" (eau, paysage, bateau vide).
- Prévoir un remplacement progressif par du vrai contenu (photographe/drone local à Abidjan) dès que le budget du client le permet — les vidéos IA sont un excellent point de départ pour livrer vite, pas une fin en soi pour la crédibilité à long terme de la marque.

---

## 9. Modèle de données conceptuel — "Nos Croisières"

Pas de code ici, juste les champs à prévoir côté back-office pour que l'idée "places restantes" fonctionne :

- Croisière : titre, thème, date/heure, lieu de départ, capacité totale, places déjà réservées (→ places restantes calculées), statut (ouverte / complète / annulée), récurrence (ponctuelle / dimanche récurrente), visuel(s), **`affichage_places_restantes` (booléen, contrôlé par l'admin)**.
- Cette dernière option répond directement à la demande *"si c'est voulu par l'admin"* du brouillon : un simple interrupteur en back-office, par croisière ou global.

---

## 10. Plan de construction

Un seul livrable, construit dans cet ordre (chaque étape s'appuie sur la précédente, mais rien n'est mis de côté pour "plus tard") :

1. **Fondations** — Socle Laravel MVC, back-office + authentification admin, système de design (palette, typo, composants de base : boutons, cartes, séparateurs en vague).
2. **Pages fonctionnelles** — Nos Offres (grille tarifaire), Nos Croisières (avec places restantes en direct et toggle admin), Flotte, Contact, pages légales, intégration webchat + chatbot WhatsApp.
3. **Couche signature** — Loader eau + bateau flottant, illustrations bateau au menu, hero vidéo (assets IA en attendant un vrai tournage), scroll-storytelling sur Accueil/Présentation, smooth scroll, transitions de page en fondu-vague, curseur personnalisé, galerie Vie à bord immersive.
4. **Fonctionnalités avancées** — Carte interactive des zones desservies, tunnel de réservation en ligne complet avec paiement (CinetPay/PayDunya), compteurs animés branchés sur les données réelles du back-office.
5. **Amélioration continue post-lancement** — Remplacement progressif des clips vidéo IA par du vrai tournage drone local dès qu'un shooting est organisé ; c'est la seule chose qui reste volontairement hors de la construction initiale, puisqu'elle dépend d'une ressource externe (le shooting) et non du développement.

---

## 11. Ce qui justifie le positionnement "50 000$+"

- Une direction artistique cohérente de bout en bout (palette, typo, ton) plutôt qu'un thème générique habillé aux couleurs du client.
- De la vidéo et du mouvement utilisés avec intention narrative (scroll-storytelling), pas en simple décoration.
- Des détails d'auteur qui ne s'improvisent pas (loader eau+bateau, illustrations de nav sur-mesure, transitions de page) — ce sont ces détails, pas les fonctionnalités de base, qui séparent un site "correct" d'un site "que quelqu'un a soigné".
- Une donnée vivante (places restantes, croisières à venir) qui rend le site utile en continu, pas juste beau au lancement.
- Une architecture pensée pour être tenue dans le temps par le client (back-office clair) sans dépendre du développeur pour chaque mise à jour de contenu.

---

## 12. Prochaines étapes

1. Valider la direction artistique (palette + typo + ton des accroches) avec le client avant de produire le moindre asset.
2. Générer 2-3 essais de la vidéo hero avec les prompts ci-dessus, choisir la meilleure prise avant de construire le hero autour.
3. Démarrer la construction dans l'ordre du plan en section 10 — fondations d'abord, mais sans repousser la couche signature ni les fonctionnalités avancées à une phase séparée.
