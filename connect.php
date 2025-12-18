<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "new_school";  // Updated database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
