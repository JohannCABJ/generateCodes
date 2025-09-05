# Sistema de Verificación por Email (Oracle Database)

Este es un módulo independiente para verificación de usuarios por email que puede integrarse en cualquier aplicación PHP con base de datos Oracle.

## 📁 Estructura de Archivos

```
tokens/
├── EmailVerification.php      # Clase principal para manejo de verificaciones
├── generate_code.php         # API para generar y enviar códigos
├── validate_code.php         # API para validar códigos
├── database_setup.sql        # Script SQL para Oracle Database
├── config/
│   └── database.php         # Configuración de Oracle
├── ejemplo_integracion.html  # Ejemplo completo de uso
└── README.md               # Este archivo
```

## 🚀 Instalación

### 1. Configurar Oracle
```sql
-- Ejecutar el archivo database_setup.sql en tu base de datos Oracle
sqlplus usuario/contraseña@servidor:puerto/sid @database_setup.sql
```

### 2. Configurar Conexión Oracle
Editar `config/database.php` con tus datos:
```php
$host = 'localhost';           // Servidor Oracle
$port = '1521';               // Puerto Oracle (por defecto 1521)
$dbname = 'XE';               // SID o Service Name de Oracle
$username = 'tu_usuario';     // Usuario Oracle
$password = 'tu_contraseña';  // Contraseña Oracle
```

### 3. Verificar Extensión Oracle en PHP
Asegúrate de tener la extensión `oci8` habilitada en PHP:
```bash
# Verificar si está instalada
php -m | grep oci8

# Si no está instalada, instalar (Ubuntu/Debian)
sudo apt-get install php-oci8
```

### 4. Configurar Email
En `EmailVerification.php`, modificar:
- `From: noreply@tudominio.com`
- `Reply-To: soporte@tudominio.com`

## 📖 Uso Básico

### En tu formulario:

```javascript
// 1. Enviar código de verificación
fetch('generate_code.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email: 'usuario@ejemplo.com' })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        // Mostrar campo para ingresar código
    }
});

// 2. Validar código
fetch('validate_code.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
        email: 'usuario@ejemplo.com', 
        code: '123456' 
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        // Email verificado, proceder con registro
    }
});
```

### En PHP (alternativa a AJAX):

```php
// Generar código
require_once 'EmailVerification.php';
require_once 'config/database.php';

$verification = new EmailVerification($pdo);
$code = $verification->generateVerificationCode($email);
$verification->sendVerificationEmail($email, $code);

// Validar código
if ($verification->validateCode($email, $code_ingresado)) {
    // Email verificado
}
```

## 🔧 Integración en Formulario Existente

### 1. Agregar campos al HTML:
```html
<!-- Campo para código de verificación (inicialmente oculto) -->
<div id="verification_section" style="display: none;">
    <label>Código de Verificación:</label>
    <input type="text" name="verification_code" maxlength="6">
    <button type="button" onclick="validateCode()">Verificar</button>
</div>
```

### 2. Modificar flujo de registro:
```javascript
// Antes de enviar el formulario principal
if (!emailVerified) {
    alert('Debes verificar tu email primero');
    return false;
}
```
## 📋 Características

✅ **Códigos de 6 dígitos** seguros y aleatorios  
✅ **Expiración automática** (15 minutos)  
✅ **Limpieza automática** de códigos expirados  
✅ **Validación completa** de emails  
✅ **Respuestas JSON** para fácil integración  
✅ **Compatible con AJAX** y formularios tradicionales  
✅ **Prevención de spam** (un código por email)  

## 🛡️ Seguridad

- Los códigos expiran automáticamente
- Validación estricta de formato de email
- Protección contra inyección SQL (PDO)
- Códigos de un solo uso
- Limpieza automática de datos temporales

## 🔄 Mantenimiento

Para limpiar códigos expirados automáticamente, agregar un cron job:
```bash
# Cada hora
0 * * * * php /ruta/a/tu/proyecto/cleanup.php
```

Crear `cleanup.php`:
```php
<?php
require_once 'EmailVerification.php';
require_once 'config/database.php';

$verification = new EmailVerification($pdo);
$verification->cleanExpiredCodes();
?>
```

### Archivos a mnodificar
1. `config/database.php` - Datos de conexión Oracle
2. `EmailVerification.php` - Solo el email "From" y "Reply-To"
3.  formulario existente - Agregar las llamadas AJAX

### Requisitos del servidor:
- **PHP con extensión oci8** habilitada
- **Función mail()** configurada en PHP

## 🗂️ Migraciones y scripts SQL

Usa los dos archivos SQL de la siguiente manera:

- `database_setup.sql`: script completo para instalaciones nuevas. Ejecuta este archivo en bases vacías para crear tablas, secuencias y triggers.
- `ddl_email_verifications_changes.sql`: script de migración idempotente para entornos existentes. Contiene ALTERs y bloques PL/SQL que solo aplican cambios si no existen.

```bash
# En Oracle SQL*Plus
sqlplus usuario/contraseña@servidor:puerto/sid @ddl_email_verifications_changes.sql
```

4. Verificar tablas y triggers (`SELECT * FROM email_verifications WHERE ROWNUM <= 5;`).

