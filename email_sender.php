<?php
require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';

function sendVerificationEmail($toEmail, $verificationCode, $firstName)
{
    $mail = new PHPMailer\PHPMailer\PHPMailer();

    try {
        $toEmail = str_replace('mailto:', '', trim($toEmail));

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'demiyandissanayake@gmail.com';
        $mail->Password = 'heqikqclxypstdrt';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->SMTPDebug = 0;

        $mail->setFrom('demiyandissanayake@gmail.com', 'Employee System');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Verification Code';
        $mail->Body = "<h2>Hello {$firstName}</h2><p>Code: <strong>{$verificationCode}</strong></p><p>Expires in 15 minutes.</p>";

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}
