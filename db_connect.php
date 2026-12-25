<?php
// Start connection to MySQL database
$servername = "localhost";   // Usually localhost in XAMPP
$username = "root";          // Default XAMPP user
$password = "";              // Default XAMPP password is empty
$database = "SmartAgroHub";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection Failed: " . $conn->connect_error);
}
// echo "✅ Database Connected Successfully";  // Optional debug
?>