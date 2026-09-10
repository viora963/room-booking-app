<?php
/*
    Fichier : index.php (racine)
    Rôle    : point d'entrée du projet — redirige vers la page de connexion
              ou vers la liste des réservations si déjà connecté.
*/

session_start();

if (isset($_SESSION["id"])) {
    header("Location: pages/index.php");
} else {
    header("Location: auth/login.php");
}
exit;
