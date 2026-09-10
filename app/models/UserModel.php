<?php
/**
 * UserModel — Accès aux données de la table `users`
 * -------------------------------------------------------------------
 *  Chaque méthode utilise des requêtes préparées (PDO) pour
 *  prévenir les injections SQL. Les méthodes sont statiques pour
 *  rester simples à appeler depuis les contrôleurs.
 */
class UserModel
{
    /** Liste tous les utilisateurs (sans le mot de passe) */
    public static function all(): array
    {
        $stmt = Database::getInstance()->query(
            'SELECT id, nom, email, role, created_at
             FROM users
             ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }

    /** Retourne un utilisateur par son ID */
    public static function find(int $id): ?array
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT id, nom, email, role, created_at FROM users WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Retourne un utilisateur par son email (mot de passe compris) */
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Crée un nouvel utilisateur ; renvoie l'ID inséré ou null en cas d'email déjà utilisé */
    public static function create(string $nom, string $email, string $password, string $role): ?int
    {
        if (self::findByEmail($email)) {
            return null;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $email, $hash, $role]);

        return (int) $pdo->lastInsertId();
    }

    /** Met à jour un utilisateur (avec ou sans nouveau mot de passe) */
    public static function update(int $id, string $nom, string $email, string $role, ?string $password = null): bool
    {
        if ($password !== null && $password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = Database::getInstance()->prepare(
                'UPDATE users SET nom = ?, email = ?, role = ?, password = ? WHERE id = ?'
            );
            return $stmt->execute([$nom, $email, $role, $hash, $id]);
        }

        $stmt = Database::getInstance()->prepare(
            'UPDATE users SET nom = ?, email = ?, role = ? WHERE id = ?'
        );
        return $stmt->execute([$nom, $email, $role, $id]);
    }

    /** Supprime un utilisateur */
    public static function delete(int $id): bool
    {
        $stmt = Database::getInstance()->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /** Vérifie un email + mot de passe ; renvoie la ligne utilisateur ou null */
    public static function attemptLogin(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return null;
    }

    /** Total d'utilisateurs */
    public static function count(): int
    {
        return (int) Database::getInstance()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
