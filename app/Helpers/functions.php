<?php
/**
 * Fonctions utilitaires globales
 * -------------------------------------------------------------------
 *  Petites fonctions pratiques utilisées dans les vues et contrôleurs.
 */

/** Échappement HTML pour éviter le XSS dans les vues */
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirige vers une URL */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/** Retourne l'URL absolue d'un chemin du dossier public */
function asset(string $path): string {
    return APP_URL . '/' . ltrim($path, '/');
}

/** Date au format français */
function formatDateFr(?string $date): string {
    if (!$date) return '';
    return date('d/m/Y', strtotime($date));
}

/** Heure au format HH:MM */
function formatTime(?string $time): string {
    if (!$time) return '';
    return date('H:i', strtotime($time));
}

/** Badge HTML coloré pour le statut d'une réservation */
function statusBadge(string $statut): string {
    return match ($statut) {
        'confirmee'  => '<span class="badge bg-success">Confirmée</span>',
        'annulee'    => '<span class="badge bg-danger">Annulée</span>',
        default      => '<span class="badge bg-warning text-dark">En attente</span>',
    };
}

/** Badge HTML pour le statut d'une salle */
function roomStatusBadge(string $status): string {
    return $status === 'disponible'
        ? '<span class="badge bg-success">Disponible</span>'
        : '<span class="badge bg-secondary">Indisponible</span>';
}

/** Badge pour le rôle d'un utilisateur */
function roleBadge(string $role): string {
    return match ($role) {
        'admin'      => '<span class="badge bg-primary">Administrateur</span>',
        'professeur' => '<span class="badge bg-info text-dark">Professeur</span>',
        default      => '<span class="badge bg-secondary">Étudiant</span>',
    };
}

/** Libellé pour le type d'une salle */
function roomTypeLabel(string $type): string {
    return match ($type) {
        'cours'   => 'Cours',
        'tp'      => 'TP',
        'reunion' => 'Réunion',
        default   => ucfirst($type),
    };
}
