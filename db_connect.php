<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "laptopmania";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8 to support special characters
$conn->set_charset("utf8mb4");
?>