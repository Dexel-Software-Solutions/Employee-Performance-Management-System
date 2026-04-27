<?php
// Secure configuration file - Store sensitive data here
// This file should be placed outside the web root in production

// Database configuration

// define('DB_HOST', getenv('DB_HOST') ?: 'bjl1ysvu4twxh13usplw-mysql.services.clever-cloud.com');
// define('DB_USERNAME', getenv('DB_USERNAME') ?: 'uepbefdp1rdfbrky');
// define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'i1qZOGkspLt1KZLwOxHD');
// define('DB_NAME', getenv('DB_NAME') ?: 'bjl1ysvu4twxh13usplw');
// define('DB_PORT', getenv('DB_PORT') ?: '3306');

define('DB_HOST', getenv('DB_HOST') ?: 'blpjjhf3wl0fjhmjvhnm-mysql.services.clever-cloud.com'); 
define('DB_USERNAME', getenv('DB_USERNAME') ?: 'ufd9mhyvbyo9lpmv');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'DyZrOoFneP6BI2GXQOYd');
define('DB_NAME', getenv('DB_NAME') ?: 'blpjjhf3wl0fjhmjvhnm');
define('DB_PORT', getenv('DB_PORT') ?: '3306');


// Application configuration
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', getenv('APP_DEBUG') ?: true);

// Security settings
define('SESSION_SECURE', getenv('SESSION_SECURE') ?: false);
define('SESSION_HTTP_ONLY', getenv('SESSION_HTTP_ONLY') ?: true);
?> 