# Anciennes versions · archives de livraison

Ce dossier garde les archives des états antérieurs du site, pour pouvoir
revenir en arrière sans rejouer un développement. Ce ne sont **pas** des
archives à déployer telles quelles : lire la ligne « Portée » avant d'extraire
quoi que ce soit.

| Archive | Date | Portée | À quoi ça sert |
|---|---|---|---|
| `blog-chatbot-ui.zip` | 2026-08-25 | Module blog + interface du chatbot | État du blog et du webchat avant les passes suivantes. |
| `animations-sauvegarde.zip` | 2026-10-05 | 26 sources + `public/build` | **Restaure la couche décorative animée** retirée à la demande du client : doodles SVG qui se dessinent, ornements nautiques flottants, rose des vents tournante, bandeau typographique défilant, particules dorées, curseur personnalisé, boutons magnétiques, halo qui suit la souris, inclinaison 3D des cartes, ondes au clic. Contient les assets déjà compilés, donc extraction à la racine de `sunset-tour.com/` **sans `npm run build`**. |

## Remettre les animations

1. Extraire `animations-sauvegarde.zip` à la racine de `sunset-tour.com/`
   (il contient `resources/…` et `public/build/…`, qui se replacent seuls).
2. `php artisan view:clear`

Les composants Blade supprimés (`sea-doodle`, `nautical-ornament`,
`compass-rose`, `marquee`, `water-shine`, `current-line`, `custom-cursor`) et
`resources/js/wake-particles.js` sont dans l'archive : sans eux, les vues
restaurées renvoient une erreur de composant introuvable. C'est pour ça que
l'archive doit être extraite en entier, pas fichier par fichier.
