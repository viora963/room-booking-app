<?php
require_once __DIR__ . '/../app/bootstrap.php';
AuthController::logout();
redirect(APP_URL . '/login.php');
