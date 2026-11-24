<?php
require __DIR__ . '/db.php';
$auth = explode('|', base64_decode($_COOKIE['fg_auth'] ?? '') ?: '|');
$me = $auth[0] ?? null;
$role = $auth[1] ?? 'guest';
$err = $ok = '';
if (!$me || $role !== 'admin') { http_response_code(403); die('Reserve aux administrateurs.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = basename($_FILES['f']['name'] ?? '');
    $vis  = ($_POST['vis'] ?? 'public') === 'private' ? 'private' : 'public';
    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    // VULNERABILITE (RCE) : blacklist d'extensions incomplete — .phtml n'y figure pas,
    // et Apache execute les .phtml comme du PHP.
    $blacklist = ['php', 'php3', 'php4', 'php5', 'pht', 'phar', 'phps'];
    if ($name === '' || in_array($ext, $blacklist, true)) {
        $err = 'Extension interdite.';
    } else {
        move_uploaded_file($_FILES['f']['tmp_name'], __DIR__ . '/uploads/' . $name);
        $st = db()->prepare('INSERT INTO images (owner, filename, alt, visibility, uploaded_at) VALUES (?,?,?,?,NOW())');
        $st->execute([$me, $name, 'Fichier envoye via le panel', $vis]);
        $ok = 'Fichier publie dans votre galerie.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>ForgeGallery — Upload admin</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1>Panel d'upload (admin)</h1>
  <p class="muted">Connecte : <code><?= htmlspecialchars($me) ?></code> |
  <a href="gallery.php">retour galerie</a></p>
  <?php if ($err): ?><p class="alert"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <?php if ($ok): ?><p class="ok"><?= htmlspecialchars($ok) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data" action="admin.php">
    <label>Fichier <input type="file" name="f" required></label>
    <label>Visibilite
      <select name="vis"><option value="public">public</option><option value="private">private</option></select>
    </label>
    <button>Publier</button>
  </form>
</div>
</body>
</html>
