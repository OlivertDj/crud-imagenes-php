<?php
require 'config.php';
require 'functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM images WHERE id = ?");
$stmt->execute([$id]);
$img = $stmt->fetch();

if (!$img) {
    http_response_code(404);
    die('Imagen no encontrada.');
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($img['title'] ?: $img['original_name']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head>
<body class="bg-light">
<div class="container py-5">
  <a href="index.php" class="btn btn-outline-secondary mb-3">← Volver</a>
  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Imagen actualizada correctamente.</div>
  <?php endif; ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="card-title"><?= htmlspecialchars($img['title'] ?: 'Sin título') ?></h4>
      <p class="text-muted"><?= htmlspecialchars($img['description'] ?: 'Sin descripción') ?></p>
      <img src="uploads/<?= htmlspecialchars($img['filename']) ?>" class="img-fluid border mb-3" alt="">
      <p><small>Subida: <?= $img['created_at'] ?> — Tamaño: <?= round($img['size'] / 1024, 2) ?> KB</small></p>
      <div class="d-flex gap-2">
        <a href="edit.php?id=<?= $img['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
        <a href="delete.php?id=<?= $img['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>" 
           class="btn btn-sm btn-danger" 
           onclick="return confirm('¿Seguro que deseas eliminar esta imagen?')">Eliminar</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
