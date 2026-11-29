<?php
session_start();
include("includes/db_connect.php");

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // Check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', 'user')";
        
        if ($conn->query($sql)) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BookReviewTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { background: #E9EAEC; font-family: 'Inter', sans-serif; display: flex; flex-direction: column; }
        
        .app-header { background: #EFE7DC; padding: 18px 36px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E0D6C8; flex-wrap: wrap; gap: 15px; }
        .logo { font-size: 20px; font-weight: 600; color: #B08968; }
        .nav-links { display: flex; gap: 28px; flex-wrap: wrap; }
        .nav-links a { font-size: 14px; font-weight: 500; color: #5C4A3A; text-decoration: none; transition: color 0.2s; }
        .nav-links a:hover { color: #B08968; }
        
        .content { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px 20px; }
        
        .register-container { background: #F5EFE7; padding: 40px; border-radius: 24px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); width: 100%; max-width: 400px; text-align: center; }
        h1 { font-size: 28px; font-weight: 600; color: #B08968; margin-bottom: 30px; }
        input { width: 100%; padding: 12px; margin-bottom: 16px; border: 1px solid #E0D6C8; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 14px; background: white; }
        button { width: 100%; padding: 12px; background: #B08968; color: white; border: none; border-radius: 30px; font-size: 14px; font-weight: 600; cursor: pointer; }
        button:hover { background: #9a7856; }
        .error { color: #c44; margin-bottom: 16px; font-size: 14px; }
        .success { color: #4a7c4e; margin-bottom: 16px; font-size: 14px; }
        .login-link { margin-top: 20px; font-size: 13px; color: #7A7A7A; }
        .login-link a { color: #B08968; text-decoration: none; }
        .app-footer { text-align: center; padding: 20px; font-size: 12px; color: #A0A0A0; background: #EFE7DC; border-top: 1px solid #E0D6C8; }
        
        @media (max-width: 768px) {
            .app-header { flex-direction: column; text-align: center; padding: 15px 20px; }
            .nav-links { justify-content: center; gap: 20px; }
            .register-container { padding: 30px 20px; margin: 0 20px; }
            h1 { font-size: 24px; }
        }
        
        @media (max-width: 480px) {
            .logo { font-size: 18px; }
            .nav-links a { font-size: 12px; }
            .register-container { padding: 25px 15px; }
            h1 { font-size: 22px; }
            input, button { padding: 10px; font-size: 13px; }
            .app-footer { font-size: 10px; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="app-header">
    <div class="logo">BookReviewTracker</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="books.php">Browse Books</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<div class="content">
    <div class="register-container">
        <h1>Create Account</h1>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</div>

<div class="app-footer">
    © 2026 BookReviewTracker — Your personal reading journey
</div>

</body>
</html>