<?php
/**
 * ReservationModel — Accès aux données de la table `reservations`
 * -------------------------------------------------------------------
 *  Inclut la détection de conflits horaires : impossible de réserver
 *  une salle déjà occupée sur un créneau qui se chevauche.
 */
class ReservationModel
{
    /** Liste complète (jointures user + room) — pour l'admin */
    public static function all(): array
    {
        $sql = "
            SELECT
                r.*,
                u.nom  AS user_name,
                u.email AS user_email,
                ro.nom AS room_name
            FROM reservations r
            JOIN users u ON r.user_id = u.id
            JOIN rooms ro ON r.room_id = ro.id
            ORDER BY r.date_reservation DESC, r.heure_debut DESC
        ";
        return Database::getInstance()->query($sql)->fetchAll();
    }

    /** Liste pour un utilisateur donné */
    public static function byUser(int $userId): array
    {
        $sql = "
            SELECT
                r.*,
                ro.nom AS room_name
            FROM reservations r
            JOIN rooms ro ON r.room_id = ro.id
            WHERE r.user_id = ?
            ORDER BY r.date_reservation DESC, r.heure_debut DESC
        ";
        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getInstance()->prepare('SELECT * FROM reservations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Détecte si une réservation existante chevauche le créneau demandé.
     * Le paramètre $excludeId permet d'ignorer la réservation en cours
     * lors d'une modification.
     */
    public static function hasConflict(
        int $roomId, string $date, string $heureDebut, string $heureFin, ?int $excludeId = null
    ): bool {
        $sql = "
            SELECT COUNT(*) FROM reservations
            WHERE room_id = ?
              AND date_reservation = ?
              AND statut != 'annulee'
              AND heure_debut < ?
              AND heure_fin   > ?
        ";
        $params = [$roomId, $date, $heureFin, $heureDebut];

        if ($excludeId !== null) {
            $sql      .= ' AND id != ?';
            $params[]  = $excludeId;
        }

        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute($params);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    public static function create(
        int $userId, int $roomId, string $date, string $heureDebut, string $heureFin, string $motif
    ): int {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO reservations
                (user_id, room_id, date_reservation, heure_debut, heure_fin, motif, statut)
            VALUES (?, ?, ?, ?, ?, ?, 'en_attente')
        ");
        $stmt->execute([$userId, $roomId, $date, $heureDebut, $heureFin, $motif]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(
        int $id, int $roomId, string $date, string $heureDebut, string $heureFin, string $motif, string $statut
    ): bool {
        $stmt = Database::getInstance()->prepare("
            UPDATE reservations
            SET room_id = ?, date_reservation = ?, heure_debut = ?, heure_fin = ?, motif = ?, statut = ?
            WHERE id = ?
        ");
        return $stmt->execute([$roomId, $date, $heureDebut, $heureFin, $motif, $statut, $id]);
    }

    public static function changeStatus(int $id, string $statut): bool
    {
        $stmt = Database::getInstance()->prepare(
            'UPDATE reservations SET statut = ? WHERE id = ?'
        );
        return $stmt->execute([$statut, $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::getInstance()->prepare('DELETE FROM reservations WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) Database::getInstance()->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
    }

    public static function countPending(): int
    {
        return (int) Database::getInstance()
            ->query("SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente'")
            ->fetchColumn();
    }
}
