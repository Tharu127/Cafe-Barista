<?php
/**
 * Database Configuration File
 * Centralized database connection settings
 */

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$dbname = "cafe";

// Create connection using mysqli
$con = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$con) {
    // Log error for debugging
    error_log("Database connection failed: " . mysqli_connect_error());
    
    // Display user-friendly error message
    die("Database connection failed. Please contact the administrator.");
}

// Set charset to UTF-8 to prevent character encoding issues
mysqli_set_charset($con, "utf8");
?>