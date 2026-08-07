<?php
/**
 * Archivo de conexión a la base de datos usando PDO.
 * Ajusta estos valores según los datos de tu servidor/hosting.
 */

// ---- Datos de conexión (InfinityFree) ----
$host   = "sql213.infinityfree.com";     // Servidor de base de datos
$dbname = "if0_42597230_libreria";       // Nombre de la base de datos
$user   = "if0_42597230";                // Usuario de MySQL
$pass   = "yxy7cILZEUC8M64";             // Contraseña de MySQL
// ---------------------------------------------------------

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $conexion = new PDO($dsn, $user, $pass, $opciones);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
