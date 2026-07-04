<?php
/**
 * ============================================
 * Database Configuration
 * ============================================
 * This file establishes the MySQL database
 * connection using PDO (PHP Data Objects).
 * Adjust credentials for your environment.
 * ============================================
 */

// --- Database Credentials ---
define('DB_HOST', 'localhost');   // Database host (localhost for XAMPP)
define('DB_NAME', 'inventory_db'); // Database name
define('DB_USER', 'root');         // Database username (default for XAMPP)
define('DB_PASS', '');             // Database password (empty for XAMPP)

// --- Establish PDO Connection ---
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            // Throw exceptions on errors for easier debugging
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Return results as associative arrays by default
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Disable emulated prepared statements for real security
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Display a user-friendly error and stop execution
    die("Database connection failed. Please check your configuration. Error: " . $e->getMessage());
}
