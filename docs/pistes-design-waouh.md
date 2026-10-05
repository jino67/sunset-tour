# Pistes design "waouh" — audit et références

Document de travail rédigé après le retour : *« le design du site n'a pas encore ce côté waouh que je recherche, les formes sont assez trop simples et standard »*.

Objectif : identifier **pourquoi** le site donne cette impression, puis proposer des pistes concrètes, chiffrées en effort, applicables au socle existant (Laravel + Tailwind v4 + GSAP/ScrollTrigger + Barba, déjà en place).

---

## 1. Diagnostic — d'où vient l'impression "standard"

Ce ne sont pas les couleurs ni les animations qui posent problème (la palette lagune/sunset et la couche motion sont déjà solides). Le problème est un **vocabulaire de formes trop pauvre**. Inventaire réel du code :

| Constat | Mesure | Conséquence |
|---|---|---|
| Toutes les formes sont des rectangles arrondis | **88 occurrences** de `rounded-*`, réparties sur 9 rayons différents | L'œil ne perçoit qu'une seule idée de forme, déclinée en variantes de rayon |
| Aucune forme non rectangulaire | **0** `clip-path` / `mask-image` dans les vues | Rien ne "découpe" jamais la page ; pas de silhouette mémorable |
| Structure de page uniforme | Chaque page = empilement de bandes pleine largeur (2 à 6 sections) | Toutes les pages ont le même squelette : bandeau sombre + bande claire |
| Rythme de lecture uniforme | Contenu toujours centré dans `max-w-7xl` | Aucune tension gauche/droite, aucun débordement |

Autrement dit : le site est **propre et cohérent, mais prévisible**. Chaque section annonce la suivante. Un site "waouh" casse cette prévisibilité à 2 ou 3 endroits choisis — pas partout, sinon ça devient du bruit.

---

## 2. Références étudiées

| Site | Ce qui est réutilisable ici |
|---|---|
| [OMAYA Yachts](https://www.awwwards.com/sites/omaya-yachts) | La page entière fonctionne comme un **walkthrough scrollé** : on ne "lit" pas des sections, on traverse un récit. Palette crème/charbon très resserrée. Sections plein écran. |
| [Blue More Yachting](https://www.awwwards.com/sites/blue-more-yachting) | **UI sombre immersive** + carte d'itinéraire interactive + filtrage de flotte. Confirme nos choix (carte des zones, recherche de croisières) — on est sur la bonne voie, il manque l'audace formelle. |
| [Yachteo](https://www.awwwards.com/sites/yachteotm) / [Helm](https://www.awwwards.com/sites/helm-modern-web-app) | Le tunnel de réservation traité comme produit, pas comme formulaire. |
| [Silver Star Yachting](https://www.awwwards.com/sites/silver-star-yachting), [AB Yachts](https://www.awwwards.com/sites/ab-yachts) | Photo/vidéo cinématique plein cadre, typographie discrète par-dessus. |
| Tendances 2026 ([Elementor](https://elementor.com/blog/web-design-trends-2026/), [Envato](https://elements.envato.com/learn/web-design-trends), [TopCSS Gallery](https://www.topcssgallery.com/blog/web-design-trends-dominating-award-galleries/)) | **Masques SVG et formes organiques**, **grilles brisées / asymétriques**, **typographie cinétique**, **sections pinnées avec récit au scroll**, bento asymétrique. |

⚠️ Note : ces pages Awwwards décrivent les sites, elles ne permettent pas d'en voir le rendu animé. Les descriptions ci-dessus viennent des fiches, pas d'une inspection visuelle.

---

## 3. Pistes classées par rapport impact / effort

### 🥇 Priorité 1 — fort impact, effort raisonnable

#### A. Sortir du rectangle : l'arche et le masque vague
Le geste le plus rentable. Introduire **deux formes signature** en plus du rectangle arrondi :

- **L'arche** (plein cintre en haut) pour les portraits — évoque la voile, le hublot, l'entrée d'un lieu. Parfait pour les photos portrait de Nos Croisières et Vie à bord.
- **Le masque vague** en bas d'image, réutilisant le path SVG déjà présent dans `x-wave-divider` / `x-page-transition` — cohérence immédiate avec l'identité.

```css
/* Arche : à ajouter dans app.css */
.shape-arch { border-radius: 50% 50% 0 0 / 28% 28% 0 0; }

/* Masque vague sur une image, via mask-image SVG inline */
.shape-wave-bottom {
  -webkit-mask-image: url("data:image/svg+xml,…path de x-wave-divider…");
  mask-size: 100% 100%;
}
```

**Où** : cartes portrait de Nos Croisières, moodboard Vie à bord, image de Présentation.
**Coût** : faible (CSS pur). **Risque** : aucun, dégrade proprement.

#### B. Grille brisée : faire déborder le contenu
Aujourd'hui tout est sagement dans `max-w-7xl`. Casser ce cadre à 2–3 endroits :

- une image qui **déborde jusqu'au bord de l'écran** (`w-screen` + marge négative) pendant que le texte reste dans la grille ;
- un titre de section qui **chevauche** l'image qui le suit (marge négative + `z-20`) ;
- un label vertical (`writing-mode: vertical-rl`) le long d'une section — vu dans `inspi/welcome.blade - Copie.php`.

**Où** : Présentation (récit), Privatisation, Flotte.
**Coût** : faible à moyen (attention au `overflow-x` mobile). **Risque** : faible.

#### C. Typographie cinétique — bandeau défilant
Un bandeau de mots de marque qui défile lentement en filigrane ("SUNSET TOUR · LAGUNE ÉBRIÉ · ABIDJAN · ASSINIE · JACQUEVILLE"), légèrement incliné, en très gros et très transparent. Technique déjà présente dans `inspi/welcome.blade.php` (`.marquee-track`), à re-styler dans notre palette.

**Où** : entre deux sections de l'accueil, ou en clôture de Présentation.
**Coût** : faible (CSS keyframes). **Risque** : aucun.

---

### 🥈 Priorité 2 — très fort impact, effort réel

#### D. Galerie horizontale pinnée (Flotte ou Vie à bord)
Le geste "waouh" classique : la section se **fige**, et le scroll vertical fait défiler la flotte **horizontalement**. C'est exactement le `containerAnimation` de ScrollTrigger — déjà disponible, aucune dépendance à ajouter.

Points de vigilance (documentés dans la skill `gsap-scrolltrigger`) :
- le tween horizontal **doit** utiliser `ease: "none"`, sinon scroll et position se désynchronisent ;
- pinning + `containerAnimation` ne se combinent pas sur le même trigger ;
- prévoir un repli vertical classique sous `lg:` et sous `prefers-reduced-motion`.

**Coût** : moyen. **Risque** : moyen (le pinning demande des réglages fins, et un test mobile sérieux).

#### E. Cartes empilées (Nos Offres)
Chaque offre se pin et vient **se poser sur la précédente** en scrollant, avec un léger décalage et une réduction d'échelle. Transforme une grille de 3 cartes en séquence narrative.

**Coût** : moyen. **Risque** : faible (dégrade en grille normale si désactivé).

#### F. Walkthrough d'une embarcation (façon OMAYA)
Une image de bateau qui reste fixe pendant que des **légendes apparaissent successivement** (pont supérieur → salon couvert → capacité). C'est le pattern qui fait le succès d'OMAYA, et il colle parfaitement à la page Flotte.

⚠️ Dépend de la disponibilité de photos exploitables pour pointer des zones précises — à vérifier dans `media-source/images/flotte/` avant de s'engager.

**Coût** : moyen à élevé. **Risque** : dépend des médias.

---

### 🥉 Priorité 3 — finitions qui font le niveau "award"

| Piste | Description | Coût |
|---|---|---|
| **Curseur contextuel** | Le curseur personnalisé affiche un mot selon le contexte ("Voir", "Glisser", "Lire"). Le composant `x-custom-cursor` existe déjà, il suffit d'ajouter le libellé. | Faible |
| **Compteur de chargement** | Le preloader affiche une progression (0→100) plutôt qu'un simple délai. Rend l'attente légitime. | Faible |
| **Transition d'image partagée** | Au clic sur une croisière, l'image "voyage" vers la page suivante (GSAP Flip). Nécessiterait des pages de détail par croisière, qui n'existent pas encore. | Élevé |
| **Révélation ligne par ligne** | Les titres se révèlent mot à mot plutôt que d'un bloc (SplitText, plugin GSAP payant — ou découpage maison). | Moyen |

---

## 4. Ce que je déconseille

- **Multiplier les effets partout.** L'impression "waouh" vient du contraste : si chaque section a son effet spectaculaire, plus rien ne ressort et le site devient fatigant. Viser **2 ou 3 moments forts** (idéalement : l'accueil, la Flotte, et une page de contenu).
- **Remplacer la vidéo réelle du client par de la 3D générique.** Déjà argumenté : les médias authentiques du client valent plus que n'importe quelle scène low-poly, et Three.js en hero coûterait 500 Ko sur le premier écran.
- **Réintroduire la distorsion liquide sur les images** — testée, jugée vilaine, retirée.

---

## 5. Ordre d'attaque recommandé

1. **A + B + C** (formes signature, grille brisée, bandeau cinétique) — c'est ce qui change le plus l'impression générale pour le moins d'effort et de risque. À faire d'abord.
2. **D ou E** (une seule des deux, sur la page la plus stratégique) — le "moment fort" du site.
3. **Priorité 3** en finition, une fois le reste validé.

**Prochaine décision attendue** : sur quelle page placer le moment fort (D ou E) — Flotte est la candidate naturelle (galerie horizontale), Nos Offres la plus utile commercialement (cartes empilées).
