<?php
require_once 'session_check.php';
require_once 'input_validation.php';

// Check if user is logged in
$user = checkUserSession(3); // Employee role required

// Get and validate the filename parameter
$filename = $_GET['file'] ?? '';
$filename = basename($filename); // Prevent directory traversal

// Validate that filename follows expected pattern
if (!preg_match('/^Pre-plan_[A-Za-z]+\.pdf$/', $filename)) {
    die('Invalid file requested');
}

// Set headers for PDF download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filename));

// Output the file
readfile($filename);

exit;
?>