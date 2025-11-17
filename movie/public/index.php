<?php
declare(strict_types=1);
session_start(); // EZZEL INDUL A SESSION

clearstatcache();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");


error_reporting(E_ALL);
ini_set('display_errors', '1');

spl_autoload_register(function ($class) {
    $prefixes = [
        'Models\\' => __DIR__ . '/../Models/',
        'Controllers\\' => __DIR__ . '/../Controllers/',
        'Config\\' => __DIR__ . '/../config/',
    ];
    foreach ($prefixes as $prefix => $base_dir) {
        if (strncmp($prefix, $class, strlen($prefix)) === 0) {
            $file = $base_dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (file_exists($file)) {
                require $file;
            }
        }
    }
});

// ROUTING – POST és GET is működik!
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($requestUri, '/');
$segments = explode('/', $path);
$action = $segments[0] ?? 'index';
$id = (int) ($segments[1] ?? 0);

use Controllers\MovieController;
use Controllers\StudioController;
use Controllers\DirectorController;
use Controllers\CategoryController;
use Controllers\ActorController;
use Controllers\RatingController;

$movieCtrl = new MovieController();
$studioCtrl = new StudioController();
$directorCtrl = new DirectorController();
$categoryCtrl = new CategoryController();
$actorCtrl = new ActorController();
$ratingCtrl = new RatingController();

match ($action) {
    '', 'index' => $movieCtrl->index(),
    'show' => $movieCtrl->show($id),
    'rate' => $movieCtrl->rate($id),
    'create' => $movieCtrl->createForm(),
    'store' => $movieCtrl->store(),
    'edit' => $movieCtrl->edit($id),
    'update' => $movieCtrl->update($id),
    'delete' => $movieCtrl->delete($id),

    'studios' => $studioCtrl->index(),
    'studio_create' => $studioCtrl->create(),
    'studio_store' => $studioCtrl->store(),
    'studio_edit' => $studioCtrl->edit($id),
    'studio_update' => $studioCtrl->update($id),
    'studio_delete' => $studioCtrl->delete($id),

    'directors' => $directorCtrl->index(),
    'director_create' => $directorCtrl->create(),
    'director_store' => $directorCtrl->store(),
    'director_edit' => $directorCtrl->edit($id),
    'director_update' => $directorCtrl->update($id),
    'director_delete' => $directorCtrl->delete($id),

    'categories' => $categoryCtrl->index(),
    'category_create' => $categoryCtrl->create(),
    'category_store' => $categoryCtrl->store(),
    'category_edit' => $categoryCtrl->edit($id),
    'category_update' => $categoryCtrl->update($id),
    'category_delete' => $categoryCtrl->delete($id),

    'actors' => $actorCtrl->index(),
    'actor_create' => $actorCtrl->create(),
    'actor_store' => $actorCtrl->store(),
    'actor_edit' => $actorCtrl->edit($id),
    'actor_update' => $actorCtrl->update($id),
    'actor_delete' => $actorCtrl->delete($id),

    'ratings' => $ratingCtrl->index(),
    'rating_delete' => $ratingCtrl->delete($id),

    default => (function () {
            http_response_code(404);
            echo "<h1>404 – Nincs ilyen oldal</h1><p><a href='/'>Főoldal</a></p>";
        })()
};