<?php

function redirect($path) {
    header("Location: $path");
    exit;
}

function cleanInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function isPostRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function isGetRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

function showStatusBadge($status) {
    switch ($status) {
        case 'confirmee':
            return '<span class="status status-confirmed">Confirmée</span>';

        case 'annulee':
            return '<span class="status status-cancelled">Annulée</span>';

        default:
            return '<span class="status status-pending">En attente</span>';
    }
}

function formatDateFr($date) {
    return date("d/m/Y", strtotime($date));
}

function formatTime($time) {
    return date("H:i", strtotime($time));
}