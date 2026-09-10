<?php
/**
 * =====================================================
 *  API : /api/users.php
 * =====================================================
 *  Endpoints utilisés en AJAX par le tableau de bord administrateur :
 *      ?action=list                       (GET)
 *      ?action=show&id=...                (GET)
 *      ?action=create                     (POST)
 *      ?action=update                     (POST)
 *      ?action=delete                     (POST)
 *
 *  Tous les endpoints renvoient du JSON.
 * =====================================================
 */
require_once __DIR__ . '/../app/bootstrap.php';

// Authentification : seuls les admins peuvent gérer les utilisateurs
Auth::requireLogin();
if (!Auth::isAdmin()) {
    Response::error('Accès refusé.', 403);
}

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Pour les actions qui modifient des données : vérifier le CSRF
$writeActions = ['create', 'update', 'delete'];
if (in_array($action, $writeActions, true)) {
    $token = $_POST[CSRF_TOKEN_NAME] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!Csrf::check($token)) {
        Response::error('Jeton CSRF invalide.', 403);
    }
}

switch ($action) {

    case 'list':
        Response::json(['success' => true, 'data' => UserModel::all()]);
        break;

    case 'show':
        $id   = (int) ($_GET['id'] ?? 0);
        $user = UserModel::find($id);
        if (!$user) Response::error('Utilisateur introuvable.', 404);
        Response::json(['success' => true, 'data' => $user]);
        break;

    case 'create':
        $nom      = trim($_POST['nom']      ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';
        $role     = $_POST['role']          ?? '';

        if ($nom === '' || $email === '' || $password === '' || $role === '') {
            Response::error('Veuillez remplir tous les champs.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Response::error("Format d'email invalide.");
        }
        if (!in_array($role, ['admin', 'professeur', 'etudiant'], true)) {
            Response::error('Rôle invalide.');
        }
        if (strlen($password) < 6) {
            Response::error('Le mot de passe doit contenir au moins 6 caractères.');
        }

        $id = UserModel::create($nom, $email, $password, $role);
        if ($id === null) Response::error('Un utilisateur avec cet email existe déjà.');

        Response::success('Utilisateur créé avec succès.', ['id' => $id]);
        break;

    case 'update':
        $id       = (int) ($_POST['id'] ?? 0);
        $nom      = trim($_POST['nom']    ?? '');
        $email    = trim($_POST['email']  ?? '');
        $role     = $_POST['role']        ?? '';
        $password = $_POST['password']    ?? null;

        if ($id <= 0 || $nom === '' || $email === '' || $role === '') {
            Response::error('Veuillez remplir tous les champs.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Response::error("Format d'email invalide.");
        }
        if ($password !== null && $password !== '' && strlen($password) < 6) {
            Response::error('Le mot de passe doit contenir au moins 6 caractères.');
        }

        UserModel::update($id, $nom, $email, $role, $password ?: null);
        Response::success('Utilisateur modifié avec succès.');
        break;

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) Response::error('ID invalide.');

        // Empêcher l'admin de se supprimer lui-même
        if ($id === Auth::id()) {
            Response::error('Vous ne pouvez pas supprimer votre propre compte.');
        }

        UserModel::delete($id);
        Response::success('Utilisateur supprimé.');
        break;

    default:
        Response::error('Action inconnue.', 404);
}
