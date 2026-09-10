<?php
/**
 * Database — Connexion PDO en singleton
 * -------------------------------------------------------------------
 *  Permet de garantir une seule connexion PDO partagée dans toute
 *  l'application, avec gestion des erreurs en exceptions.
 */
class Database
{
    private static ?PDO $instance = null;

    /** Empêche l'instanciation directe */
    private function __construct() {}

    /**
     * Retourne l'instance PDO partagée.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // En production on n'expose jamais le message brut
                http_response_code(500);
                die(APP_DEBUG
                    ? 'Erreur de connexion : ' . $e->getMessage()
                    : 'Erreur interne du serveur.');
            }
        }

        return self::$instance;
    }
}
