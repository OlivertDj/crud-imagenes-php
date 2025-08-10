<?php
// =========================
// Seguridad CSRF
// =========================
function csrf_token() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// =========================
// Validar formato de imagen
// =========================
function allowed_image($filename) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed);
}

// =========================
// Asegurar carpetas
// =========================
function ensure_directories() {
    $folders = ['uploads', 'thumbnails'];
    foreach ($folders as $folder) {
        if (!file_exists(__DIR__ . "/$folder")) {
            mkdir(__DIR__ . "/$folder", 0777, true);
        }
    }
}

// =========================
// Crear miniatura
// =========================
function make_thumbnail($src, $dest, $targetWidth, $targetHeight) {
    ensure_directories();

    $info = getimagesize($src);
    if ($info === false) {
        return false;
    }

    $type = $info[2];

    switch ($type) {
        case IMAGETYPE_JPEG:
            $img = imagecreatefromjpeg($src);
            break;
        case IMAGETYPE_PNG:
            $img = imagecreatefrompng($src);
            break;
        case IMAGETYPE_GIF:
            $img = imagecreatefromgif($src);
            break;
        case IMAGETYPE_WEBP:
            $img = imagecreatefromwebp($src);
            break;
        default:
            return false;
    }

    $width  = imagesx($img);
    $height = imagesy($img);

    $tmp_img = imagecreatetruecolor($targetWidth, $targetHeight);

    // Mantener transparencia en PNG y GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagecolortransparent($tmp_img, imagecolorallocatealpha($tmp_img, 0, 0, 0, 127));
        imagealphablending($tmp_img, false);
        imagesavealpha($tmp_img, true);
    }

    imagecopyresampled($tmp_img, $img, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

    // Guardar según tipo
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($tmp_img, $dest, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($tmp_img, $dest);
            break;
        case IMAGETYPE_GIF:
            imagegif($tmp_img, $dest);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($tmp_img, $dest);
            break;
    }

    imagedestroy($tmp_img);
    imagedestroy($img);

    return true;
}
