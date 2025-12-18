
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Optional: store user name/email
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #0d8109; /* green */
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .welcome-box {
            background: rgba(0, 0, 0, 0.3);
            padding: 40px 60px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }
        h2 { margin-bottom: 20px; font-size: 2em; }
    </style>
    <script>
        // Redirect to home page after 2 seconds (2000 ms)
        setTimeout(function() {
            window.location.href = 'index.php'; // replace with your home page
        }, 2000);
    </script>
</head>
<body>
    <div class="welcome-box">
        <h2>Welcome, <?php echo htmlspecialchars($user); ?>!</h2>
        <p>You are most welcome to GHSS...</p>
    </div>
</body>
</html>





