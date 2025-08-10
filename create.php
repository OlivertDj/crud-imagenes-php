<?php
require_once 'config.php';
require_once 'functions.php';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = trim($_POST['title'] ?? '');
    $description   = trim($_POST['description'] ?? '');   
    $original_name = $_FILES['image']['name'] ?? '';
    $mime          = $_FILES['image']['type'] ?? '';
    $size          = $_FILES['image']['size'] ?? 0;

    // Validar subida de imagen
    if (!empty($original_name) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if (!csrf_check($_POST['csrf'])) {
            $error = "Token CSRF inválido.";
        } elseif (!empty($_FILES['image']['name'])) {
            if (allowed_image($_FILES['image']['name'])) {
                $max_size = 5 * 1024 * 1024; // 5MB
                if ($_FILES['image']['size'] <= $max_size) {
                    
                    // Carpetas
                    $uploadDir = __DIR__ . '/uploads/';
                    $thumbDir  = __DIR__ . '/thumbnails/';
                    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
                    if (!file_exists($thumbDir)) mkdir($thumbDir, 0777, true);

                    // Nombre seguro de archivo
                    $filename = time() . '_' . preg_replace('/\s+/', '_', basename($original_name));
                    $target   = $uploadDir . $filename;

                    // Subir archivo
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {

                        // Verificar duplicado por nombre original
                        $checkSql = "SELECT COUNT(*) FROM images WHERE original_name = ?";
                        $checkStmt = $pdo->prepare($checkSql);
                        $checkStmt->execute([$original_name]);
                        $exists = $checkStmt->fetchColumn();

                        if ($exists > 0) {
                            // Eliminar archivo temporal
                            unlink($target);
                            $error = "Ya existe un archivo con el mismo nombre. Cambia el nombre y vuelve a intentarlo.";
                        } else {
                            // Crear miniatura
                            make_thumbnail($target, $thumbDir . $filename, 400, 300);

                            // Insertar en DB
                            $sql = "INSERT INTO images (filename, original_name, mime, size, title, description, created_at) 
                                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute([$filename, $original_name, $mime, $size, $title, $description]);

                            $success = "Imagen subida correctamente.";
                        }

                    } else {
                        $error = "Error al mover el archivo.";
                    }

                } else {
                    $error = "La imagen excede el tamaño máximo de 5MB.";
                }
            } else {
                $error = "Formato de imagen no permitido.";
            }
        } else {
            $error = "No se seleccionó ninguna imagen.";
        }
    } else {
        $error = "Error al subir la imagen.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Subir Imagen</title>
<link rel="stylesheet" href="styles.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1>Subir Imagen</h1>

    <?php if (!empty($error)): ?>
        <div class="alert danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($success)): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-12">
          <label class="form-label">Imagen (jpg, png, gif, webp) — máx 5MB</label>
          <input type="file" name="image" id="imageInput" accept="image/*" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Título</label>
          <input name="title" class="form-control" maxlength="255">
        </div>
        <div class="col-md-6">
          <label class="form-label">Descripción</label>
          <input name="description" class="form-control" maxlength="500">
        </div>
        <div class="col-12 text-end">
          <button class="btn btn-primary">Subir</button>
        </div>
    </form>

    <p class="mt-3"><a href="index.php" class="btn btn-secondary">⬅ Volver a la galería</a></p>
</div>
</body>
</html>
