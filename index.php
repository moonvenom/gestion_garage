<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CommandeController;
use App\Controllers\GestionController;
use App\Controllers\PageController;

require __DIR__ . '/vendor/autoload.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $segments = explode('\\', substr($class, strlen($prefix)));
    $classFile = array_pop($segments);
    $directory = __DIR__ . '/app';

    foreach ($segments as $segment) {
        $directory .= '/' . strtolower($segment);
    }

    $file = $directory . '/' . $classFile . '.php';

    if (is_file($file)) {
        require $file;
    }
});

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function date_fr(?string $value, bool $withTime = false): string
{
    if ($value === null || $value === '') {
        return '—';
    }

    $timestamp = strtotime($value);

    if ($timestamp === false) {
        return $value;
    }

    return date($withTime ? 'd/m/Y à H:i' : 'd/m/Y', $timestamp);
}

function ariary(float $amount): string
{
    return number_format($amount, 0, ',', ' ') . ' Ar';
}

Flight::set('flight.views.path', __DIR__ . '/app/views');
Flight::set('flight.views.restrict_to_path', true);

Flight::map('notFound', static function (): void {
    Flight::response()->status(404);
    Flight::render('errors/404', [
        'title' => 'Page introuvable - MADA PIECE',
        'bodyClass' => 'page-home',
    ]);
});

Flight::map('error', static function (Throwable $exception): void {
    error_log((string) $exception);

    http_response_code(500);
    Flight::render('errors/500', [
        'title' => 'Erreur - MADA PIECE',
        'bodyClass' => 'page-home',
    ]);
});

$authController = new AuthController();
$pageController = new PageController();
$commandeController = new CommandeController();
$gestionController = new GestionController();
$adminController = new AdminController();

Flight::route('GET /', [$pageController, 'accueil']);
Flight::route('GET /historique', [$commandeController, 'historique']);
Flight::route('GET /historique/commande/@id', [$commandeController, 'detail']);
Flight::route('POST /historique/commande/@id/annuler', [$commandeController, 'cancel']);
Flight::route('GET /commande', [$commandeController, 'showCheckout']);
Flight::route('POST /commande', [$commandeController, 'store']);
Flight::route('GET /panier', [$pageController, 'panier']);
Flight::route('POST /panier/ajouter', [$pageController, 'ajouterAuPanier']);
Flight::route('POST /panier/quantite', [$pageController, 'modifierQuantite']);
Flight::route('POST /panier/supprimer', [$pageController, 'supprimerDuPanier']);
Flight::route('GET /contact', [$pageController, 'contact']);
Flight::route('GET /profil', [$pageController, 'profil']);

Flight::route('GET /gestion', [$gestionController, 'dashboard']);
Flight::route('GET /gestion/commandes', [$gestionController, 'commandes']);
Flight::route('GET /gestion/avancement', [$gestionController, 'avancement']);
Flight::route('GET /gestion/pieces', [$gestionController, 'pieces']);
Flight::route('GET /gestion/categories', [$gestionController, 'categories']);
Flight::route('GET /gestion/vehicules', [$gestionController, 'vehicules']);
Flight::route('GET /gestion/clients', [$gestionController, 'clients']);

Flight::route('GET /admin', [$adminController, 'dashboard']);
Flight::route('GET /admin/utilisateurs', [$adminController, 'utilisateurs']);
Flight::route('GET /admin/roles', [$adminController, 'roles']);
Flight::route('GET /admin/journal', [$adminController, 'journal']);

Flight::route('GET /login', [$authController, 'showLogin']);
Flight::route('POST /login', [$authController, 'login']);
Flight::route('GET /register', [$authController, 'showRegister']);
Flight::route('POST /register', [$authController, 'register']);
Flight::route('POST /logout', [$authController, 'logout']);

Flight::start();
