<?php
include("conec2.php");  // use same DB file your dashboard uses

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['full_name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];

    // Correct table and columns
    $sql = "INSERT INTO contacts (name, email, phone, message)
            VALUES ('$name', '$email', '$phone', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Message sent successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>
