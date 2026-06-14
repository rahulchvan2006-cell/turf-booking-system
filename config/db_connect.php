<?php
// ============================================
// DATABASE CONNECTION
// Multi-Sport Turf Booking System
// ============================================

$host = "localhost";
$username = "root";
$password = "";
$database = "turf_booking_system";
$port = 3307;

// Create connection using MySQLi
$conn = new mysqli($host, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set
$conn->set_charset("utf8mb4");
?>
