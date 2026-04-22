<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
require "session_check.php";
require "connection.php";
require_once "input_validation.php";

try {
    // Check if user is logged in
    $user = checkUserSession(3); // Employee role required
    $user_id = $user['id'];
    
    // Validate task ID
    $task_id = isset($_POST['task_id']) ? intval($_POST['task_id']) : 0;
    if ($task_id <= 0) {
        throw new Exception("Invalid task ID");
    }
    
    // Validate files
    if (!isset($_FILES['evidence_files']) || !is_array($_FILES['evidence_files']['name']) || count($_FILES['evidence_files']['name']) == 0) {
        throw new Exception("No files uploaded");
    }
    
    // Check if task belongs to this user and is approved
    Database::setupConnection();
    $conn = Database::$connection;
    
    $stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ? AND assigned_by_user_id = ? AND status = 'approved'");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Task not found or not authorized");
    }
    $stmt->close();
    
    // Check if evidence already exists for this task and if replacement is allowed
    $stmt = $conn->prepare("SELECT id, file_path FROM task_evidence WHERE task_id = ?");
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $evidenceResult = $stmt->get_result();
    $existingEvidence = $evidenceResult->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    $replaceMode = isset($_POST['replace_mode']) && $_POST['replace_mode'] === '1';
    
    if ($existingEvidence && !$replaceMode) {
        throw new Exception("Evidence has already been submitted for this task. Only one submission is allowed.");
    }
    
    // If in replace mode, check date restriction
    if ($replaceMode) {
        // Check if current date is before 5th of the next month (deadline for evidence replacement)
        $currentDate = new DateTime();
        $nextMonth = clone $currentDate;
        $nextMonth->modify('first day of next month');
        $deadline = clone $nextMonth;
        $deadline->modify('+4 days'); // 5th day of next month
        
        if ($currentDate > $deadline) {
            throw new Exception("Evidence replacement deadline has passed. Deadline was on " . $deadline->format('F j, Y') . ".");
        }
    }
    
    // Validate each file size (10MB limit per file)
    $fileCount = count($_FILES['evidence_files']['name']);
    
    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES['evidence_files']['error'][$i] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload error: " . $_FILES['evidence_files']['error'][$i]);
        }
        
        // Check individual file size (10MB limit)
        if ($_FILES['evidence_files']['size'][$i] > 10 * 1024 * 1024) {
            throw new Exception("File exceeds 10MB limit: " . $_FILES['evidence_files']['name'][$i]);
        }
    }
    
    // Create storage directory if it doesn't exist
    $storageDir = 'storage/evidence';
    if (!file_exists($storageDir)) {
        mkdir($storageDir, 0755, true);
    }
    
    // Process each file
    $uploadedFiles = [];
    
    for ($i = 0; $i < $fileCount; $i++) {
        $fileName = $_FILES['evidence_files']['name'][$i];
        $fileTmpName = $_FILES['evidence_files']['tmp_name'][$i];
        $fileSize = $_FILES['evidence_files']['size'][$i];
        $fileError = $_FILES['evidence_files']['error'][$i];
        
        // Validate file type
        $allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if (!in_array($fileExtension, $allowedTypes)) {
            throw new Exception("File type not allowed: " . $fileName);
        }
        
        // Generate unique filename
        $uniqueFileName = uniqid() . '_' . $task_id . '_' . $user_id . '.' . $fileExtension;
        $filePath = $storageDir . '/' . $uniqueFileName;
        
        // Move uploaded file
        if (!move_uploaded_file($fileTmpName, $filePath)) {
            throw new Exception("Failed to move uploaded file: " . $fileName);
        }
        
        // Store file info
        $uploadedFiles[] = [
            'original_name' => $fileName,
            'stored_name' => $uniqueFileName,
            'file_path' => $filePath,
            'file_size' => $fileSize
        ];
    }
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // If replacing, delete existing evidence records and files
        if ($replaceMode) {
            foreach ($existingEvidence as $evidence) {
                if (file_exists($evidence['file_path'])) {
                    unlink($evidence['file_path']);
                }
            }
            
            // Delete old evidence records
            $stmt = $conn->prepare("DELETE FROM task_evidence WHERE task_id = ?");
            $stmt->bind_param("i", $task_id);
            $stmt->execute();
            $stmt->close();
        }
        
        // Insert new evidence records
        foreach ($uploadedFiles as $file) {
            $stmt = $conn->prepare("INSERT INTO task_evidence (task_id, file_name, file_path, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issii", $task_id, $file['original_name'], $file['file_path'], $file['file_size'], $user_id);
            $stmt->execute();
            $stmt->close();
        }
        
        // Update task status to indicate evidence submitted
        // Note: We're not changing the status from 'approved' to something else
        // The supervisor will review the evidence and then mark the task as completed
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            "success" => true, 
            "message" => "Evidence " . ($replaceMode ? 'replaced' : 'submitted') . " successfully! " . count($uploadedFiles) . " file(s) " . ($replaceMode ? 'replaced' : 'uploaded') . ".",
            "files" => $uploadedFiles
        ]);
        
    } catch (Exception $e) {
        // Rollback transaction
        $conn->rollback();
        
        // Clean up uploaded files
        foreach ($uploadedFiles as $file) {
            if (file_exists($file['file_path'])) {
                unlink($file['file_path']);
            }
        }
        
        throw $e;
    }
    
} catch (Exception $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Error: " . $e->getMessage()
    ]);
}?>