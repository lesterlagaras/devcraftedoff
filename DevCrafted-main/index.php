<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCrafted - Friendly Minecraft Plugins</title>

    <!-- ✅ Google Analytics tracking code -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WH5MT1YXHM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WH5MT1YXHM');
    </script>
    
    <link rel="stylesheet" href="style.css">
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
                
                <!-- Account Button -->
                <li>
                    <a href="<?php echo isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">
                        Account
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to DevCrafted</h1>
        <p>Helping developers and server owners with friendly, ready-to-use Minecraft plugins.</p>
        <a href="plugins.php" class="btn">Explore Plugins</a>
    </section>

    <!-- Featured Plugins Section -->
    <section class="featured">
        <h2>Featured Plugins</h2>
        <div class="plugin-grid">
            <!-- Plugin Card Example -->
            <div class="plugin-card">
                <h3>EconomyShopGUI</h3>
                <p>A simple and powerful shop GUI for your server.</p>
                <a href="plugins.php" class="btn">Download</a>
            </div>

            <div class="plugin-card">
                <h3>CratesPlus</h3>
                <p>Create custom crates with animations and rewards.</p>
                <a href="plugins.php" class="btn">Download</a>
            </div>

            <div class="plugin-card">
                <h3>CustomRanks</h3>
                <p>Easy-to-use rank system with permissions integration.</p>
                <a href="plugins.php" class="btn">Download</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <!-- JS -->
    <script src="hamburger.js"></script>
</body>
</html>