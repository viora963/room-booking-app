<?php
/**
 * =====================================================
 *  RoomBook — Setup & Reset Script
 *  URL : http://localhost/roomBook/setup.php
 * =====================================================
 *  Ce fichier est PERMANENT. Exécutez-le à chaque fois
 *  que vous voulez réinitialiser les mots de passe ou
 *  recréer la base de données.
 * =====================================================
 */

require_once __DIR__ . '/config/config.php';

// ---- Connexion PDO ---------------------------------------------------------
function getDB(): PDO {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=' . DB_CHARSET;
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("<div class='alert error'>❌ Connexion impossible : " . $e->getMessage() . "</div>");
    }
}

$action  = $_POST['action'] ?? '';
$message = '';
$type    = '';

// ---- Actions ---------------------------------------------------------------
if ($action === 'reset_passwords') {
    $pwd    = $_POST['password'] ?? 'password';
    $hash   = password_hash($pwd, PASSWORD_BCRYPT);
    $pdo    = getDB();
    $pdo->exec("USE " . DB_NAME);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $emails = ['admin@roombook.com', 'prof@roombook.com', 'etudiant@roombook.com'];
    $count = 0;
    foreach ($emails as $email) {
        $stmt->execute([$hash, $email]);
        $count += $stmt->rowCount();
    }
    $message = "✅ $count mot(s) de passe mis à jour avec le hash BCrypt.<br><br>
                <strong>Hash généré :</strong><br><code>$hash</code>";
    $type = 'success';
}

if ($action === 'reset_db') {
    $sql = file_get_contents(__DIR__ . '/database/roombook.sql');
    // Remplacer le hash par un hash généré dynamiquement
    $newHash = password_hash('password', PASSWORD_BCRYPT);
    $sql = preg_replace(
        '/\$2y\$10\$[A-Za-z0-9\.\/]{53}/',
        addslashes($newHash),
        $sql
    );
    $pdo = getDB();
    // Exécuter chaque statement séparément
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    $count = 0;
    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            try { $pdo->exec($stmt); $count++; } catch (PDOException $e) { /* skip */ }
        }
    }
    $message = "✅ Base de données réinitialisée ($count requêtes). Mot de passe = <strong>password</strong>";
    $type = 'success';
}

if ($action === 'check_users') {
    try {
        $pdo = getDB();
        $pdo->exec("USE " . DB_NAME);
        $users = $pdo->query("SELECT id, nom, email, role, created_at FROM users")->fetchAll(PDO::FETCH_ASSOC);
        ob_start();
        echo "<table><tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Créé le</th></tr>";
        foreach ($users as $u) {
            echo "<tr><td>{$u['id']}</td><td>{$u['nom']}</td><td>{$u['email']}</td>
                  <td><span class='badge {$u['role']}'>{$u['role']}</span></td>
                  <td>{$u['created_at']}</td></tr>";
        }
        echo "</table>";
        $message = ob_get_clean();
        $type = 'table';
    } catch (PDOException $e) {
        $message = "❌ Erreur : " . $e->getMessage();
        $type = 'error';
    }
}

if ($action === 'generate_hash') {
    $pwd     = $_POST['custom_password'] ?? 'password';
    $hash    = password_hash($pwd, PASSWORD_BCRYPT);
    $message = "Mot de passe : <strong>" . htmlspecialchars($pwd) . "</strong><br><br>
                Hash BCrypt :<br><code id='hashval'>$hash</code><br><br>
                SQL :<br><pre>UPDATE users SET password = '$hash' WHERE email = 'admin@roombook.com';</pre>";
    $type = 'success';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RoomBook — Setup</title>
<style>
  :root {
    --bg:      #0f0e17;
    --card:    #1a1a2e;
    --border:  #2d2b55;
    --purple:  #7c3aed;
    --purple2: #a78bfa;
    --green:   #10b981;
    --red:     #ef4444;
    --text:    #e2e8f0;
    --muted:   #94a3b8;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif;
         min-height: 100vh; padding: 40px 20px; }
  .container { max-width: 800px; margin: auto; }

  /* Header */
  .header { text-align: center; margin-bottom: 40px; }
  .logo { font-size: 2.5rem; margin-bottom: 8px; }
  .header h1 { font-size: 1.8rem; color: var(--purple2); }
  .header p  { color: var(--muted); margin-top: 6px; }

  /* Cards */
  .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px;
          padding: 24px; margin-bottom: 20px; }
  .card h3 { color: var(--purple2); margin-bottom: 16px; font-size: 1rem;
             display: flex; align-items: center; gap: 8px; }

  /* Form elements */
  label { display: block; color: var(--muted); font-size: 0.85rem; margin-bottom: 6px; margin-top: 12px; }
  input[type=text], input[type=password] {
    width: 100%; padding: 10px 14px; background: #0a0a1a; border: 1px solid var(--border);
    border-radius: 8px; color: var(--text); font-size: 0.95rem; outline: none;
  }
  input:focus { border-color: var(--purple); }

  /* Buttons */
  .btn { display: inline-block; padding: 11px 24px; border: none; border-radius: 8px;
         cursor: pointer; font-size: 0.9rem; font-weight: 600; transition: opacity .2s; }
  .btn:hover { opacity: .85; }
  .btn-purple { background: var(--purple); color: #fff; }
  .btn-green  { background: var(--green);  color: #fff; }
  .btn-red    { background: var(--red);    color: #fff; }
  .btn-outline { background: transparent; border: 1px solid var(--purple); color: var(--purple2); }

  /* Alert */
  .alert { padding: 16px 20px; border-radius: 10px; margin-top: 20px; font-size: 0.9rem; line-height: 1.7; }
  .alert.success { background: #064e3b; border: 1px solid #10b981; color: #6ee7b7; }
  .alert.error   { background: #7f1d1d; border: 1px solid #ef4444; color: #fca5a5; }
  .alert.table   { background: #1e1b4b; border: 1px solid var(--purple); padding: 0; overflow: hidden; }

  code { background: #0a0a1a; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;
         color: #34d399; word-break: break-all; display: inline-block; width: 100%; margin-top: 4px; }
  pre  { background: #0a0a1a; padding: 12px; border-radius: 6px; font-size: 0.8rem;
         color: #fbbf24; overflow-x: auto; margin-top: 8px; }

  /* Table */
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--border); font-size: 0.85rem; }
  th { background: #12122a; color: var(--purple2); }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #16163a; }
  .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
  .badge.admin      { background: #7c3aed22; color: #a78bfa; border: 1px solid #7c3aed44; }
  .badge.professeur { background: #0369a122; color: #38bdf8; border: 1px solid #0369a144; }
  .badge.etudiant   { background: #05966922; color: #34d399; border: 1px solid #05966944; }

  /* Grid */
  .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  @media(max-width:600px) { .grid { grid-template-columns: 1fr; } }

  /* Info banner */
  .info-bar { background: #1e1b4b; border: 1px solid var(--purple); border-radius: 10px;
              padding: 14px 20px; margin-bottom: 28px; font-size: 0.85rem; color: var(--purple2); }
  .info-bar strong { color: #fff; }

  .divider { border: none; border-top: 1px solid var(--border); margin: 8px 0 16px; }
</style>
</head>
<body>
<div class="container">

  <div class="header">
    <div class="logo">🏢</div>
    <h1>RoomBook — Setup & Reset</h1>
    <p>Outil de configuration permanent du projet</p>
  </div>

  <div class="info-bar">
    📌 <strong>Config actuelle :</strong>
    Base = <strong><?= DB_NAME ?></strong> &nbsp;|&nbsp;
    Host = <strong><?= DB_HOST ?>:<?= DB_PORT ?></strong> &nbsp;|&nbsp;
    URL = <strong><?= BASE_URL ?></strong>
  </div>

  <!-- Reset passwords -->
  <div class="card">
    <h3>🔑 Réinitialiser les mots de passe</h3>
    <p style="color:var(--muted);font-size:.85rem">Met à jour le mot de passe des 3 comptes démo (admin, prof, étudiant) avec un hash BCrypt généré dynamiquement.</p>
    <hr class="divider">
    <form method="POST">
      <input type="hidden" name="action" value="reset_passwords">
      <label>Nouveau mot de passe pour tous les comptes :</label>
      <input type="text" name="password" value="password" placeholder="ex: password">
      <br><br>
      <button type="submit" class="btn btn-purple">🔄 Réinitialiser les mots de passe</button>
    </form>
  </div>

  <!-- Generate hash -->
  <div class="card">
    <h3>⚙️ Générer un hash BCrypt personnalisé</h3>
    <p style="color:var(--muted);font-size:.85rem">Génère le hash d'un mot de passe quelconque pour l'utiliser manuellement dans phpMyAdmin.</p>
    <hr class="divider">
    <form method="POST">
      <input type="hidden" name="action" value="generate_hash">
      <label>Mot de passe à hasher :</label>
      <input type="text" name="custom_password" value="password" placeholder="Votre mot de passe">
      <br><br>
      <button type="submit" class="btn btn-outline">🔐 Générer le hash</button>
    </form>
  </div>

  <div class="grid">
    <!-- Check users -->
    <div class="card">
      <h3>👥 Voir les utilisateurs</h3>
      <p style="color:var(--muted);font-size:.85rem">Affiche les comptes existants dans la base.</p>
      <hr class="divider">
      <form method="POST">
        <input type="hidden" name="action" value="check_users">
        <button type="submit" class="btn btn-green">🔍 Afficher les users</button>
      </form>
    </div>

    <!-- Reset DB -->
    <div class="card">
      <h3>🗄️ Réinitialiser la base entière</h3>
      <p style="color:var(--muted);font-size:.85rem">Recrée toutes les tables et reinsère les données de démo.</p>
      <hr class="divider">
      <form method="POST" onsubmit="return confirm('⚠️ Toutes les données seront supprimées. Continuer ?')">
        <input type="hidden" name="action" value="reset_db">
        <button type="submit" class="btn btn-red">⚠️ Reset complet</button>
      </form>
    </div>
  </div>

  <!-- Comptes démo -->
  <div class="card">
    <h3>📋 Comptes de démonstration</h3>
    <table>
      <tr><th>Rôle</th><th>Email</th><th>Mot de passe par défaut</th></tr>
      <tr><td><span class="badge admin">admin</span></td><td>admin@roombook.com</td><td><code style="display:inline;width:auto">password</code></td></tr>
      <tr><td><span class="badge professeur">professeur</span></td><td>prof@roombook.com</td><td><code style="display:inline;width:auto">password</code></td></tr>
      <tr><td><span class="badge etudiant">étudiant</span></td><td>etudiant@roombook.com</td><td><code style="display:inline;width:auto">password</code></td></tr>
    </table>
    <br>
    <a href="<?= APP_URL ?>/login.php" class="btn btn-purple">🚀 Aller au Login</a>
  </div>

  <?php if ($message): ?>
  <div class="alert <?= $type ?>">
    <?= $message ?>
  </div>
  <?php endif; ?>

</div>
</body>
</html>