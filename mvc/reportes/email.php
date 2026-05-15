<?php

require_once dirname(__DIR__) . '/libs/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$gmailFrom = 'jostinramirez2307@gmail.com';
$gmailPass = 'hiaesqlebxwnvdnw';
$nombreHotel = SITE_NAME ?? 'Hotel Bella Vista';

$nombreUsuario = trim(($usuario['name'] ?? '') . ' ' . ($usuario['last_name'] ?? ''));
$emailUsuario  = $usuario['email'] ?? '';

$d1     = new DateTime($reserva['fecha_entrada']);
$d2     = new DateTime($reserva['fecha_salida']);
$noches = $d1->diff($d2)->days;

$cuerpoHTML = "
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <style>
        body      { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .contenedor { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }

        /* Encabezado del hotel */
        .encabezado { background: #0F172A; padding: 24px 30px; }
        .encabezado h1 { margin: 0; color: #D4AF5F; font-size: 22px; letter-spacing: 1px; }
        .encabezado p  { margin: 4px 0 0; color: #aaaaaa; font-size: 12px; }

        /* Banner de confirmación */
        .banner { background: #B48C3C; color: #ffffff; text-align: center; padding: 14px; font-size: 15px; font-weight: bold; }

        /* Cuerpo del correo */
        .cuerpo { padding: 28px 30px; color: #333333; }
        .cuerpo h2 { margin-top: 0; color: #0F172A; font-size: 18px; }

        /* Tabla de datos de la reserva */
        .tabla-reserva { width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 14px; }
        .tabla-reserva th { background: #0F172A; color: #D4AF5F; padding: 10px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; }
        .tabla-reserva td { padding: 9px 14px; border-bottom: 1px solid #eeeeee; }
        .tabla-reserva tr:nth-child(even) td { background: #f9f9f9; }
        .tabla-reserva .label { font-weight: 600; color: #555; width: 45%; }

        /* Caja del total */
        .caja-total { background: #0F172A; border-radius: 8px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; margin: 20px 0; }
        .caja-total .texto  { color: #ffffff; font-size: 14px; }
        .caja-total .monto  { color: #D4AF5F; font-size: 22px; font-weight: bold; }

        /* Mensaje de bienvenida */
        .mensaje { background: #f8f8f8; border-left: 4px solid #B48C3C; padding: 14px 18px; border-radius: 0 6px 6px 0; font-size: 13px; color: #555; line-height: 1.6; margin-top: 20px; }

        /* Pie del correo */
        .pie { background: #0F172A; padding: 16px 30px; text-align: center; color: #777777; font-size: 11px; }
        .pie a { color: #D4AF5F; text-decoration: none; }
    </style>
</head>
<body>
<div class='contenedor'>

    <!-- Encabezado -->
    <div class='encabezado'>
        <h1>🏨 {$nombreHotel}</h1>
        <p>SENA Ibagué · Sistema de Reservas · Excelencia en Hospitalidad</p>
    </div>

    <!-- Banner de estado -->
    <div class='banner'>✓ RESERVA CONFIRMADA — Código " . str_pad($reserva['id'], 6, '0', STR_PAD_LEFT) . "</div>

    <!-- Cuerpo -->
    <div class='cuerpo'>
        <h2>¡Hola, {$nombreUsuario}!</h2>
        <p>Tu reserva ha sido registrada exitosamente. A continuación encuentras el resumen de tu estadía:</p>

        <!-- Tabla de datos de la reserva -->
        <table class='tabla-reserva'>
            <tr>
                <th colspan='2'>Detalles de la Reserva</th>
            </tr>
            <tr>
                <td class='label'>Habitación</td>
                <td>Hab. " . htmlspecialchars($reserva['habitacion'] ?? 'N/A') . " — Piso " . htmlspecialchars($reserva['piso'] ?? '') . "</td>
            </tr>
            <tr>
                <td class='label'>Tipo de habitación</td>
                <td>" . htmlspecialchars($reserva['tipo_habitacion'] ?? 'N/A') . "</td>
            </tr>
            <tr>
                <td class='label'>Fecha de entrada</td>
                <td>" . date('d/m/Y', strtotime($reserva['fecha_entrada'])) . "</td>
            </tr>
            <tr>
                <td class='label'>Fecha de salida</td>
                <td>" . date('d/m/Y', strtotime($reserva['fecha_salida'])) . "</td>
            </tr>
            <tr>
                <td class='label'>Duración</td>
                <td>{$noches} noche(s)</td>
            </tr>
            <tr>
                <td class='label'>Número de personas</td>
                <td>" . ($reserva['numero_personas'] ?? 1) . "</td>
            </tr>
            <tr>
                <td class='label'>Plan de comida</td>
                <td>" . htmlspecialchars($reserva['comida'] ?? 'N/A') . "</td>
            </tr>
            <tr>
                <td class='label'>Servicios adicionales</td>
                <td>" . htmlspecialchars($reserva['servicios_adicionales'] ?? 'Ninguno') . "</td>
            </tr>
            <tr>
                <td class='label'>Método de pago</td>
                <td>" . htmlspecialchars($reserva['metodo_pago'] ?? 'N/A') . "</td>
            </tr>
        </table>

        <!-- Total -->
        <div class='caja-total'>
            <span class='texto'>TOTAL A PAGAR</span>
            <span class='monto'>$ " . number_format($reserva['precio'] ?? 0, 0, ',', '.') . " COP</span>
        </div>

        <!-- Mensaje de bienvenida -->
        <div class='mensaje'>
            Estimado/a <strong>{$nombreUsuario}</strong>, gracias por elegir <strong>{$nombreHotel}</strong>.<br>
            Te esperamos con los más altos estándares de calidad y servicio.<br><br>
            📌 <strong>Recuerda presentar este correo al momento del check-in.</strong><br>
            Para modificaciones o cancelaciones, comunícate con recepción con mínimo 24 horas de anticipación.
        </div>
    </div>

    <!-- Pie de página -->
    <div class='pie'>
        Correo generado automáticamente el " . date('d/m/Y') . " | {$nombreHotel} | SENA Ibagué<br>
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

    $mail->Subject = 'Confirmación de Reserva — ' . $nombreHotel;

    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Body    = $cuerpoHTML;

    $mail->AltBody = "Confirmación de Reserva - {$nombreHotel}\n\n"
        . "Hola, {$nombreUsuario}\n"
        . "Tu reserva N° " . str_pad($reserva['id'], 6, '0', STR_PAD_LEFT) . " ha sido confirmada.\n"
        . "Habitación: Hab. " . ($reserva['habitacion'] ?? '') . "\n"
        . "Entrada: " . date('d/m/Y', strtotime($reserva['fecha_entrada'])) . "\n"
        . "Salida: " . date('d/m/Y', strtotime($reserva['fecha_salida'])) . "\n"
        . "Total: $ " . number_format($reserva['precio'] ?? 0, 0, ',', '.') . " COP\n\n"
        . "Gracias por elegir {$nombreHotel}.";

    $mail->send();

    $_SESSION['success'] = '¡Correo de confirmación enviado correctamente a ' . $emailUsuario . '!';

} catch (Exception $e) {

    $_SESSION['errors'] = 'El correo no pudo enviarse. Error: ' . $mail->ErrorInfo;
}
