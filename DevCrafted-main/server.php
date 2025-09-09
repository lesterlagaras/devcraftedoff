<?php
session_start(); // Start session for account tracking
include 'db.php'; // PDO connection

// POST handling para sa server upload mula sa serverupload.php
if(isset($_POST['upload'])) {
    if(isset($_SESSION['username'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $ip = $_POST['ip'];
        $username = $_SESSION['username'];

        // Insert into DB
        $stmt = $pdo->prepare("INSERT INTO servers (username, title, description, ip, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$username, $title, $description, $ip]);

        // Redirect para makita agad sa list
        header("Location: server.php?success=1");
        exit();
    } else {
        echo "You must be logged in to upload a server.";
        exit();
    }
}

// Kunin lahat ng servers mula sa database
$stmt = $pdo->prepare("SELECT * FROM servers ORDER BY created_at DESC");
$stmt->execute();
$servers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCrafted - Minecraft Servers</title>

    <!-- ✅ Google Analytics tracking code -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WH5MT1YXHM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WH5MT1YXHM');
    </script>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="server.css">
    <link rel="stylesheet" href="hamburger.css">
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar">
            <div class="logo">DevCrafted</div>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="plugins.php">Plugins</a></li>
                <li><a href="server.php">Servers</a></li>
                <li><a href="models.php">Models</a></li>
                <li><a href="about.php">About</a></li>

                <!-- Account Button -->
                <li>
                    <a href="<?php echo isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">
                        Account
                    </a>
                </li>
            </ul>
            <div class="hamburger" id="hamburger">☰</div>
        </nav>

        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" id="searchBar" placeholder="Search servers...">
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Discover Minecraft Servers</h1>
        <p>Find the best servers or promote your own to the community.</p>
        <a href="serverupload.php" class="btn">Upload Your Server</a>
    </section>

    <!-- Success Message -->
    <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
    <?php endif; ?>

    <!-- Servers Section -->
    <section class="servers">
        <h2>Featured Servers</h2>
        <div class="server-grid">
            <?php if(count($servers) > 0): ?>
                <?php foreach($servers as $server): ?>
                    <div class="server-card">
                        <h3><?php echo htmlspecialchars($server['title']); ?></h3>
                        <p><?php echo htmlspecialchars($server['description']); ?></p>
                        <p><strong>IP:</strong> <?php echo htmlspecialchars($server['ip']); ?></p>
                        <button class="copy-ip-btn" data-ip="<?php echo htmlspecialchars($server['ip']); ?>">Copy IP</button>
                        <span class="copied-text" style="display:none; color:#4ade80; font-size:0.9rem; margin-top:5px;">Copied!</span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No servers uploaded yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <!-- JS -->
    <script src="hamburger.js"></script>
    <script src="server.js"></script>
    <script src="server-search.js"></script>
</body>
</html>