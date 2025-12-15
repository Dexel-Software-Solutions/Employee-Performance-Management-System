<?php
require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';

$mail = new PHPMailer\PHPMailer\PHPMailer();

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'demiyandissanayake@gmail.com';
    $mail->Password = 'heqikqclxypstdrt';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    
    $mail->setFrom('demiyandissanayake@gmail.com', 'Test');
    $mail->addAddress('demiyandissanayake@gmail.com');
    
    $mail->Subject = 'PHPMailer Test';
    $mail->Body = 'Test code: 123456';
    
    if($mail->send()) {
        echo "✅ PHPMailer වැඩ කරනවා! Email එක යැව්වා.";
    } else {
        echo "❌ Email යවන්න බැහැ: " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>