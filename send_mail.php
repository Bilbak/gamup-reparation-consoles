<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = isset($_POST['name']) ? $_POST['name'] : '';
    $email   = isset($_POST['email']) ? $_POST['email'] : '';
    $subject = isset($_POST['subject']) ? $_POST['subject'] : 'Formulaire de contact';
    $message = isset($_POST['message']) ? $_POST['message'] : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || trim($message) === '') {
        header("Location: index.html?status=error");
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Configuration SMTP avec Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        // Identifiants lus dans les variables d'environnement : jamais en clair dans le code
        // SMTP_PASS = mot de passe d'application Gmail (https://myaccount.google.com/apppasswords)
        $mail->Username   = getenv('SMTP_USER');
        $mail->Password   = getenv('SMTP_PASS');
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Informations du mail
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(getenv('SMTP_USER'), 'Formulaire Gamup');
        $mail->addReplyTo($email, $name);
        $mail->addAddress(getenv('CONTACT_TO') ?: 'contact@gamup.fr'); // Destinataire final

        $mail->Subject = $subject;
        $mail->Body    = "Nom: $name\nEmail: $email\n\nMessage:\n$message";

        $mail->send();
        header("Location: index.html?status=success");
        exit;
    } catch (Exception $e) {
        header("Location: index.html?status=error");
        exit;
    }
}
?>
