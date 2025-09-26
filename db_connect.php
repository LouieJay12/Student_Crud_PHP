<?php
$servername = "localhost";
$username = "root";  // change if you use another user
$password = "smartcanteen";  // use your MySQL root password
$dbname = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
