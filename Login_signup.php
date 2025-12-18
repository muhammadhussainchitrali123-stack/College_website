<?php
session_start();
include("db_connect.php");

// ===================== SIGNUP =====================
if (isset($_POST['signup'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm = mysqli_real_escape_string($conn, $_POST['confirm']);

    if ($password !== $confirm) {
        $signup_error = "Passwords do not match!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
     $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (!$check) {
    die("SQL ERROR: " . mysqli_error($conn));
}
        if (mysqli_num_rows($check) > 0) {
            $signup_error = "Email already exists!";
        } else {
            mysqli_query($conn, "INSERT INTO users(email, password) VALUES('$email', '$hashed')");
            $signup_success = "Account created successfully!";
        }
    }
}

// ===================== LOGIN =====================
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (!$query) {
    die("SQL ERROR: " . mysqli_error($conn));
}


    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['email'];
            header("Location: dashboard.php");
            exit;
        } else {
            $login_error = "Invalid password!";
        }
    } else {
        $login_error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Login Modal -->
<div class="modal fade" id="LoginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Login to GHSS</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <?php if (!empty($login_error)) echo "<div class='alert alert-danger'>$login_error</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100" name="login">Login</button>
            </form>
        </div>
    </div></div>
</div>

<!-- Signup Modal -->
<div class="modal fade" id="SignUpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">SignUp with GHSS</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            <?php
            if (!empty($signup_error)) echo "<div class='alert alert-danger'>$signup_error</div>";
            if (!empty($signup_success)) echo "<div class='alert alert-success'>$signup_success</div>";
            ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100" name="signup">Create Account</button>
            </form>

        </div>
    </div></div>
</div>

<!-- Buttons to Open Modals -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

