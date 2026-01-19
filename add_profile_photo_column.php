<?php
// Add profile_photo column to users table if it doesn't exist
require_once 'connection.php';

echo "Adding profile_photo column to users table if it doesn't exist...\n";

Database::setupConnection();
$conn = Database::$connection;

// Check if profile_photo column exists
$columns = $conn->query("DESCRIBE users");
$hasProfilePhoto = false;
while ($column = $columns->fetch_assoc()) {
    if ($column['Field'] == 'profile_photo') {
        $hasProfilePhoto = true;
        break;
    }
}

if (!$hasProfilePhoto) {
    $sql = "ALTER TABLE users ADD COLUMN profile_photo VARCHAR(500) DEFAULT NULL";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Successfully added profile_photo column to users table\n";
    } else {
        echo "✗ Error adding profile_photo column: " . $conn->error . "\n";
    }
} else {
    echo "✓ profile_photo column already exists\n";
}

echo "Setup completed!\n";
?>