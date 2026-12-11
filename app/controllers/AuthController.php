<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Utilisateur;
use App\Support\Auth;
use Flight;
use PDOException;

/**
 * Connexion, inscription et deconnexion.
 */
final class AuthController
{
    private const PASSWORD_MIN_LENGTH = 8;

    public function showLogin(): void
    {
        if (Auth::isLoggedIn()) {
            Flight::redirect(Auth::homeUrl());
            return;
        }

        $this->renderLogin();
    }

    public function login(): void
    {
        $email = self::normalizeEmail((string) (Flight::request()->data->email ?? ''));
        $password = (string) (Flight::request()->data->password ?? '');
        $errors = [];

        if (!Auth::csrfIsValid()) {
            $errors['global'] = 'Votre session a expiré. Merci de réessayer.';
        } elseif ($email === '' || $password === '') {
            $errors['global'] = 'Veuillez renseigner votre email et votre mot de passe.';
        } else {
            $utilisateur = Utilisateur::findByEmail($email);

            if ($utilisateur === null || !Utilisateur::verifyPassword($password, (string) $utilisateur['password'])) {
                $errors['global'] = 'Email ou mot de passe incorrect.';
            }
        }

        if ($errors !== []) {
            $this->renderLogin($errors, ['email' => $email]);
            return;
        }

        Auth::login($utilisateur);
        Auth::flash('success', 'Bienvenue ' . $utilisateur['prenom'] . ' !');
        Flight::redirect(Auth::homeUrl());
    }

    public function showRegister(): void
    {
        if (Auth::isLoggedIn()) {
            Flight::redirect(Auth::homeUrl());
            return;
        }

        $this->renderRegister();
    }

    public function register(): void
    {
        $email = self::normalizeEmail((string) (Flight::request()->data->email ?? ''));
        $prenom = trim((string) (Flight::request()->data->prenom ?? ''));
        $password = (string) (Flight::request()->data->password ?? '');
        $passwordConfirmation = (string) (Flight::request()->data->password_confirm ?? '');
        $errors = [];

        if (!Auth::csrfIsValid()) {
            $errors['global'] = 'Votre session a expiré. Merci de réessayer.';
        }

        if ($email === '') {
            $errors['email'] = 'L\'email est obligatoire.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Le format de l\'email est invalide.';
        } elseif (Utilisateur::emailExists($email)) {
            $errors['email'] = 'Cette adresse email est déjà utilisée.';
        }

        if ($prenom === '') {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        } elseif (self::length($prenom) < 2) {
            $errors['prenom'] = 'Le prénom doit contenir au moins 2 caractères.';
        } elseif (self::length($prenom) > 80) {
            $errors['prenom'] = 'Le prénom ne doit pas dépasser 80 caractères.';
        }

        if (self::length($password) < self::PASSWORD_MIN_LENGTH) {
            $errors['password'] = 'Le mot de passe doit contenir au moins ' . self::PASSWORD_MIN_LENGTH . ' caractères.';
        }

        if ($passwordConfirmation === '') {
            $errors['password_confirm'] = 'Veuillez confirmer le mot de passe.';
        } elseif ($password !== $passwordConfirmation) {
            $errors['password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
        }

        $old = [
            'email' => $email,
            'prenom' => $prenom,
        ];

        if ($errors !== []) {
            $this->renderRegister($errors, $old);
            return;
        }

        try {
            Utilisateur::create($email, $prenom, password_hash($password, PASSWORD_DEFAULT));
        } catch (PDOException $exception) {
            if (str_contains($exception->getMessage(), 'UNIQUE')) {
                $this->renderRegister(
                    ['email' => 'Cette adresse email est déjà utilisée.'],
                    $old
                );
                return;
            }

            throw $exception;
        }

        Auth::flash('success', 'Votre compte a bien été créé. Vous pouvez maintenant vous connecter.');
        Flight::redirect('/login');
    }

    public function logout(): void
    {
        if (!Auth::csrfIsValid()) {
            Flight::redirect('/');
            return;
        }

        Auth::logout();

        Flight::redirect('/login');
    }

    /**
     * @param array<string, string> $errors
     * @param array<string, string> $old
     */
    private function renderLogin(array $errors = [], array $old = []): void
    {
        Flight::render('auth/login', [
            'title' => 'Connexion - MADA PIECE',
            'csrf' => Auth::csrfToken(),
            'errors' => $errors,
            'old' => [
                'email' => (string) ($old['email'] ?? ''),
            ],
        ]);
    }

    /**
     * @param array<string, string> $errors
     * @param array<string, string> $old
     */
    private function renderRegister(array $errors = [], array $old = []): void
    {
        Flight::render('auth/register', [
            'title' => 'Inscription - MADA PIECE',
            'csrf' => Auth::csrfToken(),
            'errors' => $errors,
            'old' => [
                'email' => (string) ($old['email'] ?? ''),
                'prenom' => (string) ($old['prenom'] ?? ''),
            ],
        ]);
    }

    private static function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email), 'UTF-8');
    }

    private static function length(string $value): int
    {
        return mb_strlen($value, 'UTF-8');
    }
}
