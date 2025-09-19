<?php
$servername = "localhost:4306";
$username = "root"; // default username for XAMPP
$password = ""; // default password for XAMPP
$dbname = "5th_sem_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
