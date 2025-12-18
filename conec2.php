<?php
// conec2.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "new_school";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
// Optional: set charset
mysqli_set_charset($conn, "utf8mb4");
