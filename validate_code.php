<?php
/**
 * API para validar código de verificación
 * Archivo: validate_code.php
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Solo permitir método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

require_once 'EmailVerification.php';
require_once 'config/database.php';

try {
    // Obtener datos del POST
    $input = json_decode(file_get_contents('php://input'), true);

    // Si no viene JSON, intentar obtener de $_POST
    if (!$input) {
        $input = $_POST;
    }

    $email = isset($input['email']) ? filter_var($input['email'], FILTER_SANITIZE_EMAIL) : '';
    $code = isset($input['code']) ? trim($input['code']) : '';

    // Validar datos
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email inválido']);
        exit;
    }

    if (empty($code) || !preg_match('/^\d{6}$/', $code)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Código debe ser de 6 dígitos']);
        exit;
    }

    // Crear instancia de verificación
    $verification = new EmailVerification($pdo);

    // Validar código
    if ($verification->validateCode($email, $code)) {
        echo json_encode([
            'success' => true,
            'message' => 'Email verificado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Código inválido o expirado. Solicita un nuevo código.'
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno del servidor'
    ]);

    // Log del error (opcional)
    error_log('Error en validate_code.php: ' . $e->getMessage());
}
?>
