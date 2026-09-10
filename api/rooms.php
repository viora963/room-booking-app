<?php
/**
 * =====================================================
 *  API : /api/rooms.php
 * =====================================================
 *      ?action=list           (GET)  liste de toutes les salles
 *      ?action=available      (GET)  salles disponibles uniquement
 *      ?action=show&id=...    (GET)
 *      ?action=create         (POST) admin
 *      ?action=update         (POST) admin
 *      ?action=delete         (POST) admin
 * =====================================================
 */
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$action       = $_GET['action'] ?? '';
$writeActions = ['create', 'update', 'delete'];

// Actions en écriture : seuls les admins + CSRF requis
if (in_array($action, $writeActions, true)) {
    if (!Auth::isAdmin()) {
        Response::error('Accès refusé.', 403);
    }
    $token = $_POST[CSRF_TOKEN_NAME] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!Csrf::check($token)) {
        Response::error('Jeton CSRF invalide.', 403);
    }
}

switch ($action) {

    case 'list':
        Response::json(['success' => true, 'data' => RoomModel::all()]);
        break;

    case 'available':
        Response::json(['success' => true, 'data' => RoomModel::available()]);
        break;

    case 'show':
        $room = RoomModel::find((int) ($_GET['id'] ?? 0));
        if (!$room) Response::error('Salle introuvable.', 404);
        Response::json(['success' => true, 'data' => $room]);
        break;

    case 'create':
        $nom      = trim($_POST['nom'] ?? '');
        $capacite = (int) ($_POST['capacite'] ?? 0);
        $type     = $_POST['type']   ?? '';
        $status   = $_POST['status'] ?? 'disponible';

        if ($nom === '' || $capacite <= 0 || $type === '') {
            Response::error('Veuillez remplir tous les champs correctement.');
        }
        if (!in_array($type, ['cours', 'tp', 'reunion'], true)) {
            Response::error('Type invalide.');
        }
        if (!in_array($status, ['disponible', 'indisponible'], true)) {
            Response::error('Statut invalide.');
        }

        $id = RoomModel::create($nom, $capacite, $type, $status);
        Response::success('Salle ajoutée avec succès.', ['id' => $id]);
        break;

    case 'update':
        $id       = (int) ($_POST['id'] ?? 0);
        $nom      = trim($_POST['nom'] ?? '');
        $capacite = (int) ($_POST['capacite'] ?? 0);
        $type     = $_POST['type']   ?? '';
        $status   = $_POST['status'] ?? 'disponible';

        if ($id <= 0 || $nom === '' || $capacite <= 0 || $type === '') {
            Response::error('Veuillez remplir tous les champs correctement.');
        }
        RoomModel::update($id, $nom, $capacite, $type, $status);
        Response::success('Salle modifiée avec succès.');
        break;

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) Response::error('ID invalide.');
        RoomModel::delete($id);
        Response::success('Salle supprimée.');
        break;

    default:
        Response::error('Action inconnue.', 404);
}
