<?php
require 'config.php';
require_once 'functions.php';

$uploadDir = __DIR__ . '/uploads/';
$thumbDir  = __DIR__ . '/thumbnails/';

if (!isset($_GET['file'])) {
    die('No se especificó imagen para editar.');
}

$filename = basename($_GET['file']);
$uploadPath = $uploadDir . $filename;
$thumbPath  = $thumbDir . $filename;

if (!file_exists($uploadPath)) {
    die('La imagen no existe.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!csrf_check($_POST['csrf_token'])) {
            throw new Exception('Token CSRF inválido.');
        }

        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('No se ha subido ninguna imagen nueva.');
        }

        $file = $_FILES['imagen'];

        if (!allowed_image($file['name'])) {
            throw new Exception('Formato de imagen no permitido. Solo JPG, PNG y GIF.');
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception('Error al guardar la imagen nueva.');
        }

        make_thumbnail($uploadPath, $thumbPath, 400, 300);

        header("Location: index.php?msg=updated");
        exit;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Imagen</title>
<link rel="stylesheet" href="CSS/styles.css">
</head>
<body>
<div class="container">
    <h2>Editar Imagen</h2>
    <?php if (!empty($error)): ?>
        <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <p>Imagen actual:</p>
    <img src="uploads/<?php echo htmlspecialchars($filename); ?>" alt="Imagen" style="max-width:100%;border:1px solid #ccc;">
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        <label for="imagen">Seleccionar nueva imagen:</label>
        <input type="file" name="imagen" id="imagen" required>
        <button type="submit">Actualizar</button>
    </form>
    <p><a href="index.php">⬅ Volver</a></p>
</div>
</body>
</html>
