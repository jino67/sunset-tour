/*
 * Prepare les trois photos des zones de croisiere.
 *
 * Les originaux portent, en bas, un filigrane « Sunset Tour » avec les numeros
 * de telephone et le credit du photographe. On ne garde donc que la bande
 * superieure, recadree en 3:2 pour les cartes.
 */
import sharp from 'sharp';
import { mkdir } from 'node:fs/promises';

const BASE = 'public/media/images/';
const CIBLE = 'public/media/images/zones/';

// Part haute de l'image gardee : en dessous commence le filigrane. C'est une
// fraction, pas un nombre de pixels : les originaux n'ont pas tous la meme taille.
const PART_UTILE = 0.74;
const RATIO = 2;

const photos = [
    // Abidjan reprend le plan du hero : deja debarrasse du filigrane, le skyline
    // y est lisible et aucun visage n'est identifiable.
    { source: 'heros/hero-bateau-principal.webp', nom: 'abidjan.webp', decalage: 0.5, dejaPropre: true },
    // Rivage vert et cocotiers, bateau a distance : l'ouest de la lagune.
    { source: 'flotte/983A2381.webp', nom: 'jacqueville.webp', decalage: 0.45 },
    { source: 'flotte/983A2394.webp', nom: 'assinie.webp', decalage: 0.58 },
];

await mkdir(CIBLE, { recursive: true });

for (const photo of photos) {
    const chemin = BASE + photo.source;
    const meta = await sharp(chemin).metadata();

    const hauteur = Math.round(meta.height * (photo.dejaPropre ? 1 : PART_UTILE));
    const largeur = Math.min(meta.width, Math.round(hauteur * RATIO));
    const gauche = Math.max(0, Math.min(
        meta.width - largeur,
        Math.round((meta.width - largeur) * photo.decalage),
    ));

    const sortie = CIBLE + photo.nom;

    await sharp(chemin)
        .extract({ left: gauche, top: 0, width: largeur, height: hauteur })
        .resize({ width: 1200 })
        .webp({ quality: 80 })
        .toFile(sortie);

    const finale = await sharp(sortie).metadata();
    console.log(
        `${photo.nom.padEnd(18)} ${meta.width}x${meta.height} -> ${finale.width}x${finale.height}`
        + ` (ratio ${(finale.width / finale.height).toFixed(2)})`,
    );
}
