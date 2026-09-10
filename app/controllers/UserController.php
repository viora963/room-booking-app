<?php

require_once __DIR__ . "/../../config/database.php";

class UserController
{
    public function getAllUsers()
    {
        global $pdo;

        $sql = "SELECT id, nom, email, role FROM users ORDER BY id DESC";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserById($id)
    {
        global $pdo;

        $sql = "SELECT id, nom, email, role FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addUser($nom, $email, $password, $role)
    {
        global $pdo;

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (nom, email, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $nom,
            $email,
            $hashedPassword,
            $role
        ]);
    }

    public function updateUser($id, $nom, $email, $role)
    {
        global $pdo;

        $sql = "UPDATE users
                SET nom = ?, email = ?, role = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $nom,
            $email,
            $role,
            $id
        ]);
    }

    public function updatePassword($id, $password)
    {
        global $pdo;

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $hashedPassword,
            $id
        ]);
    }

    public function deleteUser($id)
    {
        global $pdo;

        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}