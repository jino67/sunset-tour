<?php

/*
|--------------------------------------------------------------------------
| Point d'entrée du site chez LWS (hébergement mutualisé)
|--------------------------------------------------------------------------
|
| Le dossier du domaine sert de dossier public, et tout Laravel vit dans le
| sous-dossier sunset-tour/, que le .htaccess voisin interdit au web :
|
|   htdocs/sunset-tour.com/
|     .htaccess  index.php  build/  media/  vendor/trix/  favicon.ico   (servi)
|     sunset-tour/     app, config, vendor, storage, .env : jamais servi
|
| Ce fichier remplace public/index.php du dépôt, qui ne part pas en ligne. La
| seule différence tient à l'appel usePublicPath() en bas, sans lequel Laravel
| chercherait le manifeste de Vite dans sunset-tour/public/.
|
| ⚠️ Jusqu'au transfert du domaine (octobre 2026), ce fichier n'existait QUE sur
| le serveur : une réinstallation obligeait à le réécrire de mémoire. Il vit
| désormais dans le dépôt et part dans l'archive d'installation.
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/sunset-tour/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/sunset-tour/vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/sunset-tour/bootstrap/app.php';

// La racine du domaine EST le dossier public : build/, media/, favicon, trix.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
