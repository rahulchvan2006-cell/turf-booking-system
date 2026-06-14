<?php
// ============================================
// DATABASE CONNECTION
// Multi-Sport Turf Booking System
// ============================================

$host = "localhost";
$username = "root";
$password = "";
$database = "turf_booking_system";

// Create connection using MySQLi
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set
$conn->set_charset("utf8mb4");
?>
