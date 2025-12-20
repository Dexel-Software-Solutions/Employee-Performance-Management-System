<?php
// Test script for supervisor profile
echo "Testing supervisor profile fixes...\n";

// Check if the file has syntax errors
$output = shell_exec('php -l supervisor-profile.php 2>&1');
echo $output;

echo "Test completed.\n";
?>