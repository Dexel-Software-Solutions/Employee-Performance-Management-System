<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession(1); // Admin only
    
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    switch($action) {
        case 'get_tables':
            $stmt = $mysqli->prepare("SHOW TABLES");
            $stmt->execute();
            $result = $stmt->get_result();
            $tables = [];
            while ($row = $result->fetch_row()) {
                $tables[] = $row[0];
            }
            $stmt->close();
            
            echo json_encode(['success' => true, 'tables' => $tables]);
            break;
            
        case 'get_table_structure':
            $table = $_POST['table'] ?? $_GET['table'] ?? '';
            if (!$table) {
                throw new Exception('Table name is required');
            }
            
            // Validate table name to prevent SQL injection
            $allowedTables = [];
            $stmt = $mysqli->prepare("SHOW TABLES");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_row()) {
                $allowedTables[] = $row[0];
            }
            $stmt->close();
            
            if (!in_array($table, $allowedTables)) {
                throw new Exception('Invalid table name');
            }
            
            $stmt = $mysqli->prepare("SHOW CREATE TABLE `$table`");
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            
            echo json_encode(['success' => true, 'structure' => $row['Create Table']]);
            break;
            
        case 'get_table_data':
            $table = $_POST['table'] ?? $_GET['table'] ?? '';
            if (!$table) {
                throw new Exception('Table name is required');
            }
            
            // Validate table name to prevent SQL injection
            $allowedTables = [];
            $stmt = $mysqli->prepare("SHOW TABLES");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_row()) {
                $allowedTables[] = $row[0];
            }
            $stmt->close();
            
            if (!in_array($table, $allowedTables)) {
                throw new Exception('Invalid table name');
            }
            
            $stmt = $mysqli->prepare("SELECT * FROM `$table`");
            $stmt->execute();
            $result = $stmt->get_result();
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $stmt->close();
            
            echo json_encode(['success' => true, 'data' => $rows]);
            break;
            
        case 'backup_database':
            $backupDir = __DIR__ . '/backups';
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $filepath = $backupDir . '/' . $filename;
            
            // Get all tables
            $tables = [];
            $stmt = $mysqli->prepare("SHOW TABLES");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_row()) {
                $tables[] = $row[0];
            }
            $stmt->close();
            
            $stmt = $mysqli->prepare("SELECT DATABASE()");
            $stmt->execute();
            $dbName = $stmt->get_result()->fetch_row()[0];
            $stmt->close();
            
            $sql = "-- Backup created on " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- Database: " . $dbName . "\n\n";
            
            foreach ($tables as $table) {
                $sql .= "-- Dumping data for table `$table`\n";
                
                // Get table structure
                $stmt = $mysqli->prepare("SHOW CREATE TABLE `$table`");
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result) {
                    $row = $result->fetch_assoc();
                    $sql .= $row['Create Table'] . ";\n\n";
                }
                $stmt->close();
                
                // Get table data
                $stmt = $mysqli->prepare("SELECT * FROM `$table`");
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    $sql .= "INSERT INTO `$table` VALUES\n";
                    $values = [];
                    
                    while ($row = $result->fetch_assoc()) {
                        $rowValues = [];
                        foreach ($row as $value) {
                            if (is_null($value)) {
                                $rowValues[] = 'NULL';
                            } else {
                                $rowValues[] = "'" . $mysqli->real_escape_string($value) . "'";
                            }
                        }
                        $values[] = "(" . implode(", ", $rowValues) . ")";
                    }
                    
                    $sql .= implode(",\n", $values) . ";\n\n";
                }
                $stmt->close();
            }
            
            file_put_contents($filepath, $sql);
            
            echo json_encode([
                'success' => true,
                'message' => 'Backup created successfully',
                'data' => [
                    'filename' => $filename,
                    'filepath' => $filepath,
                    'size' => filesize($filepath),
                    'created_at' => date('Y-m-d H:i:s')
                ]
            ]);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>