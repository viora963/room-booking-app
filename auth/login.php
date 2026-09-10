<?php
/*
    Fichier : auth/login.php
    Rôle    : connexion d'un utilisateur (admin, professeur ou étudiant).
*/

session_start();

// Si déjà connecté → on redirige
if (isset($_SESSION["id"])) {
    header("Location: ../pages/index.php");
    exit;
}

require_once "../config/database.php";

$erreur = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email        = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if ($email === "" || $mot_de_passe === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $sql  = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur["mot_de_passe"])) {

            // Régénérer l'ID de session (sécurité)
            session_regenerate_id(true);

            $_SESSION["id"]          = $utilisateur["id"];
            $_SESSION["nom"]         = $utilisateur["nom"];
            $_SESSION["email"]       = $utilisateur["email"];
            $_SESSION["role"]        = $utilisateur["role"];
            $_SESSION["type_client"] = $utilisateur["type_client"];

            header("Location: ../pages/index.php");
            exit;
        }

        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — RoomBook</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">

    <div class="login-card">

        <h1 class="login-title">🔑 RoomBook</h1>
        <p class="login-subtitle">Connectez-vous à votre espace</p>

        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" class="form">

            <label>Email</label>
            <input type="email" name="email" required autofocus
                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>

            <button type="submit" class="btn-submit">Se connecter</button>

        </form>

        <p class="login-footer">
            Pas encore de compte ?
            <a href="register.php">S'inscrire</a>
        </p>

        <div class="login-demo">
            <strong>Comptes de démonstration :</strong><br>
            👨‍💼 admin@roombook.com<br>
            👨‍🏫 prof@roombook.com<br>
            🎓 etudiant@roombook.com<br>
        </div>

    </div>

</div>

</body>
</html>
