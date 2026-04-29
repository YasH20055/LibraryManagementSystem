<?php
// db.php
// This file creates a connection to the MySQL database.
$host = 'localhost';
$dbname = 'library_db';
$username = 'yash';
$password = 'Yash@1234!'; // Updated password as specified

// Create a new MySQLi connection object.
$conn = new mysqli($host, $username, $password, $dbname);

// If the connection fails, show a friendly error.
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
