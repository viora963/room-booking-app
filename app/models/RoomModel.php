<?php
/**
 * RoomModel — Accès aux données de la table `rooms`
 */
class RoomModel
{
    public static function all(): array
    {
        return Database::getInstance()
            ->query('SELECT * FROM rooms ORDER BY id DESC')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getInstance()->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function available(): array
    {
        return Database::getInstance()
            ->query("SELECT * FROM rooms WHERE status = 'disponible' ORDER BY nom ASC")
            ->fetchAll();
    }

    public static function create(string $nom, int $capacite, string $type, string $status): int
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO rooms (nom, capacite, type, status) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $capacite, $type, $status]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, string $nom, int $capacite, string $type, string $status): bool
    {
        $stmt = Database::getInstance()->prepare(
            'UPDATE rooms SET nom = ?, capacite = ?, type = ?, status = ? WHERE id = ?'
        );
        return $stmt->execute([$nom, $capacite, $type, $status, $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::getInstance()->prepare('DELETE FROM rooms WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) Database::getInstance()->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    }
}
