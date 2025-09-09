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

// Kunin lahat ng following
$stmt = $pdo->prepare("SELECT u.id, u.username 
                       FROM follows f 
                       JOIN users u ON f.following_id = u.id 
                       WHERE f.follower_id=?");
$stmt->execute([$user_id]);
$following = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['username']) ?>'s Following - DevCrafted</title>

    <!-- ✅ Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WH5MT1YXHM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WH5MT1YXHM');
    </script>

    <!-- CSS -->
    <link rel="stylesheet" href="following_list.css">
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
                    <a href="<?= isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">
                        Account
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Following List -->
    <div class="profile-container">
        <h2><?= htmlspecialchars($profile['username']) ?>'s Following</h2>
        <ul class="follow-list">
            <?php if ($following): ?>
                <?php foreach ($following as $f): ?>
                    <li>
                        <a href="user_profile.php?id=<?= $f['id'] ?>">
                            <?= htmlspecialchars($f['username']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="no-follow">This user is not following anyone yet.</li>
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
