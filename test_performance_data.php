<?php
// Test script to check what data is returned by admin_performance_report.php
echo "Testing performance report data...\n";

// Get the raw response from the API
$response = file_get_contents('http://localhost/AG/admin_performance_report.php');
echo "Raw response:\n";
echo $response . "\n";

// Try to decode as JSON
$data = json_decode($response, true);
if ($data) {
    echo "Decoded data:\n";
    print_r($data);
} else {
    echo "Failed to decode JSON\n";
}

echo "Test completed.\n";
?>