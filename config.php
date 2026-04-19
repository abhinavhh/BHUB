<?php
/**
 * Database Configuration
 */
define('DB_TYPE', 'pgsql'); // Changed to PostgreSQL
define('DB_HOST', 'localhost');
define('DB_USER', 'postgres'); // Default postgres user, or change if needed
define('DB_PASS', 'Abhinav@123');
define('DB_NAME', 'bhub_local');
define('DB_PORT', '5432');


/**
 * Security Configuration
 */
// Set to false in production to hide errors from users
define('DEBUG_MODE', false);

// Base directory for paths if needed
define('BASE_PATH', __DIR__);
?>
