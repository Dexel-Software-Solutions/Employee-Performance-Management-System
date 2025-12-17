<?php
// Secure configuration file - Store sensitive data here
// This file should be placed outside the web root in production

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'b1ogglynnmjmu67ahln5-mysql.services.clever-cloud.com');
define('DB_USERNAME', getenv('DB_USERNAME') ?: ' um414moveetkocfq');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'ePGwOicsbEBvG8UWa2j4');
define('DB_NAME', getenv('DB_NAME') ?: 'b1ogglynnmjmu67ahln5');
define('DB_PORT', getenv('DB_PORT') ?: '3306');

// Application configuration
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', getenv('APP_DEBUG') ?: true);

// Security settings
define('SESSION_SECURE', getenv('SESSION_SECURE') ?: false);
define('SESSION_HTTP_ONLY', getenv('SESSION_HTTP_ONLY') ?: true);
?> 