<?php
/**
 * Csrf — Protection contre les attaques CSRF
 * -------------------------------------------------------------------
 *  Génère et vérifie un jeton anti-CSRF stocké en session, à inclure
 *  dans tous les formulaires et requêtes AJAX qui modifient des données.
 */
class Csrf
{
    /** Retourne le jeton courant (en le créant si nécessaire) */
    public static function token(): string
    {
        Auth::start();
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /** Vérifie un jeton reçu (POST, header...) */
    public static function check(?string $token): bool
    {
        Auth::start();
        return is_string($token)
            && !empty($_SESSION[CSRF_TOKEN_NAME])
            && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    /** Champ HTML caché à insérer dans les formulaires */
    public static function field(): string
    {
        $token = self::token();
        $name  = CSRF_TOKEN_NAME;
        return "<input type=\"hidden\" name=\"{$name}\" value=\"{$token}\">";
    }
}
