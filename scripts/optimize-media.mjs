import sharp from "sharp";
import { readdir, mkdir, stat } from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";

const root = path.dirname(fileURLToPath(import.meta.url));
const projectRoot = path.resolve(root, "..");

const categories = ["flotte", "croisieres", "nourriture", "privatisation"];

const FULL_MAX_EDGE = 2400;
const FULL_QUALITY = 80;
const THUMB_MAX_EDGE = 640;
const THUMB_QUALITY = 72;

async function ensureDir(dir) {
    await mkdir(dir, { recursive: true });
}

async function processCategory(category) {
    const srcDir = path.join(projectRoot, "media-source", "images", category);
    const outDir = path.join(projectRoot, "public", "media", "images", category);
    await ensureDir(outDir);

    let entries;
    try {
        entries = await readdir(srcDir);
    } catch {
        return { category, count: 0, before: 0, after: 0 };
    }

    const images = entries.filter((f) => /\.(jpe?g|png)$/i.test(f));

    let before = 0;
    let after = 0;
    const failed = [];

    for (const file of images) {
        const srcPath = path.join(srcDir, file);
        const base = file.replace(/\.(jpe?g|png)$/i, "");
        const fullOut = path.join(outDir, `${base}.webp`);
        const thumbOut = path.join(outDir, `${base}-thumb.webp`);

        const srcStat = await stat(srcPath);

        try {
            const image = sharp(srcPath, { limitInputPixels: false }).rotate();

            await image
                .clone()
                .resize({
                    width: FULL_MAX_EDGE,
                    height: FULL_MAX_EDGE,
                    fit: "inside",
                    withoutEnlargement: true,
                })
                .webp({ quality: FULL_QUALITY, effort: 3 })
                .toFile(fullOut);

            await image
                .clone()
                .resize({
                    width: THUMB_MAX_EDGE,
                    height: THUMB_MAX_EDGE,
                    fit: "inside",
                    withoutEnlargement: true,
                })
                .webp({ quality: THUMB_QUALITY, effort: 3 })
                .toFile(thumbOut);

            const fullStat = await stat(fullOut);
            const thumbStat = await stat(thumbOut);
            before += srcStat.size;
            after += fullStat.size + thumbStat.size;
        } catch (err) {
            failed.push({ file, message: err.message });
            console.error(`  ECHEC sur "${file}": ${err.message}`);
        }
    }

    return { category, count: images.length - failed.length, before, after, failed };
}

function mb(bytes) {
    return (bytes / 1024 / 1024).toFixed(1);
}

const requested = process.argv.slice(2);
const targets = requested.length > 0 ? requested : categories;

const results = [];
for (const category of targets) {
    console.log(`Traitement de "${category}"...`);
    const result = await processCategory(category);
    results.push(result);
    console.log(
        `  ${result.count} images -> ${mb(result.before)} Mo -> ${mb(result.after)} Mo (full+thumb)`
    );
}

const totalBefore = results.reduce((s, r) => s + r.before, 0);
const totalAfter = results.reduce((s, r) => s + r.after, 0);
const totalCount = results.reduce((s, r) => s + r.count, 0);
const allFailed = results.flatMap((r) => r.failed.map((f) => `${r.category}/${f.file}`));

console.log("\n--- Résumé ---");
console.log(`${totalCount} images traitées`);
console.log(`${mb(totalBefore)} Mo (sources) -> ${mb(totalAfter)} Mo (full + thumb WebP)`);
console.log(`Réduction : ${(100 - (totalAfter / totalBefore) * 100).toFixed(0)}%`);
if (allFailed.length > 0) {
    console.log(`\n${allFailed.length} fichier(s) en échec : ${allFailed.join(", ")}`);
}
