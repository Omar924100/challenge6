<?php
require __DIR__ . '/db.php';
$auth = explode('|', base64_decode($_COOKIE['fg_auth'] ?? '') ?: '|');
$me = $auth[0] ?? null;
$role = $auth[1] ?? 'guest';
if (!$me) { header('Location: index.php'); exit; }

// VULNERABILITE (IDOR) : n'importe quel proprietaire + visibilite peuvent etre
// demandes — aucun controle que le demandeur possede la galerie ou est admin.
$owner = $_GET['owner'] ?? $me;
$vis   = $_GET['visibility'] ?? 'public';

$st = db()->prepare('SELECT * FROM images WHERE owner = ? AND visibility = ? ORDER BY id DESC');
$st->execute([$owner, $vis]);
$rows = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>ForgeGallery — Galerie</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card wide">
  <h1>Galerie de <code><?= htmlspecialchars($owner) ?></code> (<?= htmlspecialchars($vis) ?>)</h1>
  <p class="muted">Connecte : <code><?= htmlspecialchars($me) ?></code> (<?= htmlspecialchars($role) ?>) |
  <a href="index.php?logout=1">deconnexion</a></p>
  <?php if ($role === 'admin'): ?>
  <p><a href="admin.php">Panel d'upload (admin)</a></p>
  <?php endif; ?>
  <table>
    <tr><th>Fichier</th><th>Description</th><th>Date</th></tr>
    <?php foreach ($rows as $r): ?>
    <!-- ATTENTION : le nom de fichier est rendu sans echappement -->
    <tr>
      <td><a href="uploads/<?= $r['filename'] ?>"><?= $r['filename'] ?></a></td>
      <td><?= htmlspecialchars($r['alt']) ?></td>
      <td><?= htmlspecialchars($r['uploaded_at']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p class="muted">Les galeries privees de l'equipe design ne devraient etre vues
  que par leurs proprietaires.</p>
</div>
</body>
</html>
