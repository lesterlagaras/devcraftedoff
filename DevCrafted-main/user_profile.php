<?php
session_start();
include 'db.php'; // Database connection

if (!isset($_GET['id'])) {
    echo "Invalid user ID.";
    exit();
}

$user_id = intval($_GET['id']);

// Kunin user info
$stmt = $pdo->prepare("SELECT id, username FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "User not found.";
    exit();
}

// Count followers
$stmt_followers = $pdo->prepare("SELECT COUNT(*) as total FROM follows WHERE following_id=?");
$stmt_followers->execute([$user_id]);
$followers_count = $stmt_followers->fetch()['total'];

// Count following
$stmt_following = $pdo->prepare("SELECT COUNT(*) as total FROM follows WHERE follower_id=?");
$stmt_following->execute([$user_id]);
$following_count = $stmt_following->fetch()['total'];

// Kunin plugins ng user
$stmt_plugins = $pdo->prepare("SELECT * FROM plugins WHERE user_id=? ORDER BY created_at DESC");
$stmt_plugins->execute([$user_id]);
$plugins = $stmt_plugins->fetchAll(PDO::FETCH_ASSOC);

// Check follow status
$is_following = false;
$show_follow_button = false;
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_id'] != $user_id) {
        $show_follow_button = true;
        $stmt_check = $pdo->prepare("SELECT * FROM follows WHERE follower_id=? AND following_id=?");
        $stmt_check->execute([$_SESSION['user_id'], $user_id]);
        $is_following = $stmt_check->fetch() ? true : false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user['username']); ?> - DevCrafted</title>
    <link rel="stylesheet" href="user_profile.css">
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

    <!-- Profile Section -->
    <div class="profile-container">
        <h2><?= htmlspecialchars($user['username']); ?>'s Profile</h2>
        
        <!-- Followers / Following (clickable links) -->
        <p class="stats">
            <a href="followers_list.php?id=<?= $user_id; ?>" class="stat-link">
                Followers: <?= $followers_count; ?>
            </a> | 
            <a href="following_list.php?id=<?= $user_id; ?>" class="stat-link">
                Following: <?= $following_count; ?>
            </a>
        </p>

        <!-- Follow / Unfollow Button -->
        <?php if ($show_follow_button): ?>
            <form action="follow_action.php" method="POST" style="margin-top:10px;">
                <input type="hidden" name="following_id" value="<?= $user_id; ?>">
                <button type="submit" name="<?= $is_following ? 'unfollow' : 'follow'; ?>" class="follow-btn">
                    <?= $is_following ? 'Unfollow' : 'Follow'; ?>
                </button>
            </form>
        <?php endif; ?>

        <!-- User Plugins -->
        <h3>Uploaded Plugins</h3>
        <?php if ($plugins): ?>
            <div class="plugin-grid">
                <?php foreach ($plugins as $plugin): ?>
                    <div class="plugin-card">
                        <h4><?= htmlspecialchars($plugin['name']); ?></h4>
                        <p><?= htmlspecialchars($plugin['description']); ?></p>
                        <a href="<?= htmlspecialchars($plugin['file_path']); ?>" download class="btn">Download</a>
                        <p class="plugin-meta">
                            Version: <?= htmlspecialchars($plugin['version']); ?> | 
                            Uploaded: <?= date("F j, Y", strtotime($plugin['created_at'])); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>This user hasn't uploaded any plugins yet.</p>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <script src="hamburger.js"></script>
</body>
</html>
