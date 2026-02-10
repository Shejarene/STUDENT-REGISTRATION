<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "Password@123";                // your MySQL root password (empty if none)
$dbname     = "student_registration";
           // MySQL new port

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Connection successful
echo "";
?>
