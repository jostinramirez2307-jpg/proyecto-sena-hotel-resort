<?php

require_once dirname(__DIR__) . '/libs/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$gmailFrom   = 'jostinramirez2307@gmail.com';
$gmailPass   = 'hiaesqlebxwnvdnw';
$nombreHotel = SITE_NAME ?? 'Hotel Bella Vista';

$nombreUsuario = trim(($datos['name'] ?? '') . ' ' . ($datos['last_name'] ?? ''));
$emailUsuario  = $datos['email'] ?? '';

$cuerpoHTML = "
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <style>
        body        { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .contenedor { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 10px;
                      overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }

        /* Encabezado oscuro con nombre del hotel */
        .encabezado    { background: #0F172A; padding: 24px 30px; }
        .encabezado h1 { margin: 0; color: #D4AF5F; font-size: 22px; letter-spacing: 1px; }
        .encabezado p  { margin: 4px 0 0; color: #aaaaaa; font-size: 12px; }

        /* Franja dorada de bienvenida */
        .banner { background: #B48C3C; color: #ffffff; text-align: center;
                  padding: 14px; font-size: 15px; font-weight: bold; }

        /* Cuerpo principal */
        .cuerpo    { padding: 28px 30px; color: #333333; }
        .cuerpo h2 { margin-top: 0; color: #0F172A; font-size: 18px; }
        .cuerpo p  { line-height: 1.7; }

        /* Caja de información con borde dorado */
        .caja-info { background: #f8f8f8; border-left: 4px solid #B48C3C;
                     padding: 14px 18px; border-radius: 0 6px 6px 0;
                     font-size: 13px; color: #555; line-height: 1.8; margin-top: 20px; }

        /* Botón para ir al sitio */
        .btn-ir { display: inline-block; margin-top: 20px; background: #0F172A;
                  color: #D4AF5F; text-decoration: none; padding: 12px 28px;
                  border-radius: 6px; font-weight: bold; font-size: 14px; }

        /* Pie de página */
        .pie { background: #0F172A; padding: 16px 30px; text-align: center;
               color: #777777; font-size: 11px; }
    </style>
</head>
<body>
<div class='contenedor'>

    <!-- Encabezado -->
    <div class='encabezado'>
        <h1>&#127968; {$nombreHotel}</h1>
        <p>SENA Ibagué &middot; Sistema de Reservas &middot; Excelencia en Hospitalidad</p>
    </div>

    <!-- Franja de bienvenida -->
    <div class='banner'>&#10003; ¡REGISTRO EXITOSO — BIENVENIDO/A!</div>

    <!-- Cuerpo -->
    <div class='cuerpo'>
        <h2>¡Hola, {$nombreUsuario}!</h2>
        <p>
            Tu cuenta en <strong>{$nombreHotel}</strong> fue creada exitosamente el
            <strong>" . date('d/m/Y') . "</strong>. Ya puedes iniciar sesión y
            hacer tus reservas en cualquier momento.
        </p>

        <!-- Información de acceso -->
        <div class='caja-info'>
            &#128274; <strong>Tu correo de acceso:</strong> {$emailUsuario}<br>
            &#128203; Desde tu cuenta podrás:<br>
            &nbsp;&nbsp;&nbsp;&#8226; Crear y gestionar reservas de habitaciones<br>
            &nbsp;&nbsp;&nbsp;&#8226; Descargar comprobantes en PDF<br>
            &nbsp;&nbsp;&nbsp;&#8226; Recibir confirmaciones por correo<br><br>
            &#9888;&#65039; Por seguridad, nunca compartas tu contraseña con nadie.
        </div>

        <!-- Botón de acceso -->
        <a href='" . SITE_URL . "index.php?action=getFormLoginUser' class='btn-ir'>
            Ir al inicio de sesión
        </a>
    </div>

    <!-- Pie de página -->
    <div class='pie'>
        Correo generado automáticamente el " . date('d/m/Y') . " &nbsp;|&nbsp; {$nombreHotel} &nbsp;|&nbsp; SENA Ibagué<br>
        Este es un mensaje automático, por favor no respondas a este correo.
    </div>

</div>
</body>
</html>
";

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $gmailFrom;
    $mail->Password   = $gmailPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom($gmailFrom, $nombreHotel);

    $mail->addAddress($emailUsuario, $nombreUsuario);

    $mail->Subject = '¡Bienvenido/a a ' . $nombreHotel . '! Tu registro fue exitoso';

    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Body    = $cuerpoHTML;

    $mail->AltBody = "¡Bienvenido/a a {$nombreHotel}!\n\n"
        . "Hola, {$nombreUsuario}.\n"
        . "Tu cuenta fue creada exitosamente el " . date('d/m/Y') . ".\n"
        . "Correo de acceso: {$emailUsuario}\n\n"
        . "Ya puedes iniciar sesión en: " . SITE_URL . "index.php?action=getFormLoginUser\n\n"
        . "Gracias por registrarte en {$nombreHotel}.";

    $mail->send();

    $_SESSION['success'] = '¡Cuenta creada correctamente! Te enviamos un correo de bienvenida a ' . $emailUsuario . '. Ya puedes iniciar sesión.';

} catch (Exception $e) {

    $_SESSION['success'] = 'Cuenta creada correctamente. (No pudimos enviar el correo: ' . $mail->ErrorInfo . ')';
}
?>
