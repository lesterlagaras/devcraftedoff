<?php
session_start();
include 'db.php';

// Kunin lahat ng plugins mula sa database (lahat ng users)
$stmt = $pdo->prepare("
    SELECT p.id, p.name, p.description, p.version, p.file_path, p.created_at, u.username, u.id AS user_id
    FROM plugins p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
");
$stmt->execute();
$plugins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCrafted | Plugins</title>
    <link rel="stylesheet" href="plugins.css">
    <link rel="stylesheet" href="hamburger.css">
    <link rel="icon" type="image/png" href="favicon.png">
    <style>
        /* Style para sa uploader name */
        .uploader-name {
            color: #4ade80; /* green accent */
            font-weight: bold;
            text-decoration: none; /* para hindi mukhang link */
            cursor: pointer;
        }
        .uploader-name:hover {
            text-decoration: underline; /* optional hover effect */
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar">
            <div class="logo">DevCrafted</div>
            <div class="hamburger" id="hamburger">☰</div>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="plugins.php" class="active">Plugins</a></li>
                <li><a href="server.php">Servers</a></li>
                <li><a href="models.php">Models</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="<?= isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">Account</a></li>
            </ul>
        </nav>

        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" id="searchBar" placeholder="Search plugins...">
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Discover Plugins</h1>
        <p>Browse and download plugins uploaded by our community.</p>
    </section>

    <!-- Plugins Section -->
    <section class="featured">
        <div class="plugin-grid" id="pluginGrid">
            <?php if ($plugins): ?>
                <?php foreach ($plugins as $plugin): ?>
                    <div class="plugin-card">
                        <h3><?= htmlspecialchars($plugin['name']); ?></h3>
                        <p><?= htmlspecialchars($plugin['description']); ?></p>
                        <p><strong>Uploader:</strong>
                            <a href="user_profile.php?id=<?= $plugin['user_id']; ?>" class="uploader-name">
                                <?= htmlspecialchars($plugin['username']); ?>
                            </a>
                        </p>
                        <div class="plugin-actions">
                            <a href="<?= htmlspecialchars($plugin['file_path']); ?>" download class="btn">Download</a>
                        </div>
                        <p class="plugin-meta">
                            Version: <?= htmlspecialchars($plugin['version']); ?> | 
                            Uploaded: <?= date("F j, Y", strtotime($plugin['created_at'])); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No plugins uploaded yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <!-- Scripts -->
    <script src="hamburger.js"></script>
    <script src="search_plugins.js"></script>
</body>
</html>