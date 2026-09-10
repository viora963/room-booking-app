<?php
/**
 * =====================================================
 *  RoomBook — Configuration globale
 * =====================================================
 *  Modifiez ce fichier pour adapter le projet à votre environnement
 *  (host MySQL, port, identifiants, URL de base, etc.).
 * =====================================================
 */

// ---- Base de données -------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_PORT', '3307');          // Mettez 3307 si vous utilisez XAMPP/MAMP avec port alternatif
define('DB_NAME', 'roombook');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- Application -----------------------------------------------------------
define('APP_NAME', 'RoomBook');
define('BASE_URL', 'http://localhost/roomBook');           // URL racine du projet (sans slash final)
define('APP_URL',  BASE_URL . '/public');                  // URL publique (pages utilisateur)
define('API_URL',  BASE_URL . '/api');                     // URL des endpoints API JSON

// ---- Sécurité --------------------------------------------------------------
define('CSRF_TOKEN_NAME', '_csrf');
define('SESSION_LIFETIME', 60 * 60 * 2);   // 2 heures

// ---- Affichage des erreurs (mettre à false en production) -----------------
define('APP_DEBUG', true);

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
