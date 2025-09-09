<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("User ID missing.");
}

$user_id = intval($_GET['id']);

// Kunin username ng profile
$stmt = $pdo->prepare("SELECT username FROM users WHERE id=?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

if (!$profile) {
    die("User not found.");
}

// Kunin lahat ng followers
$stmt = $pdo->prepare("SELECT u.id, u.username 
                       FROM follows f 
                       JOIN users u ON f.follower_id = u.id 
                       WHERE f.following_id=?");
$stmt->execute([$user_id]);
$followers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['username']) ?>'s Followers - DevCrafted</title>

    <!-- ✅ Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WH5MT1YXHM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WH5MT1YXHM');
    </script>

    <link rel="stylesheet" href="followers_list.css">
    <link rel="stylesheet" href="hamburger.css">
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
                <li>
                    <a href="<?= isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">Account</a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Followers List Section -->
    <div class="profile-container">
        <h2><?= htmlspecialchars($profile['username']) ?>'s Followers</h2>
        <ul class="follow-list">
            <?php if ($followers): ?>
                <?php foreach ($followers as $f): ?>
                    <li>
                        <a href="user_profile.php?id=<?= $f['id'] ?>">
                            <?= htmlspecialchars($f['username']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="no-follow">No followers yet.</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <script src="hamburger.js"></script>
</body>
</html>