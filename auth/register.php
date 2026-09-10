<?php
/*
    Fichier : auth/register.php
    Rôle    : inscription d'un nouvel utilisateur (professeur ou étudiant).
*/

session_start();

if (isset($_SESSION["id"])) {
    header("Location: ../pages/index.php");
    exit;
}

require_once "../config/database.php";

$erreur = null;
$succes = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom          = trim($_POST["nom"] ?? "");
    $email        = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";
    $type_client  = $_POST["type_client"] ?? "etudiant";

    // Validation
    if ($nom === "" || $email === "" || $mot_de_passe === "") {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Email invalide.";
    } elseif (strlen($mot_de_passe) < 4) {
        $erreur = "Le mot de passe doit contenir au moins 4 caractères.";
    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (!in_array($type_client, ["prof", "etudiant"])) {
        $erreur = "Type de compte invalide.";
    } else {
        // Vérifier que l'email n'existe pas déjà
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            // Création du compte
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role, type_client)
                    VALUES (?, ?, ?, 'client', ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $email, $hash, $type_client]);

            $succes = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription — RoomBook</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">

    <div class="login-card">

        <h1 class="login-title">📝 Inscription</h1>
        <p class="login-subtitle">Créer un compte RoomBook</p>

        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alert alert-success">
                ✅ Compte créé avec succès !
                <a href="login.php">Cliquez ici pour vous connecter</a>.
            </div>
        <?php else: ?>

        <form method="POST" class="form">

            <label>Nom complet</label>
            <input type="text" name="nom" required
                   value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">

            <label>Email</label>
            <input type="email" name="email" required
                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

            <label>Type de compte</label>
            <select name="type_client" required>
                <option value="etudiant" <?= (($_POST['type_client'] ?? '') === 'etudiant') ? 'selected' : '' ?>>🎓 Étudiant</option>
                <option value="prof"     <?= (($_POST['type_client'] ?? '') === 'prof')     ? 'selected' : '' ?>>👨‍🏫 Professeur</option>
            </select>

            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>

            <label>Confirmer le mot de passe</label>
            <input type="password" name="confirmation" required>

            <button type="submit" class="btn-submit">Créer mon compte</button>

        </form>

        <?php endif; ?>

        <p class="login-footer">
            Déjà inscrit ?
            <a href="login.php">Se connecter</a>
        </p>

    </div>

</div>

</body>
</html>
