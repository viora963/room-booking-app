<?php
require_once "../../core/auth.php";
requireAdmin();

require_once "../../controllers/UserController.php";

$userController = new UserController();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $userController->addUser($nom, $email, $password, $role);

    header("Location: users.php");
    exit;
}

if (isset($_GET["delete"])) {
    $userController->deleteUser($_GET["delete"]);
    header("Location: users.php");
    exit;
}

$users = $userController->getAllUsers();

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>

<div class="card">
    <h2>Gestion des utilisateurs</h2>
</div>

<div class="form-box">
    <h3>Ajouter un utilisateur</h3>

    <form method="POST">
        <label>Nom</label>
        <input type="text" name="nom" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required>

        <label>Rôle</label>
        <select name="role" required>
            <option value="admin">Administrateur</option>
            <option value="professeur">Professeur</option>
            <option value="etudiant">Étudiant</option>
        </select>

        <button type="submit">Ajouter</button>
    </form>
</div>

<br>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($users as $user) : ?>
            <tr>
                <td><?= htmlspecialchars($user["nom"]) ?></td>
                <td><?= htmlspecialchars($user["email"]) ?></td>
                <td><?= htmlspecialchars($user["role"]) ?></td>
                <td>
                    <a class="btn btn-delete" href="?delete=<?= $user["id"] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once "../layouts/footer.php"; ?>