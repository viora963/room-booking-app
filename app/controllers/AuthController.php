<?php
/**
 * AuthController — Connexion / Déconnexion
 */
class AuthController
{
    /** Traite le formulaire de login. Retourne ['ok' => bool, 'error' => string] */
    public static function login(string $email, string $password): array
    {
        $email    = trim($email);
        $password = trim($password);

        if ($email === '' || $password === '') {
            return ['ok' => false, 'error' => 'Veuillez remplir tous les champs.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => "Format d'email invalide."];
        }

        $user = UserModel::attemptLogin($email, $password);
        if (!$user) {
            return ['ok' => false, 'error' => 'Email ou mot de passe incorrect.'];
        }

        Auth::login($user);
        return ['ok' => true, 'error' => ''];
    }

    public static function logout(): void
    {
        Auth::logout();
    }
}
