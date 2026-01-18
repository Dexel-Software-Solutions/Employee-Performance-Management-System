<?php
// Create a test evidence file and record for demonstration
require_once 'connection.php';

echo "Creating test evidence for demonstration...\n";

Database::setupConnection();
$conn = Database::$connection;

// Create a test file
$testFileName = 'test_evidence_' . time() . '.txt';
$testFilePath = 'storage/evidence/' . $testFileName;
$testContent = "This is a test evidence file created on " . date('Y-m-d H:i:s') . "\n";
$testContent .= "This demonstrates the evidence viewing functionality.";

if (file_put_contents($testFilePath, $testContent)) {
    echo "✓ Created test file: " . $testFilePath . "\n";
    
    // Find a test task that's approved (assuming task ID 7 from our earlier test)
    $taskId = 7;
    
    // Insert test evidence record
    $stmt = $conn->prepare("
        INSERT INTO task_evidence (task_id, file_name, file_path, file_size, uploaded_by) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $fileSize = strlen($testContent);
    $userId = 2; // Assuming user ID 2 from our test
    
    $stmt->bind_param("issii", $taskId, $testFileName, $testFilePath, $fileSize, $userId);
    
    if ($stmt->execute()) {
        $evidenceId = $conn->insert_id;
        echo "✓ Created test evidence record with ID: " . $evidenceId . "\n";
        echo "✓ Test evidence file created successfully!\n";
        echo "\nTo test the viewing functionality:\n";
        echo "1. Log in as the employee (user ID 2)\n";
        echo "2. Go to 'My Tasks' -> 'Approved Tasks'\n";
        echo "3. Find task ID " . $taskId . " and click 'View/Replace'\n";
        echo "4. You should see the test file listed with a 'View' button\n";
        echo "5. Clicking 'View' should display the file content\n";
        echo "\nDirect view URL: view_evidence_file.php?evidence_id=" . $evidenceId . "\n";
    } else {
        echo "✗ Failed to create evidence record: " . $stmt->error . "\n";
        // Clean up the test file if record creation failed
        unlink($testFilePath);
    }
    
    $stmt->close();
} else {
    echo "✗ Failed to create test file\n";
}

echo "\nTest setup completed!\n";
?>