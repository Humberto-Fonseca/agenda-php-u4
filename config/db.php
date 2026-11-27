<?php
/**
 * Conexión a MySQL/MariaDB mediante PDO.
 * Todas las páginas incluyen este archivo y usan la variable $pdo.
 */

$credenciales = require __DIR__ . '/credenciales.php';

try {
    $pdo = new PDO(
        "mysql:host={$credenciales['host']};dbname={$credenciales['db']};charset=utf8mb4",
        $credenciales['user'],
        $credenciales['pass'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arreglos asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                  // sentencias preparadas reales
        ]
    );
} catch (PDOException $e) {
    // El detalle va al log del servidor; al usuario nunca se le muestra el error SQL.
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos. Intente más tarde.');
}
