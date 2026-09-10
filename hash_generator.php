<?php
$hash = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($password)) {
        $error = 'Le mot de passe est requis.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $message = 'Hash généré avec succès.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hash Generator — RoomBook</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 3rem 1rem; }
        .card { background: white; border-radius: 10px; padding: 2rem; width: 100%; max-width: 600px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { font-size: 1.3rem; margin-bottom: 1.5rem; color: #1a1a2e; }
        label { display: block; font-size: 0.85rem; color: #555; margin-bottom: 4px; margin-top: 1rem; }
        input[type=text], input[type=password] { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; }
        button { margin-top: 1.2rem; width: 100%; padding: 11px; background: #3b5bdb; color: white; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #2f4ac2; }
        .result-box { margin-top: 1.5rem; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 6px; padding: 1rem; }
        .result-box p { font-size: 0.8rem; color: #888; margin-bottom: 6px; }
        .result-box code { font-size: 0.82rem; word-break: break-all; display: block; color: #222; line-height: 1.6; }
        .sql-box { margin-top: 1rem; background: #eef2ff; border: 1px solid #c5cff7; border-radius: 6px; padding: 1rem; }
        .sql-box p { font-size: 0.8rem; color: #3b5bdb; margin-bottom: 6px; }
        .sql-box code { font-size: 0.82rem; word-break: break-all; display: block; color: #1a1a2e; line-height: 1.6; }
        .copy-btn { margin-top: 0.6rem; width: auto; padding: 6px 14px; font-size: 0.82rem; background: #3b5bdb; border-radius: 5px; }
        .msg-ok { margin-top: 1rem; color: #2e7d32; font-size: 0.88rem; }
        .msg-err { margin-top: 1rem; color: #c62828; font-size: 0.88rem; }
        .warn { margin-top: 1.5rem; padding: 10px 14px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; font-size: 0.82rem; color: #856404; }
        .toggle { float: right; font-size: 0.8rem; color: #3b5bdb; cursor: pointer; margin-top: -1.5rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>🔐 Hash Generator — RoomBook</h1>

    <form method="POST">
        <label for="password">Mot de passe à hasher</label>
        <input type="password" id="password" name="password" placeholder="ex: monMotDePasse123" required>
        <span class="toggle" onclick="togglePwd()">Afficher</span>

        <label for="email">Email cible (pour la requête SQL)</label>
        <input type="text" id="email" name="email" placeholder="ex: admin@roombook.com" value="<?= htmlspecialchars($_POST['email'] ?? 'admin@roombook.com') ?>">

        <button type="submit">Générer le hash</button>
    </form>

    <?php if ($error): ?>
        <p class="msg-err">⚠ <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($hash): ?>
        <p class="msg-ok">✓ <?= $message ?></p>

        <div class="result-box">
            <p>Hash bcrypt (PHP password_hash)</p>
            <code id="hash-value"><?= htmlspecialchars($hash) ?></code>
        </div>

        <?php
        $email_val = htmlspecialchars($_POST['email'] ?? '');
        $sql = "UPDATE utilisateurs SET mot_de_passe = '" . htmlspecialchars($hash) . "' WHERE email = '" . $email_val . "';";
        ?>
        <div class="sql-box">
            <p>Requête SQL — coller dans phpMyAdmin</p>
            <code id="sql-value"><?= $sql ?></code>
            <button class="copy-btn" onclick="copySql()">Copier la requête</button>
        </div>
    <?php endif; ?>

    <div class="warn">
        ⚠ Fichier à usage interne uniquement. Supprime <code>hash_generator.php</code> avant de mettre en production.
    </div>
</div>

<script>
function togglePwd() {
    const inp = document.getElementById('password');
    const btn = event.target;
    if (inp.type === 'password') { inp.type = 'text'; btn.textContent = 'Masquer'; }
    else { inp.type = 'password'; btn.textContent = 'Afficher'; }
}
function copySql() {
    const text = document.getElementById('sql-value').textContent;
    navigator.clipboard.writeText(text).then(() => {
        event.target.textContent = 'Copié ✓';
        setTimeout(() => event.target.textContent = 'Copier la requête', 2000);
    });
}
</script>
</body>
</html>