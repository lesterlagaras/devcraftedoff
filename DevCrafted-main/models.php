<?php
session_start(); // ✅ Start session for account tracking
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCrafted - Minecraft Models</title>

    <!-- ✅ Google Analytics tracking code -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WH5MT1YXHM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WH5MT1YXHM');
    </script>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="models.css">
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
            <input type="text" id="searchBar" placeholder="Search models...">
        </div>
    </header>

    <!-- Models Section -->
    <section class="models">
        <h2>Available Models</h2>
        <div class="model-grid">

            <!-- Model Card Examples -->
            <div class="model-card">
                <img src="image/Thunderbolt.png" alt="Thunderbolt Model" class="model-img">
                <h3>Thunder Bolt</h3>
                <p>Animated Weapons & Tools Set for Minecraft using ItemsAdder.</p>
                <a href="models/Thunderbolt_Set.zip" download class="btn">Download</a>
            </div>

            <div class="model-card">
                <img src="image/saintpatricks.png" alt="Saint Patricks Model" class="model-img">
                <h3>Saint Patricks</h3>
                <p>Animated Weapons & Tools Set for Minecraft using ItemsAdder.</p>
                <a href="models/Saint Patricks 2024 Animated Weapons & Tools Set.zip" download class="btn">Download</a>
            </div>

            <div class="model-card">
                <img src="image/japaneselegends.png" alt="Japanese Legends Model" class="model-img">
                <h3>Japanese Legends Pack</h3>
                <p>Kappa Hat, Kappa Shell, Kappa Meal, etc.</p>
                <a href="models/japanese_legends_full.zip" download class="btn">Download</a>
            </div>

            <div class="model-card">
                <img src="image/conquerorlegacypack.png" alt="Conqueror Legacy Model" class="model-img">
                <h3>Conqueror Legacy Pack 64x</h3>
                <p>Animated Weapons & Tools Set for Minecraft using ItemsAdder.</p>
                <a href="models/ConquererModelBy_MAK.zip" download class="btn">Download</a>
            </div>

            <!-- Add more models here -->
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <!-- JS -->
    <script src="hamburger.js"></script>
    <script src="models-search.js"></script>
</body>
</html>