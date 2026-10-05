# Direction "matière" v2 — profondeur, verre, lumière

Document de travail faisant suite au retour : *« l'utilisation du thème est assez monotone et pas pro, on ne sent pas l'effet goutte d'eau ni le glassmorphism, c'est des couleurs unies, fais des dégradés, des box-shadow pour qu'on sente l'effet 3D, et ces genres de SVG trouves-en plusieurs pour sublimer le site »*.

---

## 1. Diagnostic technique

Le problème n'est pas le choix des couleurs — la palette lagune/sunset est bonne. C'est que **la matière n'est jamais simulée**. Trois causes précises, mesurées dans le code :

| Symptôme ressenti | Cause réelle dans le code |
|---|---|
| « ça fait plat, pas 3D » | Les 3 tokens d'ombre sont **mono-couche** (`0 20px 45px -20px rgba(0,0,0,.5)`). Un objet réel projette **plusieurs** ombres : un contact net, une ambiante moyenne, une diffuse large. Une seule ombre floue = un halo, pas du volume. |
| « on ne sent pas le glassmorphism » | Il n'existe **aucun utilitaire verre**. Chaque section bricole `bg-white/5 backdrop-blur-sm`. Il manque les 3 signes qui font lire le verre : la **saturation** de l'arrière-plan, l'**arête supérieure éclairée**, et l'ombre interne basse. |
| « on ne sent pas la goutte d'eau » | `x-water-shine` est un dégradé blanc en `mix-blend-soft-light`. Sur une photo, le soft-light à faible opacité est quasi imperceptible. Il manque la **réfraction** : une vraie goutte déforme et éclaircit ce qu'elle recouvre. |
| Ornements SVG « pas pro » | Traits de **1 px, opacité 0.15, épaisseur uniforme, aucun dégradé**. Un dessin technique lisible a des épaisseurs variées (coque épaisse, gréement fin) et une source de lumière. |

---

## 2. Le brief consolidé

> **Brief.** Sunset Tour doit donner la sensation d'une **matière mouillée sous une lumière de fin de journée**. Rien ne doit être un aplat : chaque surface a une profondeur (dégradé), une épaisseur (ombres multi-couches), et une arête éclairée (highlight interne). Les surfaces flottantes sont du **verre teinté lagune** : elles floutent et **saturent** ce qu'il y a derrière, leur bord supérieur capte la lumière, leur bord inférieur s'assombrit. Les images réagissent au curseur comme une **surface d'eau** : une goutte-lentille qui éclaircit, sature et déforme légèrement la zone survolée, avec un éclat spéculaire en son centre. L'iconographie nautique est **gravée**, pas esquissée : épaisseurs variables, dégradés, halo lumineux. La lumière vient toujours **d'en haut à gauche** — cette cohérence est ce qui fait la différence entre "décoré" et "professionnel".

---

## 3. Le système à mettre en place

### 3.1 Élévation — ombres multi-couches

Quatre niveaux, chacun composé de **3 couches** : contact (net, proche), ambiante (moyenne), diffuse (large), plus un liseré interne clair en haut.

Les ombres sont **teintées navy** (`8,22,32`) et jamais noir pur : sur un fond coloré, une ombre noire paraît sale.

| Token | Usage |
|---|---|
| `elevation-1` | Éléments posés : badges, champs, puces |
| `elevation-2` | Cartes standard |
| `elevation-3` | Cartes vedettes, panneaux flottants |
| `elevation-4` | Éléments détachés : webchat, lightbox, barre de recherche |

### 3.2 Verre — `glass` / `glass-dark`

Les 4 ingrédients obligatoires (le 1 et le 3 sont ceux qu'on oublie) :

1. `backdrop-filter: blur() **saturate(160%)**` — la saturation est ce qui fait lire "verre" plutôt que "calque flou"
2. fond en **dégradé** semi-transparent (plus clair en haut)
3. **arête supérieure éclairée** via `inset 0 1px 0 rgba(255,255,255,.22)`
4. ombre portée teintée + ombre interne basse

### 3.3 Goutte d'eau — lentille réelle

Trois couches superposées qui suivent le curseur :
- **la lentille** : `backdrop-filter: brightness(1.12) saturate(1.35) blur(.4px)` dans un cercle → l'image sous la goutte est réellement modifiée ;
- **l'éclat spéculaire** : petit point blanc décalé en haut à gauche (cohérent avec la source de lumière) ;
- **le ménisque** : anneau clair en bord de goutte.

### 3.4 Fonds — jamais d'aplat

`gradient-lagoon` gagne une **troisième source** : une chaleur ambre très basse en horizon, qui relie les fonds sombres au thème coucher de soleil. Plus une vignette douce pour concentrer le regard.

### 3.5 Iconographie gravée

Chaque ornement est repris avec : dégradé de trait (ambre → transparent), **épaisseurs hiérarchisées** (coque 2.4 / mât 1.6 / gréement 0.7), halo `feGaussianBlur`, et reflet dans l'eau. Nouveaux motifs à ajouter : **phare**, **nœud marin**, **ancre au filin**, **soleil rayonnant**, **barre à roue détaillée**.

---

## 4. Ordre d'exécution

1. Tokens CSS : élévation, verre, vignette, gradient enrichi
2. Refonte `x-water-shine` en goutte-lentille
3. Refonte `x-nautical-ornament` + nouveaux motifs
4. Application : remplacer les `shadow-[...]` et `bg-white/5 backdrop-blur` ad hoc par les tokens

⚠️ **Garde-fous perf** : `backdrop-filter` est coûteux. Il est réservé aux **petites surfaces** (cartes, barres, webchat) et jamais appliqué à une section plein écran ni à un élément qui contient la vidéo du hero.
