<?php
require __DIR__ . '/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['u'] ?? '');
    $p = $_POST['p'] ?? '';
    $st = db()->prepare('SELECT * FROM users WHERE username = ? AND password_hash = MD5(?)');
    $st->execute([$u, $p]);
    $row = $st->fetch();
    if ($row) {
        // VULNERABILITE (Session Management) : identite et role places dans un
        // cookie NON SIGNE, lisible et modifiable par le client.
        // TODO v2 : signer le cookie (cf. ticket FG-31)
        setcookie('fg_auth', base64_encode($row['username'] . '|' . $row['role']), 0, '/');
        header('Location: gallery.php');
        exit;
    }
    $err = 'Identifiants invalides.';
}
if (isset($_GET['logout'])) { setcookie('fg_auth', '', time() - 3600, '/'); header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>ForgeGallery — Connexion</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1>ForgeGallery</h1>
  <p class="muted">Hébergeur d'images interne — équipe design Carthage Systems</p>
  <?php if ($err): ?><p class="alert"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <form method="post" action="index.php">
    <label>Identifiant <input name="u" required autofocus></label>
    <label>Mot de passe <input name="p" type="password" required></label>
    <button>Se connecter</button>
  </form>
  <p class="muted">Compte de demonstration : <code>guest</code> / <code>guest2026</code></p>
</div>
</body>
</html>
