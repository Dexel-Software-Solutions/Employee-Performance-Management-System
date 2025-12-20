<?php
// Test maintenance API
echo "Testing maintenance API...\n";

// Test status endpoint
echo "Testing status endpoint:\n";
$statusResult = file_get_contents('http://localhost/AG/maintenance_control.php?action=status');
echo $statusResult . "\n";

echo "Test completed.\n";
?>