<?php

require_once __DIR__ . "/../../config/database.php";

class RoomController
{
    public function getAllRooms()
    {
        global $pdo;

        $sql = "SELECT * FROM rooms ORDER BY id DESC";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoomById($id)
    {
        global $pdo;

        $sql = "SELECT * FROM rooms WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addRoom($nom, $capacite, $type, $status)
    {
        global $pdo;

        $sql = "INSERT INTO rooms (nom, capacite, type, status)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $nom,
            $capacite,
            $type,
            $status
        ]);
    }

    public function updateRoom($id, $nom, $capacite, $type, $status)
    {
        global $pdo;

        $sql = "UPDATE rooms 
                SET nom = ?, capacite = ?, type = ?, status = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $nom,
            $capacite,
            $type,
            $status,
            $id
        ]);
    }

    public function deleteRoom($id)
    {
        global $pdo;

        $sql = "DELETE FROM rooms WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$id]);
    }

    public function getAvailableRooms()
    {
        global $pdo;

        $sql = "SELECT * FROM rooms WHERE status = 'disponible'";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}