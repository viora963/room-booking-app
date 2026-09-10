<?php
/**
 * En-tête commun à toutes les pages de l'espace authentifié.
 * Variable optionnelle attendue : $pageTitle
 */
Auth::requireLogin();

// Le contrôleur de la vue passe ces variables :
$pageTitle = $pageTitle ?? APP_NAME;
$role      = Auth::role();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>

    <!-- Jeton CSRF accessible en JS -->
    <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <meta name="api-url"    content="<?= e(API_URL) ?>">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Style personnalisé -->
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>

<div class="app-layout">
