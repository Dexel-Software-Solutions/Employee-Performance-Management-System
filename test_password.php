<?php
// Test if the password from readme.md matches the hash in the database

$passwordFromReadme = 'sani123';
$hashFromDatabase = '$2y$10$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC';

if (password_verify($passwordFromReadme, $hashFromDatabase)) {
    echo "Password matches!\n";
} else {
    echo "Password does NOT match!\n";
    echo "The password in readme.md (sani123) doesn't match the hash in the database.\n";
    
    // Let's also try to see what the actual password might be
    echo "Trying some common passwords:\n";
    
    $commonPasswords = ['sani123', 'sani', 'password', '123456', 'admin'];
    
    foreach ($commonPasswords as $pass) {
        if (password_verify($pass, $hashFromDatabase)) {
            echo "Found matching password: $pass\n";
            break;
        } else {
            echo "$pass - no match\n";
        }
    }
}
?>