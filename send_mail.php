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
    $mail = new PHPMailer(true);

    try {
        // Configuration SMTP avec Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'exemple@gmail.com'; // Remplacez par un adresse gmail sure qui fera l'intermédiaire entre l'émetteur et le récepteur
        $mail->Password   = 'XXXXXXXXXXX'; // A générer à l'aide de: https://myaccount.google.com/apppasswords
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Informations du mail
        $mail->setFrom($email, $name);
        $mail->addAddress('contact@gamup.fr'); // Destinataire final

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
