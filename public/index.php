<?php
/**
 * Point d'entrée — redirige vers le bon dashboard selon le rôle.
 */
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

if (Auth::isAdmin()) {
    redirect(APP_URL . '/admin/dashboard.php');
} else {
    redirect(APP_URL . '/user/dashboard.php');
}
