<?php
// Test maintenance API fixes
echo "Testing maintenance API fixes...\n";

// Test with invalid action
echo "Testing with invalid action:\n";
$invalidActionResult = file_get_contents('http://localhost/AG/maintenance_control.php?action=invalid');
echo $invalidActionResult . "\n";

// Test with valid actions
echo "Testing with valid actions:\n";
$statusResult = file_get_contents('http://localhost/AG/maintenance_control.php?action=status');
echo $statusResult . "\n";

echo "Test completed.\n";
?>