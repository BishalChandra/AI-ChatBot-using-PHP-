<?php
$host = "localhost"; 
$user = "root";       
$pass = "";           
$dbname = "ai_chatbot";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
  die(" Connection failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
  echo " Database '$dbname' created or already exists.<br>";
} else {
  die(" Error creating database: " . $conn->error);
}

$conn->select_db($dbname);

$sql_users = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_users) === TRUE) {
  echo " Table 'users' ready.<br>";
} else {
  die(" Error creating users table: " . $conn->error);
}

$sql_messages = "CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  role ENUM('user', 'assistant') NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql_messages) === TRUE) {
  echo " Table 'messages' ready.<br>";
} else {
  die(" Error creating messages table: " . $conn->error);
}

echo "<br>🎉 Setup complete! You can now delete this file.";
$conn->close();
?>
