<?php
// auth.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php"); // adjust path if needed
    exit;
}
// Optional: make $user available
$user = $_SESSION['user'];
