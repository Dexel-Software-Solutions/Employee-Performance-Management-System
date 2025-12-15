<?php
require_once 'config.php';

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
        public static function iud($q){
            Database::setupConnection();
            $result = Database::$connection->query($q);
            return $result; //if successs or failed the after execute query
        }

        //For use select oparation
        public static function search($q){
            Database::setupConnection();
            $resultset = Database::$connection->query($q);
            return $resultset;
        }
    }
}
?>