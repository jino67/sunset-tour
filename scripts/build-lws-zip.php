<?php

/*
 * Fabrique les archives de mise en ligne chez LWS (mutualisé LiteSpeed).
 *
 *     php scripts/build-lws-zip.php [lot ...]
 *
 * Sans argument, construit tous les lots. Les archives sortent à la racine du
 * dépôt, prêtes à être déposées dans le gestionnaire de fichiers de LWS.
 *
 * ── Pourquoi ce script plutôt qu'un zip fait à la main ───────────────────────
 *
 * Les archives produites sous Windows (Compress-Archive, System.IO.Compression,
 * clic droit « Envoyer vers ») écrivent deux choses que l'extracteur de LWS
 * interprète mal :
 *
 *   1. des antislashs comme séparateurs dans les noms d'entrée ;
 *   2. un indicateur « système d'origine » MS-DOS/FAT.
 *
 * Résultat observé en production : au lieu de recréer l'arborescence, LWS pose
 * à plat des fichiers nommés « resources\views\pages\accueil.blade.php », qui
 * doublonnent avec les vrais et ne servent à rien.
 *
 * ZipArchive, lui, permet d'écrire des noms en barres obliques ET de marquer
 * chaque entrée comme venant d'un système Unix, avec ses permissions. C'est la
 * combinaison qui rend l'extraction fidèle. Même approche que le script de
 * déploiement du projet Kouma.
 *
 * ── Vérification ─────────────────────────────────────────────────────────────
 *
 * Après écriture, l'archive est relue : aucun antislash dans les noms, aucun
 * fichier interdit (sources non compilées, .env, bases locales), et tous les
 * fichiers attendus présents. Une archive incomplète est supprimée plutôt que
 * livrée.
 */

$racine = str_replace('\\', '/', dirname(__DIR__));

/*
 * Un lot = une archive. `base` est le dossier du serveur où elle doit être
 * extraite ; les chemins listés sont relatifs à la racine du dépôt et gardent
 * la même place dans l'archive, sauf si `prefixe_retire` les en débarrasse.
 */
$lots = [

    // Code applicatif : s'extrait dans sunset-tour.com/sunset-tour/
    'projet' => [
        'archive' => 'maj-projet.zip',
        'base' => 'sunset-tour.com/sunset-tour/',
        'chemins' => [
            'app',
            'routes/web.php',
            // Planification des tâches (sauvegarde quotidienne, rattrapage
            // des paiements) : sans lui, `schedule:run` ne lance rien.
            'routes/console.php',
            // Le dossier de configuration est du CODE applicatif, pas de
            // l'environnement : les secrets vivent dans le `.env` du serveur,
            // ces fichiers ne font que les lire. Il manquait a cette liste, et
            // une modification de `config/services.php` n'a donc jamais atteint
            // la production : le bloc des reseaux Mobile Money restait
            // introuvable, et aucun `config:clear` ne pouvait y changer quoi
            // que ce soit puisque le fichier lui-meme etait l'ancien.
            'config',
            // Meme famille : les middlewares, les exemptions CSRF et les
            // redirections d'authentification vivent ici.
            'bootstrap/app.php',
            'database/migrations',
            'resources/views',
            'resources/css/app.css',
            'resources/js/app.js',
            'docs/guide-utilisation.pdf',
            'docs/guide-utilisation.docx',
            'composer.json',
            'composer.lock',
            // Générateur de QR code : les deux paquets, plus les deux fichiers
            // de l'autoloader où leurs namespaces sont déclarés.
            //
            // `installed.json` et `installed.php` ne sont volontairement PAS du
            // voyage : Laravel s'en sert pour découvrir les fournisseurs de
            // services, et les écraser ferait apparaître sur le serveur des
            // paquets de développement qui n'y sont peut-être pas. Ces deux
            // paquets n'exposent aucun fournisseur, l'autoloader suffit.
            'vendor/bacon',
            'vendor/dasprid',
            'vendor/composer/autoload_psr4.php',
            'vendor/composer/autoload_static.php',
        ],
        'attendus' => [
            'app/Services/QrCodeService.php',
            'app/Support/PdfTableau.php',
            // Verifies a chaque fabrication : une archive a laquelle il
            // manquerait la configuration est supprimee plutot que livree.
            'config/services.php',
            'bootstrap/app.php',
            'vendor/bacon/bacon-qr-code/src/Encoder/Encoder.php',
            'resources/views/pages/billet.blade.php',
            'routes/console.php',
            'app/Console/Commands/SauvegarderDonnees.php',
            'resources/views/layouts/espace.blade.php',
            'app/Services/RelaisHumain.php',
            'database/migrations/2026_12_29_100000_add_relais_humain_to_conversations_table.php',
        ],
    ],

    // Correctif du 2026-12-29 : modèle WhatsApp du code de paiement simplifié
    // après deux refus de Meta. Trois fichiers seulement, à extraire dans
    // sunset-tour.com/sunset-tour/ par-dessus la mise à jour de décembre.
    'correctif' => [
        'archive' => 'maj-correctif.zip',
        'base' => 'sunset-tour.com/sunset-tour/',
        // Lot de depannage, reecrit a chaque correctif isole. Actuel
        // (2026-12-29) : entrees du menu du back-office ecrasees quand la
        // liste depasse la hauteur de l'ecran, et guide d'utilisation corrige.
        'chemins' => [
            'resources/views/layouts/admin.blade.php',
            'docs/guide-utilisation.pdf',
            'docs/guide-utilisation.docx',
        ],
        'attendus' => [
            'resources/views/layouts/admin.blade.php',
            'docs/guide-utilisation.pdf',
            'docs/guide-utilisation.docx',
        ],
    ],

    // Règles de la racine du domaine (redirection https, accès interdit au
    // dossier du code). Lot à part : on ne le renvoie que s'il a changé, et
    // un .htaccess défectueux rend tout le site indisponible, donc il doit
    // pouvoir être remis en arrière seul.
    'racine' => [
        'archive' => 'maj-racine.zip',
        'base' => 'sunset-tour.com/',
        'chemins' => ['deploiement/lws-racine/.htaccess'],
        'prefixe_retire' => 'deploiement/lws-racine/',
        'attendus' => ['.htaccess'],
    ],

    // Nouvelles photos : s'extraient à la racine du domaine, comme le reste
    // de public/. Les médias déjà en ligne ne sont pas renvoyés.
    'medias' => [
        'archive' => 'maj-medias.zip',
        'base' => 'sunset-tour.com/',
        'chemins' => ['public/media/images/zones'],
        'prefixe_retire' => 'public/',
        'attendus' => ['media/images/zones/abidjan.webp'],
    ],

    // Assets compilés : s'extraient à la racine du domaine, pas dans sunset-tour/
    'build' => [
        'archive' => 'maj-build.zip',
        'base' => 'sunset-tour.com/',
        'chemins' => ['public/build'],
        'prefixe_retire' => 'public/',
        'attendus' => ['build/manifest.json'],
    ],
];

/* ══════════════════════════════════════════════════════════════════════════ */

const EXCLUS_NOMS = ['.DS_Store', 'Thumbs.db', '.gitkeep'];
const EXCLUS_EXTENSIONS = ['sqlite', 'sqlite-journal', 'log'];

/** Fichiers qui ne doivent JAMAIS partir : secrets, sources locales, cache. */
const INTERDITS = ['.env', '.env.example', 'database.sqlite'];

function echec(string $message): never
{
    fwrite(STDERR, "\nECHEC : {$message}\n");
    exit(1);
}

/**
 * Liste les fichiers d'un chemin (fichier seul ou dossier parcouru).
 *
 * @return list<array{0: string, 1: string}> paires [chemin absolu, nom dans l'archive]
 */
function lister(string $racine, string $chemin, ?string $prefixeRetire): array
{
    $absolu = $racine.'/'.$chemin;

    if (! file_exists($absolu)) {
        echec("chemin introuvable : {$chemin}");
    }

    $nommer = function (string $relatif) use ($prefixeRetire): string {
        $relatif = str_replace('\\', '/', $relatif);

        if ($prefixeRetire && str_starts_with($relatif, $prefixeRetire)) {
            $relatif = substr($relatif, strlen($prefixeRetire));
        }

        return $relatif;
    };

    if (is_file($absolu)) {
        return [[$absolu, $nommer($chemin)]];
    }

    $fichiers = [];
    $iterateur = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($absolu, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST,
    );

    foreach ($iterateur as $element) {
        if (! $element->isFile()) {
            continue;
        }

        $nom = $element->getFilename();

        if (in_array($nom, EXCLUS_NOMS, true)) {
            continue;
        }

        if (in_array(strtolower($element->getExtension()), EXCLUS_EXTENSIONS, true)) {
            continue;
        }

        $relatif = $chemin.'/'.str_replace('\\', '/', substr($element->getPathname(), strlen($absolu) + 1));
        $fichiers[] = [$element->getPathname(), $nommer($relatif)];
    }

    sort($fichiers);

    return $fichiers;
}

function construire(string $racine, string $nomLot, array $lot): void
{
    $destination = $racine.'/'.$lot['archive'];
    $prefixeRetire = $lot['prefixe_retire'] ?? null;

    $fichiers = [];
    foreach ($lot['chemins'] as $chemin) {
        foreach (lister($racine, $chemin, $prefixeRetire) as $entree) {
            $fichiers[$entree[1]] = $entree[0];
        }
    }

    if ($fichiers === []) {
        echec("lot « {$nomLot} » vide");
    }

    ksort($fichiers);

    if (file_exists($destination)) {
        unlink($destination);
    }

    $archive = new ZipArchive;
    if ($archive->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        echec("impossible de créer {$lot['archive']}");
    }

    // Les dossiers sont déclarés explicitement : certains extracteurs refusent
    // de créer l'arborescence implicite d'un fichier profond.
    $dossiers = [];
    foreach (array_keys($fichiers) as $nom) {
        $morceaux = explode('/', $nom);
        array_pop($morceaux);
        $cumul = '';
        foreach ($morceaux as $morceau) {
            $cumul .= $morceau.'/';
            $dossiers[$cumul] = true;
        }
    }

    foreach (array_keys($dossiers) as $dossier) {
        $archive->addEmptyDir(rtrim($dossier, '/'));
        // 0755, marqué comme venant d'un système Unix : c'est ce drapeau qui
        // fait lire les barres obliques comme des séparateurs côté LWS.
        $archive->setExternalAttributesName($dossier, ZipArchive::OPSYS_UNIX, 040755 << 16);
    }

    foreach ($fichiers as $nom => $source) {
        $archive->addFile($source, $nom);
        $archive->setExternalAttributesName($nom, ZipArchive::OPSYS_UNIX, 0100644 << 16);
    }

    $archive->close();

    verifier($destination, $nomLot, $lot, array_keys($fichiers));

    printf(
        "%-10s %-18s %5d fichiers  %7.1f Ko   -> %s\n",
        $nomLot,
        $lot['archive'],
        count($fichiers),
        filesize($destination) / 1024,
        $lot['base'],
    );
}

/** @param list<string> $attendusEcrits */
function verifier(string $destination, string $nomLot, array $lot, array $attendusEcrits): void
{
    $archive = new ZipArchive;
    if ($archive->open($destination) !== true) {
        echec("archive illisible : {$lot['archive']}");
    }

    $noms = [];
    for ($i = 0; $i < $archive->numFiles; $i++) {
        $noms[] = $archive->getNameIndex($i);
    }
    $archive->close();

    $antislashs = array_values(array_filter($noms, fn (string $n) => str_contains($n, '\\')));
    if ($antislashs !== []) {
        unlink($destination);
        echec("{$nomLot} : ".count($antislashs).' entrée(s) avec antislash, ex. '.$antislashs[0]);
    }

    $interdits = array_values(array_filter(
        $noms,
        fn (string $n) => in_array(basename($n), INTERDITS, true) || str_contains($n, '/node_modules/'),
    ));
    if ($interdits !== []) {
        unlink($destination);
        echec("{$nomLot} : fichier(s) interdit(s), ex. ".$interdits[0]);
    }

    $manquants = array_values(array_diff($lot['attendus'] ?? [], $attendusEcrits));
    if ($manquants !== []) {
        unlink($destination);
        echec("{$nomLot} : fichier(s) attendu(s) absent(s) : ".implode(', ', $manquants));
    }
}

/* ══════════════════════════════════════════════════════════════════════════ */

$demandes = array_slice($argv, 1);
$aConstruire = $demandes === [] ? array_keys($lots) : $demandes;

foreach ($aConstruire as $nomLot) {
    if (! isset($lots[$nomLot])) {
        echec("lot inconnu : {$nomLot} (disponibles : ".implode(', ', array_keys($lots)).')');
    }
}

echo "\nArchives de mise en ligne LWS\n".str_repeat('=', 72)."\n";

foreach ($aConstruire as $nomLot) {
    construire($racine, $nomLot, $lots[$nomLot]);
}

echo str_repeat('=', 72)."\n";
echo "Chaque archive s'extrait dans le dossier indiqué à droite.\n\n";
