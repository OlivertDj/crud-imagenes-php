<?php
require 'config.php';
require_once 'functions.php';

// Conexión a base de datos (ajusta según tu config)
$pdo = new PDO('mysql:host=localhost;dbname=crud-imagenes;charset=utf8', 'root', 'Olivert$1987');

// Consulta imágenes
$stmt = $pdo->query("SELECT * FROM images ORDER BY created_at DESC");
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Rutas de carpetas
$uploadDir = __DIR__ . '/uploads/';
$thumbDir  = __DIR__ . '/thumbnails/';

// Obtener lista de imágenes
$images = [];
if (is_dir($uploadDir)) {
    $images = array_diff(scandir($uploadDir), ['.', '..']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD de Imágenes</title>
<link rel="stylesheet" href="CSS/styles.css">
</head>
<body>
<div class="container">
    <h1>Galería de Imágenes</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert 
            <?php 
                if ($_GET['msg'] === 'created') echo 'success';
                elseif ($_GET['msg'] === 'updated') echo 'info';
                elseif ($_GET['msg'] === 'deleted') echo 'danger';
            ?>">
            <?php
                if ($_GET['msg'] === 'created') echo '✅ Imagen subida correctamente.';
                elseif ($_GET['msg'] === 'updated') echo '✏️ Imagen actualizada con éxito.';
                elseif ($_GET['msg'] === 'deleted') echo '🗑 Imagen eliminada correctamente.';
            ?>
        </div>
    <?php endif; ?>

    <p style="text-align:center;"><a href="create.php">➕ Subir nueva imagen</a></p>

    <div class="gallery">
        <?php if (empty($images)): ?>
            <p>No hay imágenes subidas todavía.</p>
        <?php else: ?>
            <?php foreach ($images as $img): ?>
                <div class="card">
                    <?php if (file_exists($thumbDir . $img)): ?>
                        <img src="thumbnails/<?php echo htmlspecialchars($img); ?>" alt="Miniatura">
                    <?php else: ?>
                        <img src="uploads/<?php echo htmlspecialchars($img); ?>" alt="Imagen">
                    <?php endif; ?>
                    <div class="actions" style="margin-top:10px; display:flex; gap:5px; justify-content:center;">
                        <a href="edit.php?file=<?php echo urlencode($img); ?>">✏️ Editar</a>
                        <form method="POST" action="delete.php" style="margin:0;">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="file" value="<?php echo htmlspecialchars($img); ?>">
                            <button type="submit" class="delete" onclick="return confirm('¿Seguro que quieres eliminar esta imagen?');">🗑 Eliminar</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
