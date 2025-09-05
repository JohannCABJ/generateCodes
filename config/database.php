<?php
/**
 * Configuración de base de datos Oracle */

// Configuración de la base de datos Oracle
$host = 'localhost';
$port = '1521';
$dbname = 'XE';
$username = 'usuario';
$password = 'pass';

try {
    // Conexión Oracle usando PDO
    $dsn = "oci:dbname=//$host:$port/$dbname;charset=UTF8";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_CASE, PDO::CASE_LOWER); // Para nombres de columnas en minúsculas
} catch(PDOException $e) {
    die("Error de conexión Oracle: " . $e->getMessage());
}
?>
