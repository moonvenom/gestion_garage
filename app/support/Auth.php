<?php

declare(strict_types=1);

namespace App\Support;

use Flight;

/**
 * Gestion de l'authentification et de la session.
 */
final class Auth
{
    private function __construct()
    {
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        $utilisateur = $_SESSION['user'] ?? null;

        return is_array($utilisateur) ? $utilisateur : null;
    }

    public static function isLoggedIn(): bool
    {
        return self::user() !== null;
    }

    public static function roleId(): int
    {
        return (int) (self::user()['role_id'] ?? 0);
    }

    public static function isClient(): bool
    {
        return self::roleId() === 3;
    }

    public static function isStaff(): bool
    {
        return in_array(self::roleId(), [1, 2], true);
    }

    public static function isAdmin(): bool
    {
        return self::roleId() === 1;
    }

    /**
     * @param array<string, mixed> $utilisateur
     */
    public static function login(array $utilisateur): void
    {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $utilisateur['id'],
            'email' => (string) $utilisateur['email'],
            'prenom' => (string) $utilisateur['prenom'],
            'role_id' => (int) $utilisateur['role_id'],
        ];
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        $_SESSION['cart_count'] = (int) ($_SESSION['cart_count'] ?? 0);
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies') !== '0') {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
    }

    public static function csrfToken(): string
    {
        if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf']) || $_SESSION['_csrf'] === '') {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    public static function csrfIsValid(): bool
    {
        $sentToken = Flight::request()->data->_csrf ?? '';
        $sessionToken = $_SESSION['_csrf'] ?? '';

        return is_string($sentToken)
            && is_string($sessionToken)
            && $sessionToken !== ''
            && hash_equals($sessionToken, $sentToken);
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            Flight::redirect('/login');
            exit;
        }
    }

    /**
     * @param array<int, int> $roleIds
     */
    public static function requireRole(array $roleIds): void
    {
        self::requireLogin();

        if (!in_array(self::roleId(), $roleIds, true)) {
            http_response_code(403);
            Flight::render('errors/403', [
                'title' => 'Accès refusé - MADA PIECE',
                'bodyClass' => 'page-home',
            ]);
            exit;
        }
    }

    public static function homeUrl(): string
    {
        return match (self::roleId()) {
            1 => '/admin',
            2 => '/gestion',
            3 => '/',
            default => '/login',
        };
    }

    public static function cartCount(): int
    {
        return max(0, (int) ($_SESSION['cart_count'] ?? 0));
    }

    public static function setCartCount(int $count): void
    {
        $_SESSION['cart_count'] = max(0, $count);
    }
}
