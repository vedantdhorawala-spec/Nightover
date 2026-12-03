<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default timezone to India Standard Time
date_default_timezone_set('Asia/Kolkata');

$host = "localhost";
$username = "root";
$password = ""; 
$dbname = "nightover_db";

// Create procedural MySQLi connection
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Helper function to sanitize output against XSS
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>