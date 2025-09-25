<?php
session_start();
require("./library/reusedFunctions.php");

// Load necessary PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

noBackProtection();
// Initialize variables
$error = '';
$sent = false;
$sent_message = 'Email sent successfully!';


// Check if the form has been submitted
if (isset($_POST["submit"])) {
    // Collect and sanitize form data
    $name    = cleanInputs($_POST['fullname'], 'user'); // Clean full name input
    $email   = cleanInputs($_POST['email'], 'email');  // Clean email input
    $title   = cleanInputs($_POST['title'], 'text');   // Clean title input
    $message = cleanInputs($_POST['message'], 'text'); // Clean message input

    // Create PHPMailer instance
    $mail = new PHPMailer(true);
    $config = require("./config/secret.php");

    try {
        // SMTP configuration (using Gmail in this case)
        $mail->isSMTP();
        $mail->Host       = $config['MAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['MAIL_USERNAME'];
        $mail->Password   = $config['MAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $config['MAIL_PORT'];

        // Sender
        $mail->setFrom($config['MAIL_USERNAME'], 'Web Form');
        $mail->addAddress($config['MAIL_USERNAME']);

        // Email content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = 'Email sent from MiPruebaPHP';
        $mail->Body    = "
            <b>From:</b> $name <br>
            <b>Email:</b> $email <br>
            <b>Title:</b> $title <br>
            <b>Message:</b><br> $message
        ";
        $mail->AltBody = "From: $name\nEmail: $email\nTitle: $title\nMessage: $message";
        // Plain text alternative for non-HTML clients

        // Send email
        if ($mail->send()) {
            $sent = true;
        } else {
            $error .= 'Failed to send the email.';
        }
    } catch (Exception $e) {
        // Catch and store any errors
        $error .= "Email could not be sent: {$mail->ErrorInfo}";
    }
}

// Load the contact form view
require("./views/contactme.view.php");
