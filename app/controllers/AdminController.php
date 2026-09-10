<?php

require_once __DIR__ . "/../../config/database.php";

class AdminController
{
    public function countUsers()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
        return $stmt->fetchColumn();
    }

    public function countRooms()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM rooms");
        return $stmt->fetchColumn();
    }

    public function countReservations()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM reservations");
        return $stmt->fetchColumn();
    }

    public function countPendingReservations()
    {
        global $pdo;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE statut = ?");
        $stmt->execute(["en_attente"]);

        return $stmt->fetchColumn();
    }
}