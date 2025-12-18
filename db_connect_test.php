<?php
$servers = [
    ['host' => 'localhost', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => 'root'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'admin'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => 'admin']
];

foreach ($servers as $server) {
    try {
        $dsn = "mysql:host={$server['host']}";
        $pdo = new PDO($dsn, $server['user'], $server['pass']);
        echo "SUCCESS: Connected to {$server['host']} with user {$server['user']} and password '{$server['pass']}'\n";
        
        // Try to create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS employee_progress_system");
        echo "Database created successfully!\n";
        
        // Try to use database
        $pdo->exec("USE employee_progress_system");
        echo "Database selected successfully!\n";
        
        // Exit on first success
        exit(0);
    } catch (PDOException $e) {
        echo "FAILED: {$server['host']} with user {$server['user']} - " . $e->getMessage() . "\n";
    }
}

echo "No successful connections found.\n";
?>