<?php
// /includes/db_connect.php
// Connects to the MySQL database and starts the PHP session.

// <<< CHANGE THESE CREDENTIALS >>>
$servername = "localhost";
$username = "root";       
$password = ""; // <<< USE YOUR MYSQL PASSWORD
$dbname = "edtech1_db";   // <<< ENSURE THIS DATABASE EXISTS
// <<< CHANGE THESE CREDENTIALS >>>

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Start the session if it hasn't been started already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
