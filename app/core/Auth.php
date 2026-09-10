<?php
/**
 * Auth — Gestion des sessions et autorisations
 * -------------------------------------------------------------------
 *  - Démarre la session de manière sécurisée
 *  - Fournit des helpers pour vérifier l'utilisateur courant et son rôle
 */
class Auth
{
    /** Démarre la session une seule fois */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function login(array $user): void
    {
        self::start();
        session_regenerate_id(true);   // évite la fixation de session
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['nom']     = $user['nom'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool       { self::start(); return isset($_SESSION['user_id']); }
    public static function id(): ?int          { self::start(); return $_SESSION['user_id'] ?? null; }
    public static function name(): string      { self::start(); return $_SESSION['nom']     ?? ''; }
    public static function role(): string      { self::start(); return $_SESSION['role']    ?? ''; }
    public static function isAdmin(): bool     { return self::role() === 'admin'; }
    public static function isUser(): bool      { return in_array(self::role(), ['professeur', 'etudiant'], true); }

    /** Redirige vers la page de login si l'utilisateur n'est pas connecté */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . APP_URL . '/login.php');
            exit;
        }
    }

    /** Redirige les non-admin */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }
    }

    /** Redirige les non-utilisateurs (professeur / étudiant) */
    public static function requireUser(): void
    {
        self::requireLogin();
        if (!self::isUser()) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }
    }
}
