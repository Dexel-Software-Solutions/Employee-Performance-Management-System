<?php
// Test maintenance fixes
echo "Testing maintenance fixes...\n";

// Check if the files have syntax errors
echo "Checking maintenance_control.php syntax:\n";
$output = shell_exec('php -l maintenance_control.php 2>&1');
echo $output;

echo "Checking maintenance_check.php syntax:\n";
$output = shell_exec('php -l maintenance_check.php 2>&1');
echo $output;

echo "Test completed.\n";
?>