<?php
require "connection.php"; // your Database class

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['evidence_file'])) {
        echo json_encode(["success" => false, "message" => "No file uploaded."]);
        exit;
    }

    $task_id = $_POST['task_id'] ?? '';
    $user_id = $_POST['user_id'] ?? '';
    $evidence_type = $_POST['evidence_type'] ?? '';
    $description = $_POST['description'] ?? '';

    $uploadDir = "storage/evidence/";
    if (!is_dir($uploadDir)) mkdir($uploadDir);

    $fileName = basename($_FILES['evidence_file']['name']);
    $targetPath = $uploadDir . uniqid("evidence_") . "_" . $fileName;
    $fileSize = $_FILES['evidence_file']['size'];
    $mimeType = $_FILES['evidence_file']['type'];

    if (move_uploaded_file($_FILES['evidence_file']['tmp_name'], $targetPath)) {

        Database::setupConnection();
        $conn = Database::$connection;

        $task_id = $conn->real_escape_string($task_id);
        $user_id = $conn->real_escape_string($user_id);
        $description = $conn->real_escape_string($description);
        $fileNameEsc = $conn->real_escape_string($fileName);
        $pathEsc = $conn->real_escape_string($targetPath);
        $fileSizeEsc = $conn->real_escape_string($fileSize);
        $mimeTypeEsc = $conn->real_escape_string($mimeType);

        $query = "INSERT INTO task_evidence 
        (task_id, user_id, evidence_type, file_name, file_path, file_size, mime_type, description, uploaded_at)
        VALUES 
        ('$task_id', '$user_id', 'file', '$fileNameEsc', '$pathEsc', '$fileSizeEsc', '$mimeTypeEsc', '$description', NOW())";

        if (Database::iud($query)) {
            echo json_encode(["success" => true, "message" => "✅ Evidence uploaded successfully!"]);
        } else {
            echo json_encode(["success" => false, "message" => "⚠️ Database insert failed."]);
            // echo json_encode([
            //     "success" => false,
            //     "message" => "⚠️ Database insert failed: " . $conn->error
            // ]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "❌ File upload failed."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
