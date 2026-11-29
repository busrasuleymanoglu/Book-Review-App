<?php
session_start();
include("includes/db_connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if ($password == $user['password'] || password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: books.php");
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookReviewTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #E9EAEC; font-family: 'Inter', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-container { background: #F5EFE7; padding: 40px; border-radius: 24px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); width: 400px; text-align: center; }
        h1 { font-size: 28px; font-weight: 600; color: #B08968; margin-bottom: 30px; }
        input { width: 100%; padding: 12px; margin-bottom: 16px; border: 1px solid #E0D6C8; border-radius: 8px; font-family: 'Inter', sans-serif; background: white; }
        button { width: 100%; padding: 12px; background: #B08968; color: white; border: none; border-radius: 30px; font-size: 14px; font-weight: 600; cursor: pointer; }
        button:hover { background: #9a7856; }
        .error { color: #c44; margin-bottom: 16px; font-size: 14px; }
        .register-link { margin-top: 20px; font-size: 13px; color: #7A7A7A; }
        .register-link a { color: #B08968; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>BookReviewTracker</h1>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="register-link">Don't have an account? <a href="register.php">Register</a></div>
    </div>
</body>
</html>