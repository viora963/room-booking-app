<?php
/**
 * =====================================================
 *  RoomBook — Bootstrap
 * =====================================================
 *  Point d'entrée commun chargé par toutes les pages :
 *  - Charge la configuration
 *  - Définit un autoloader simple pour les classes du dossier app/
 *  - Démarre la session
 * =====================================================
 */

// 1. Configuration globale
require_once __DIR__ . '/../config/config.php';

// 2. Autoloader très simple pour les classes du projet
spl_autoload_register(function ($class) {
    $dirs = [
        __DIR__ . '/Core/',
        __DIR__ . '/Controllers/',
        __DIR__ . '/Models/',
        __DIR__ . '/Helpers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// 3. Helpers globaux (fonctions utilitaires)
require_once __DIR__ . '/Helpers/functions.php';

// 4. Démarre la session
Auth::start();
