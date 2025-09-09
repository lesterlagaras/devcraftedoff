<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Kunin user info
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        // Set sessions para sa username at user_id
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['id']; // <- Ito ang kailangan para sa follow/unfollow

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DevCrafted - Login</title>
<link rel="stylesheet" href="login.css">
<link rel="icon" type="image/png" href="favicon.png">
</head>
<body>
<div class="auth-container">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;text-align:center; margin-bottom:10px;'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Create Account</a></p>
</div>
</body>
</html>