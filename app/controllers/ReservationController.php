<?php

require_once __DIR__ . "/../../config/database.php";

class ReservationController
{
    public function getAllReservations()
    {
        global $pdo;

        $sql = "SELECT 
                    reservations.*,
                    users.nom AS user_name,
                    rooms.nom AS room_name
                FROM reservations
                JOIN users ON reservations.user_id = users.id
                JOIN rooms ON reservations.room_id = rooms.id
                ORDER BY reservations.date_reservation DESC";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReservationById($id)
    {
        global $pdo;

        $sql = "SELECT * FROM reservations WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getReservationsByUser($user_id)
    {
        global $pdo;

        $sql = "SELECT 
                    reservations.*,
                    rooms.nom AS room_name
                FROM reservations
                JOIN rooms ON reservations.room_id = rooms.id
                WHERE reservations.user_id = ?
                ORDER BY reservations.date_reservation DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hasConflict($room_id, $date, $heure_debut, $heure_fin, $reservation_id = null)
    {
        global $pdo;

        $sql = "SELECT COUNT(*) 
                FROM reservations
                WHERE room_id = ?
                AND date_reservation = ?
                AND statut != 'annulee'
                AND (
                    heure_debut < ?
                    AND heure_fin > ?
                )";

        $params = [$room_id, $date, $heure_fin, $heure_debut];

        if ($reservation_id !== null) {
            $sql .= " AND id != ?";
            $params[] = $reservation_id;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    public function addReservation($user_id, $room_id, $date, $heure_debut, $heure_fin, $motif)
    {
        global $pdo;

        if ($this->hasConflict($room_id, $date, $heure_debut, $heure_fin)) {
            return "conflict";
        }

        $sql = "INSERT INTO reservations 
                (user_id, room_id, date_reservation, heure_debut, heure_fin, motif, statut)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $user_id,
            $room_id,
            $date,
            $heure_debut,
            $heure_fin,
            $motif,
            "en_attente"
        ]);
    }

    public function updateReservation($id, $room_id, $date, $heure_debut, $heure_fin, $motif, $statut)
    {
        global $pdo;

        if ($this->hasConflict($room_id, $date, $heure_debut, $heure_fin, $id)) {
            return "conflict";
        }

        $sql = "UPDATE reservations 
                SET room_id = ?, date_reservation = ?, heure_debut = ?, heure_fin = ?, motif = ?, statut = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $room_id,
            $date,
            $heure_debut,
            $heure_fin,
            $motif,
            $statut,
            $id
        ]);
    }

    public function deleteReservation($id)
    {
        global $pdo;

        $sql = "DELETE FROM reservations WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$id]);
    }

    public function changeStatus($id, $statut)
    {
        global $pdo;

        $sql = "UPDATE reservations SET statut = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$statut, $id]);
    }

    public function cancelReservation($id, $user_id)
    {
        global $pdo;

        $sql = "UPDATE reservations 
                SET statut = 'annulee'
                WHERE id = ? AND user_id = ? AND statut = 'en_attente'";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$id, $user_id]);
    }
}