<?php
// Generate a proper bcrypt hash for the password "sani123"

$password = 'sani123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password\n";
echo "Generated hash: $hash\n";

// Test the hash
if (password_verify($password, $hash)) {
    echo "Verification: SUCCESS\n";
} else {
    echo "Verification: FAILED\n";
}

// Also test against the hash from the database dump
$dumpHash = '$2y$10$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC';
if (password_verify($password, $dumpHash)) {
    echo "Dump hash verification: SUCCESS\n";
} else {
    echo "Dump hash verification: FAILED\n";
}
?>