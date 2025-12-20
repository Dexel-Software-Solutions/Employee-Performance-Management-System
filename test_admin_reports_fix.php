<?php
// Test script to verify admin reports fixes
echo "Testing admin reports fixes...\n";

// Check if the file has syntax errors
$output = shell_exec('php -l admin-reports.php 2>&1');
echo $output;

echo "Test completed.\n";
?>