<?php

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

    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email inválido']);
        exit;
    }

    // Crear instancia de verificación
    $verification = new EmailVerification($pdo);

    // Verificar si el email ya está verificado
    if ($verification->isEmailVerified($email)) {
        echo json_encode(['success' => false, 'message' => 'Este email ya está verificado']);
        exit;
    }

    // Generar código
    $code = $verification->generateVerificationCode($email);

    // Enviar email
    if ($verification->sendVerificationEmail($email, $code)) {
        echo json_encode([
            'success' => true,
            'message' => 'Código enviado exitosamente a tu correo electrónico'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al enviar el email. Intenta nuevamente.'
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno del servidor'
    ]);

    // Log del error (opcional)
    error_log('Error en generate_code.php: ' . $e->getMessage());
}
?>
