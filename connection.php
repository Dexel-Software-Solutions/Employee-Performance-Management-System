<?php
require_once 'config.php';
require_once 'SecurityMiddleware.php';

// Apply security middleware to all requests
SecurityMiddleware::addSecurityHeaders();
SecurityMiddleware::sanitizeInputData();
SecurityMiddleware::blockIfAttackDetected();

if (!class_exists('Database')) {
    class Database{

        public static $connection;

        public static function setupConnection(){
            // Setup DB connection using OOPC class. Therefore we can you this part any location in this project
            if (!isset(Database::$connection)) {
                // Use constants from config.php instead of hardcoded values
                Database::$connection = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT);
            }
        }

        //For user insert , update and Delete DML operation
        // DEPRECATED: Use prepared statements instead for security
        public static function iud($q){
            error_log('WARNING: Direct query execution used in iud() - consider using prepared statements');
            Database::setupConnection();
            $result = Database::$connection->query($q);
            return $result; //if successs or failed the after execute query
        }

        //For use select oparation
        // DEPRECATED: Use prepared statements instead for security
        public static function search($q){
            error_log('WARNING: Direct query execution used in search() - consider using prepared statements');
            Database::setupConnection();
            $resultset = Database::$connection->query($q);
            return $resultset;
        }
    }

}
?>