<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "new_school";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Default admin credentials
$admin_username = "admin";
$admin_password = password_hash("admin123", PASSWORD_DEFAULT);

// Insert default admin
$sql = "INSERT INTO admin_users (username, password) VALUES ('$admin_username', '$admin_password')";

if ($conn->query($sql) === TRUE) {
    echo "Default admin created successfully.";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
