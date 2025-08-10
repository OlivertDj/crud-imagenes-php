<?php
$host = 'localhost'; // Host de la base de datos
$db   = 'crud-imagenes'; // Nombre de la base de datos
$user = 'root'; // Usuario de la base de datos
$pass = 'Olivert$1987'; // Contraseña de la base de datos
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Error de conexión: '.$e->getMessage());
}
