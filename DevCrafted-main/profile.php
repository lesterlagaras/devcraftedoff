<?php
session_start();
include 'db.php'; // PDO connection

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Kunin ang current user info
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

// Process form submission
$success = '';
$error = '';
if(isset($_POST['update'])) {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    $new_password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Check password match if changing
    if($new_password !== '' && $new_password !== $confirm_password){
        $error = "Passwords do not match!";
    } else {
        // Update query
        if($new_password !== ''){
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password=? WHERE username=?");
            $stmt->execute([$new_username, $new_email, $hashed_password, $_SESSION['username']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=? WHERE username=?");
            $stmt->execute([$new_username, $new_email, $_SESSION['username']]);
        }

        $_SESSION['username'] = $new_username; // update session
        $success = "Profile updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - DevCrafted</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar">
            <div class="logo">DevCrafted</div>
            <div class="hamburger" id="hamburger">☰</div>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="plugins.php">Plugins</a></li>
                <li><a href="server.php">Servers</a></li>
                <li><a href="models.php">Models</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="dashboard.php">Account</a></li>
            </ul>
        </nav>
    </header>

    <div class="upload-container">
        <h2>Edit Your Profile</h2>
        <?php if($error): ?>
            <p style="color:#f87171; text-align:center; margin-bottom:1rem;"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p style="color:#4ade80; text-align:center; margin-bottom:1rem;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label for="email">Email</label>
            <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label for="password">New Password</label>
            <input type="password" name="password" id="password" placeholder="Leave blank to keep current">

            <label for="confirm_password">Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Leave blank to keep current">

            <button type="submit" name="update" class="btn">Update Profile</button>
        </form>
    </div>

    <script src="hamburger.js"></script>
</body>
</html>