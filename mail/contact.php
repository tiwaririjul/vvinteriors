<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_reporting(E_ALL);
ini_set('display_errors', '0');

if (!file_exists('../vendor/autoload.php')) {
    http_response_code(500);
    exit('Mail is not configured');
}

require '../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

if (empty($_POST['name']) || empty($_POST['subject']) || empty($_POST['message']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Invalid input');
}

$name = strip_tags($_POST['name']);
$email = strip_tags($_POST['email']);
$m_subject = strip_tags($_POST['subject']);
$message = strip_tags($_POST['message']);

$smtpUser = getenv('SMTP_USERNAME');
$smtpPass = getenv('SMTP_PASSWORD');
if ($smtpUser === false || $smtpPass === false || $smtpUser === '' || $smtpPass === '') {
    http_response_code(500);
    exit('Mail is not configured');
}

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 0;
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom($smtpUser, 'VV Interiors website');
    $mail->addAddress('tiwaririjul13@gmail.com');
    $mail->addReplyTo($email, $name);

    $mail->isHTML(false);
    $mail->Subject = "$m_subject:  $name";
    $mail->Body    = "You have received a new message from your website contact form.\n\n"
        . "Here are the details:\n\n"
        . "Name: $name\n"
        . "Email: $email\n"
        . "Subject: $m_subject\n"
        . "Message:\n$message";

    $mail->send();
    http_response_code(200);
    echo 'Message has been sent';
} catch (Exception $e) {
    http_response_code(500);
    echo 'Failed to send message';
}
