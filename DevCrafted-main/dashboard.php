<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php'; // PDO connection ($pdo)

// Kunin user info
$stmt = $pdo->prepare("SELECT id, username, email, created_at FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Count total plugins uploaded by this user
$stmt = $pdo->prepare("SELECT COUNT(*) as total_plugins FROM plugins WHERE user_id = ?");
$stmt->execute([$user['id']]);
$total_plugins = $stmt->fetch()['total_plugins'];

// Count total registered users (active users)
$stmt = $pdo->prepare("SELECT COUNT(*) as active_users FROM users");
$stmt->execute();
$active_users = $stmt->fetch()['active_users'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DevCrafted - Dashboard</title>
<link rel="stylesheet" href="dashboard.css">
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
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-container">
        <!-- User Info Card -->
        <div class="user-info-card">
            <h2>Welcome, <?= htmlspecialchars($user['username']); ?>!</h2>
            <p>Email: <?= htmlspecialchars($user['email']); ?></p>
            <p>Member since: <?= date("F j, Y", strtotime($user['created_at'])); ?></p>
        </div>

        <!-- Quick Links -->
        <div class="quick-links">
            <a href="plugins.php" class="btn">View Plugins</a>
            <a href="serverupload.php" class="btn">Upload Server</a>
            <a href="upload_plugins.php" class="btn">Upload Plugin</a>
            <a href="upload_manager.php" class="btn">Upload Manager</a>
            <a href="user_profile.php?id=<?= $user['id']; ?>" class="btn">Profile</a>
            <a href="profile.php" class="btn">Edit Profile</a>
        </div>

        <!-- Site Stats -->
        <div class="site-stats">
            <div class="stat-card">
                <h3>Total Plugins</h3>
                <p><?= $total_plugins; ?></p>
            </div>
            <div class="stat-card">
                <h3>Active Users</h3>
                <p><?= $active_users; ?></p>
            </div>
            <div class="stat-card">
                <h3>Recent Activity</h3>
                <p>Last login: Today</p>
            </div>
        </div>

        <!-- Notifications -->
        <div class="notifications">
            <p>No new notifications.</p>
        </div>
    </div>

    <script src="hamburger.js"></script>
</body>
</html>