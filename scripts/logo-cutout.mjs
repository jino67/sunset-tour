import sharp from 'sharp';
import path from 'node:path';

const src = path.resolve('public/media/images/logo.jpeg');
const out = path.resolve('public/media/images/logo.png');

const WHITE_FLOOR = 232;
const WHITE_CEIL = 250;

const image = sharp(src).resize({ width: 900, withoutEnlargement: true }).ensureAlpha();
const { data, info } = await image.raw().toBuffer({ resolveWithObject: true });

for (let i = 0; i < data.length; i += info.channels) {
    const r = data[i];
    const g = data[i + 1];
    const b = data[i + 2];
    const minChannel = Math.min(r, g, b);

    if (minChannel >= WHITE_FLOOR) {
        const t = Math.min(1, Math.max(0, (minChannel - WHITE_FLOOR) / (WHITE_CEIL - WHITE_FLOOR)));
        data[i + 3] = Math.round(255 * (1 - t));
    }
}

await sharp(data, { raw: info }).png({ compressionLevel: 9 }).toFile(out);

console.log('Logo détouré ->', out);
