<?php
function sendSimpleEmail($to, $code, $name) {
    $subject = "Verification Code";
    $message = "Hello $name,\n\nYour verification code: $code\n\nExpires in 15 minutes.";
    $headers = "From: system@localhost";
    
    return mail($to, $subject, $message, $headers);
}

// Test
if(sendSimpleEmail('test@example.com', '123456', 'Test')) {
    echo "✅ Simple mail වැඩ කරනවා!";
} else {
    echo "❌ Mail function වැඩ කරන්නේ නැහැ";
}
?>