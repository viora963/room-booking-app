<?php
/**
 * =====================================================
 *  API : /api/reservations.php
 * =====================================================
 *      ?action=list                          (GET)
 *           - Admin : toutes les réservations
 *           - User  : ses propres réservations
 *      ?action=show&id=...                   (GET)
 *      ?action=create                        (POST) tous
 *      ?action=update                        (POST) admin
 *      ?action=delete                        (POST) admin
 *      ?action=cancel                        (POST) utilisateur
 *      ?action=change_status                 (POST) admin
 * =====================================================
 */
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$action       = $_GET['action'] ?? '';
$writeActions = ['create', 'update', 'delete', 'cancel', 'change_status'];

if (in_array($action, $writeActions, true)) {
    $token = $_POST[CSRF_TOKEN_NAME] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!Csrf::check($token)) {
        Response::error('Jeton CSRF invalide.', 403);
    }
}

switch ($action) {

    // -------- LECTURE --------
    case 'list':
        $data = Auth::isAdmin()
            ? ReservationModel::all()
            : ReservationModel::byUser(Auth::id());
        Response::json(['success' => true, 'data' => $data]);
        break;

    case 'show':
        $id = (int) ($_GET['id'] ?? 0);
        $r  = ReservationModel::find($id);
        if (!$r) Response::error('Réservation introuvable.', 404);

        // Un utilisateur normal ne voit que ses propres réservations
        if (!Auth::isAdmin() && (int) $r['user_id'] !== Auth::id()) {
            Response::error('Accès refusé.', 403);
        }
        Response::json(['success' => true, 'data' => $r]);
        break;

    // -------- CRÉATION --------
    case 'create':
        $roomId      = (int) ($_POST['room_id']          ?? 0);
        $date        = trim($_POST['date_reservation']    ?? '');
        $heureDebut  = trim($_POST['heure_debut']         ?? '');
        $heureFin    = trim($_POST['heure_fin']           ?? '');
        $motif       = trim($_POST['motif']               ?? '');

        // Validation côté serveur
        if ($roomId <= 0 || $date === '' || $heureDebut === '' || $heureFin === '' || $motif === '') {
            Response::error('Veuillez remplir tous les champs.');
        }
        if ($heureDebut >= $heureFin) {
            Response::error("L'heure de fin doit être après l'heure de début.");
        }
        if (strtotime($date) < strtotime(date('Y-m-d'))) {
            Response::error('La date de réservation ne peut pas être dans le passé.');
        }
        if (ReservationModel::hasConflict($roomId, $date, $heureDebut, $heureFin)) {
            Response::error('Cette salle est déjà réservée sur ce créneau.');
        }

        $id = ReservationModel::create(Auth::id(), $roomId, $date, $heureDebut, $heureFin, $motif);
        Response::success('Réservation enregistrée. En attente de validation.', ['id' => $id]);
        break;

    // -------- MODIFICATION (admin uniquement) --------
    case 'update':
        if (!Auth::isAdmin()) Response::error('Accès refusé.', 403);

        $id          = (int) ($_POST['id']        ?? 0);
        $roomId      = (int) ($_POST['room_id']   ?? 0);
        $date        = trim($_POST['date_reservation'] ?? '');
        $heureDebut  = trim($_POST['heure_debut'] ?? '');
        $heureFin    = trim($_POST['heure_fin']   ?? '');
        $motif       = trim($_POST['motif']       ?? '');
        $statut      = $_POST['statut'] ?? 'en_attente';

        if ($id <= 0 || $roomId <= 0 || $date === '' || $heureDebut === '' || $heureFin === '' || $motif === '') {
            Response::error('Veuillez remplir tous les champs.');
        }
        if ($heureDebut >= $heureFin) {
            Response::error("L'heure de fin doit être après l'heure de début.");
        }
        if (!in_array($statut, ['en_attente', 'confirmee', 'annulee'], true)) {
            Response::error('Statut invalide.');
        }
        if (ReservationModel::hasConflict($roomId, $date, $heureDebut, $heureFin, $id)) {
            Response::error('Cette salle est déjà réservée sur ce créneau.');
        }

        ReservationModel::update($id, $roomId, $date, $heureDebut, $heureFin, $motif, $statut);
        Response::success('Réservation modifiée avec succès.');
        break;

    // -------- CHANGEMENT DE STATUT (admin) --------
    case 'change_status':
        if (!Auth::isAdmin()) Response::error('Accès refusé.', 403);

        $id     = (int) ($_POST['id']     ?? 0);
        $statut = $_POST['statut'] ?? '';
        if ($id <= 0 || !in_array($statut, ['en_attente', 'confirmee', 'annulee'], true)) {
            Response::error('Paramètres invalides.');
        }
        ReservationModel::changeStatus($id, $statut);
        Response::success('Statut mis à jour.');
        break;

    // -------- ANNULATION par l'utilisateur --------
    case 'cancel':
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) Response::error('ID invalide.');

        $r = ReservationModel::find($id);
        if (!$r) Response::error('Réservation introuvable.', 404);

        if (!Auth::isAdmin() && (int) $r['user_id'] !== Auth::id()) {
            Response::error('Accès refusé.', 403);
        }
        if ($r['statut'] === 'annulee') {
            Response::error('Cette réservation est déjà annulée.');
        }

        ReservationModel::changeStatus($id, 'annulee');
        Response::success('Réservation annulée.');
        break;

    // -------- SUPPRESSION (admin) --------
    case 'delete':
        if (!Auth::isAdmin()) Response::error('Accès refusé.', 403);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) Response::error('ID invalide.');

        ReservationModel::delete($id);
        Response::success('Réservation supprimée.');
        break;

    default:
        Response::error('Action inconnue.', 404);
}
