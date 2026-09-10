<?php
/**
 * Page de connexion (login).
 */
require_once __DIR__ . '/../app/bootstrap.php';

// Déjà connecté ? on redirige
if (Auth::check()) {
    redirect(APP_URL . '/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';

    $result = AuthController::login($email, $password);
    if ($result['ok']) {
        redirect(APP_URL . '/index.php');
    }
    $error = $result['error'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — <?= e(APP_NAME) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 + Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="login-page">

<div class="login-wrapper">
    <div class="login-card shadow-lg">
        <div class="login-brand">
            <i class="bi bi-building-fill-check"></i>
            <h1><?= e(APP_NAME) ?></h1>
            <p class="text-muted">Système de réservation de salles</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?= e($error) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="exemple@roombook.com" required autofocus
                           value="<?= e($_POST['email'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="••••••••" required minlength="6">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>
        </form>

        <div class="login-hint mt-4">
            <p class="small text-muted mb-1"><strong>Comptes de démonstration :</strong></p>
            <ul class="small text-muted mb-0">
                <li>admin@roombook.com / password</li>
                <li>prof@roombook.com / password</li>
                <li>etudiant@roombook.com / password</li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>
