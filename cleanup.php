<?php
/**
 * Script para limpiar códigos expirados
 * Ejecutar periódicamente con cron job
 */

require_once 'EmailVerification.php';
require_once 'config/database.php';

try {
    $verification = new EmailVerification($pdo);
    $verification->cleanExpiredCodes();
    echo "Códigos expirados limpiados exitosamente\n";
} catch (Exception $e) {
    echo "Error al limpiar códigos: " . $e->getMessage() . "\n";
}
?>
