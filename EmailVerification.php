<?php
/**
 * Clase para manejar la verificación de email con códigos
 */
class EmailVerification
{
	private $db;

	public function __construct($database_connection)
	{
		$this->db = $database_connection;
	}

	/**
	 * Generar código de verificación de 6 dígitos
	 */
	public function generateVerificationCode($email)
	{
		$code = sprintf("%06d", mt_rand(100000, 999999)); // Código de 6 dígitos
		$expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes')); // Expira en 15 minutos

		// Para Oracle: usar MERGE para insertar o actualizar
		$sql = "
            MERGE INTO email_verifications ev
            USING (SELECT ? as email FROM DUAL) src
            ON (ev.email = src.email)
            WHEN MATCHED THEN
                UPDATE SET code = ?, expires_at = TO_TIMESTAMP(?, 'YYYY-MM-DD HH24:MI:SS'), updated_at = CURRENT_TIMESTAMP
            WHEN NOT MATCHED THEN
                INSERT (email, code, expires_at, created_at)
                VALUES (?, ?, TO_TIMESTAMP(?, 'YYYY-MM-DD HH24:MI:SS'), CURRENT_TIMESTAMP)
        ";

		$stmt = $this->db->prepare($sql);
		$stmt->execute([$email, $code, $expires_at, $email, $code, $expires_at]);

		return $code;
	}

	/**
	 * Enviar código por email
	 */
	public function sendVerificationEmail($email, $code)
	{
		$subject = "Código de verificación - Tu Aplicación";
		$message = "
Hola,

Tu código de verificación es: {$code}

Este código expira en 15 minutos.
Si no solicitaste este código, puedes ignorar este mensaje.

Saludos,
El equipo de Tu Aplicación
        ";

		$headers = "From: noreply@tudominio.com\r\n";
		$headers .= "Reply-To: soporte@tudominio.com\r\n";
		$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

		return mail($email, $subject, $message, $headers);
	}

	/**
	 * Validar código ingresado por el usuario
	 */
	public function validateCode($email, $code)
	{
		$stmt = $this->db->prepare("
            SELECT * FROM email_verifications
            WHERE email = ? AND code = ? AND expires_at > CURRENT_TIMESTAMP
        ");
		$stmt->execute([$email, $code]);
		$result = $stmt->fetch(PDO::FETCH_ASSOC);

		if ($result) {
			// Marcar como verificado y eliminar el código
			$this->markAsVerified($email);
			return true;
		}

		return false;
	}

	/**
	 * Verificar si un email ya está verificado
	 */
	public function isEmailVerified($email)
	{
		$stmt = $this->db->prepare("SELECT email_verified FROM users WHERE email = ?");
		$stmt->execute([$email]);
		$result = $stmt->fetch(PDO::FETCH_ASSOC);

		return $result && $result['email_verified'] == 1;
	}

	/**
	 * Limpiar códigos expirados (ejecutar periódicamente)
	 */
	public function cleanExpiredCodes()
	{
		$stmt = $this->db->prepare("DELETE FROM email_verifications WHERE expires_at < CURRENT_TIMESTAMP");
		return $stmt->execute();
	}

	/**
	 * Marcar email como verificado
	 */
	private function markAsVerified($email)
	{
		// Eliminar el código usado
		$stmt = $this->db->prepare("DELETE FROM email_verifications WHERE email = ?");
		$stmt->execute([$email]);

		// Marcar usuario como verificado en la tabla de usuarios
		$stmt = $this->db->prepare("UPDATE users SET email_verified = 1 WHERE email = ?");
		$stmt->execute([$email]);
	}
}
?>