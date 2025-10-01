<?php
session_start(); // Inicia la sesión para poder usar variables de sesión y proteger formularios

require("./library/reusedFunctions.php"); // Incluye funciones reutilizables, como cleanInputs y noBackProtection

// Cargar clases necesarias de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Archivos de PHPMailer necesarios para enviar correos
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

noBackProtection(); // Función para evitar que el usuario use el botón atrás para volver a esta página después de enviar el formulario

// Inicializar variables
$error = ''; // Variable para almacenar errores durante el envío del correo
$sent = false; // Booleano que indica si el correo se envió correctamente
$sent_message = 'Email sent successfully!'; // Mensaje de éxito que se mostrará si el correo se envía

// Verifica si el formulario ha sido enviado
if (isset($_POST["submit"])) {
    // Recoger y sanitizar los datos del formulario usando la función cleanInputs
    $name    = cleanInputs($_POST['fullname'], 'user'); // Limpia el nombre completo del usuario
    $email   = cleanInputs($_POST['email'], 'email');  // Limpia el correo electrónico
    $title   = cleanInputs($_POST['title'], 'text');   // Limpia el título del mensaje
    $message = cleanInputs($_POST['message'], 'text'); // Limpia el contenido del mensaje

    // Crear instancia de PHPMailer
    $mail = new PHPMailer(true);

    // Cargar configuración secreta desde archivo externo (credenciales de correo)
    $config = require("./config/secret.php");

    try {
        // Configuración del servidor SMTP (en este caso usando Gmail)
        $mail->isSMTP(); // Indica que se usará SMTP para enviar correo
        $mail->Host       = $config['MAIL_HOST']; // Servidor SMTP
        $mail->SMTPAuth   = true; // Activar autenticación SMTP
        $mail->Username   = $config['MAIL_USERNAME']; // Usuario SMTP
        $mail->Password   = $config['MAIL_PASSWORD']; // Contraseña SMTP
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Seguridad TLS
        $mail->Port       = $config['MAIL_PORT']; // Puerto SMTP

        // Configurar remitente y destinatario
        $mail->setFrom($config['MAIL_USERNAME'], 'Web Form'); // De: dirección y nombre
        $mail->addAddress($config['MAIL_USERNAME']); // Para: dirección a la que se enviará el correo (en este caso tu mismo correo)

        // Configuración del contenido del correo
        $mail->isHTML(true); // Definir que el correo será en formato HTML
        $mail->Subject = 'Email sent from MiPruebaPHP'; // Asunto del correo
        $mail->Body    = "
            <b>From:</b> $name <br>
            <b>Email:</b> $email <br>
            <b>Title:</b> $title <br>
            <b>Message:</b><br> $message
        "; // Contenido en HTML
        $mail->AltBody = "From: $name\nEmail: $email\nTitle: $title\nMessage: $message"; 
        // Alternativa en texto plano para clientes que no soportan HTML

        // Intentar enviar el correo
        if ($mail->send()) {
            $sent = true; // Si se envía correctamente, marcar como enviado
        } else {
            $error .= 'Failed to send the email.'; // Si falla, almacenar mensaje de error
        }
    } catch (Exception $e) {
        // Captura cualquier excepción lanzada por PHPMailer y almacena el error
        $error .= "Email could not be sent: {$mail->ErrorInfo}";
    }
}

// Cargar la vista del formulario de contacto
require("./views/contactme.view.php");
