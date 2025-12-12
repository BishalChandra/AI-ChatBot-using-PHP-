<?php
// Database connection settings
$host = "localhost";      // Default MySQL host
$user = "root";           // Default MySQL username
$pass = "";               // Default MySQL password (leave blank)
$dbname = "ai_chatbot";   // Database name created earlier

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
  die("❌ Database connection failed: " . $conn->connect_error);
}
?>
