<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $whatsapp_no = trim($_POST['whatsapp_no']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($full_name) && !empty($email) && !empty($whatsapp_no) && !empty($username) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            $error = "Username or Email already exists!";
        } else {
            $sql = "INSERT INTO users (full_name, email, whatsapp_no, username, password, role) 
                    VALUES ('$full_name', '$email', '$whatsapp_no', '$username', '$hashed_password', 'user')";
            if (mysqli_query($conn, $sql)) {
                $success = "Registration successful! <a href='login.php'>Click here to Login</a>";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Explore Galgamuwa</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; padding: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('assets/images/home_page.jpeg');
            background-size: cover; background-position: center; min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
        }
        @media (max-width: 768px) {
            body { background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('assets/images/home_page_mobile.jpeg'); background-size: cover; }
        }
        .card { background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); width: 100%; max-width: 420px; }
        h3 { margin-top: 0; color: #2c3e50; text-align: center; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.85rem; color: #444; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.9rem; }
        .btn { background: #27ae60; color: white; border: none; width: 100%; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn:hover { background: #219653; }
        .error { background: #fadbd8; color: #900c3f; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; }
        .link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #2c3e50; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="card">
    <h3>Create Account</h3>
    <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <?php if(!empty($success)) echo "<div class='success'>$success</div>"; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" required placeholder="John Doe">
        </div>
        <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="email" required placeholder="john@example.com">
        </div>
        <div class="form-group">
            <label>WhatsApp Number:</label>
            <input type="text" name="whatsapp_no" required placeholder="e.g. 0771234567">
        </div>
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" required placeholder="johndoe">
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
    <a href="login.php" class="link">Already have an account? Login here</a>
    <a href="index.php" class="link" style="color: #7f8c8d;">&larr; Back to Home</a>
</div>
</body>
</html>