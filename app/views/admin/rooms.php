<?php
require_once "../../core/auth.php";
requireAdmin();

require_once "../../controllers/RoomController.php";

$roomController = new RoomController();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];
    $capacite = $_POST["capacite"];
    $type = $_POST["type"];
    $status = $_POST["status"];

    $roomController->addRoom($nom, $capacite, $type, $status);

    header("Location: rooms.php");
    exit;
}

if (isset($_GET["delete"])) {
    $roomController->deleteRoom($_GET["delete"]);
    header("Location: rooms.php");
    exit;
}

$rooms = $roomController->getAllRooms();

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>

<div class="card">
    <h2>Gestion des salles</h2>
</div>

<div class="form-box">
    <h3>Ajouter une salle</h3>

    <form method="POST">
        <label>Nom de la salle</label>
        <input type="text" name="nom" required>

        <label>Capacité</label>
        <input type="number" name="capacite" required>

        <label>Type</label>
        <select name="type" required>
            <option value="cours">Cours</option>
            <option value="tp">TP</option>
            <option value="reunion">Réunion</option>
        </select>

        <label>Statut</label>
        <select name="status" required>
            <option value="disponible">Disponible</option>
            <option value="indisponible">Indisponible</option>
        </select>

        <button type="submit">Ajouter</button>
    </form>
</div>

<br>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Capacité</th>
            <th>Type</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($rooms as $room) : ?>
            <tr>
                <td><?= htmlspecialchars($room["nom"]) ?></td>
                <td><?= htmlspecialchars($room["capacite"]) ?></td>
                <td><?= htmlspecialchars($room["type"]) ?></td>
                <td><?= htmlspecialchars($room["status"]) ?></td>
                <td>
                    <a class="btn btn-delete" href="?delete=<?= $room["id"] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once "../layouts/footer.php"; ?>