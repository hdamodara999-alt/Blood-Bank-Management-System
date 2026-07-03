<?php
// Database connection parameters
$host = "localhost";
$username = "root";
$password = "";
$dbname = "bloodbank";

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
