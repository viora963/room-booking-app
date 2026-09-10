<?php
/*
    Fichier : includes/header.php
    Rôle    : en-tête commun à toutes les pages connectées.
    Variables attendues :
        $pageTitle    (string)  — titre de l'onglet
        $pageHeading  (string)  — titre affiché dans la bannière (optionnel, défaut: "RoomBook")
        $pageSubtitle (string)  — sous-titre affiché dans la bannière (optionnel)
*/

if (!isset($pageHeading))  $pageHeading  = "RoomBook";
if (!isset($pageSubtitle)) $pageSubtitle = "Gestion des réservations de salles";

// Détecter la page active (pour la classe "active" du menu)
$current = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> — RoomBook</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <header class="header">

        <div class="header-left">
            <div class="logo">📅</div>
            <div class="brand">
                <h1><?= htmlspecialchars($pageHeading) ?></h1>
                <p><?= htmlspecialchars($pageSubtitle) ?></p>
            </div>
        </div>

        <div class="header-right">

            <div class="user-info">
                👤 <?= htmlspecialchars($_SESSION["nom"]) ?>
                <span>
                    (<?= htmlspecialchars(
                        $_SESSION["role"] === "admin"
                            ? "admin"
                            : ($_SESSION["type_client"] === "prof" ? "professeur" : "étudiant")
                    ) ?>)
                </span>
            </div>

            <a href="../auth/logout.php" class="btn btn-danger" onclick="return confirm('Se déconnecter ?')">
                Déconnexion
            </a>

        </div>

    </header>

    <!-- Barre de navigation -->
    <nav class="navbar">

        <a href="index.php"        class="nav-link <?= $current === 'index.php'        ? 'active' : '' ?>">📋 Réservations</a>
        <a href="create.php"       class="nav-link <?= $current === 'create.php'       ? 'active' : '' ?>">➕ Nouvelle</a>
        <a href="salles.php"       class="nav-link <?= $current === 'salles.php'       ? 'active' : '' ?>">🏛️ Salles</a>
        <a href="statistiques.php" class="nav-link <?= $current === 'statistiques.php' ? 'active' : '' ?>">📊 Statistiques</a>

        <?php if ($_SESSION["role"] === "admin"): ?>
            <a href="utilisateurs.php" class="nav-link <?= $current === 'utilisateurs.php' ? 'active' : '' ?>">👥 Utilisateurs</a>
        <?php endif; ?>

        <a href="profile.php"      class="nav-link <?= $current === 'profile.php'      ? 'active' : '' ?>">⚙️ Mon profil</a>

    </nav>
