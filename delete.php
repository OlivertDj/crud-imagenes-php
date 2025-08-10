<?php
require 'config.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!csrf_check($_POST['csrf_token'])) {
            throw new Exception('Token CSRF inválido.');
        }

        if (empty($_POST['file'])) {
            throw new Exception('No se especificó archivo para eliminar.');
        }

        $filename = basename($_POST['file']);
        $uploadPath = __DIR__ . '/uploads/' . $filename;
        $thumbPath  = __DIR__ . '/thumbnails/' . $filename;

        $deleted = false;

        if (file_exists($uploadPath)) {
            unlink($uploadPath);
            $deleted = true;
        }
        if (file_exists($thumbPath)) {
            unlink($thumbPath);
        }

        if ($deleted) {
            header("Location: index.php?msg=deleted");
            exit;
        } else {
            throw new Exception('El archivo no existe.');
        }

    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo '<p><a href="index.php">Volver</a></p>';
    }
} else {
    header("Location: index.php");
    exit;
}
