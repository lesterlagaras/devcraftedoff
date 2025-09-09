<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Kunin user_id ng naka-login
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$message = "";

// Handle plugin upload
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $version = trim($_POST['version']);

    if (!empty($_FILES['plugin_file']['name'])) {
        $targetDir = "uploads/plugins/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = basename($_FILES["plugin_file"]["name"]);
        $targetFile = $targetDir . $fileName;

        // Check extension
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if ($fileType !== "jar") {
            $message = "❌ Only .jar files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["plugin_file"]["tmp_name"], $targetFile)) {
                // Insert sa plugins table
                $stmt = $pdo->prepare("INSERT INTO plugins (name, description, version, file_path, user_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$name, $description, $version, $targetFile, $user['id']]);

                $message = "✅ Plugin uploaded successfully!";
            } else {
                $message = "❌ Failed to upload plugin file.";
            }
        }
    } else {
        $message = "❌ Please choose a plugin file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Plugin - DevCrafted</title>
    <link rel="stylesheet" href="upload_plugins.css">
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
                <li><a href="<?= isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">Account</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Upload Your Plugin</h1>
            <p>Share your Minecraft plugins with the community.</p>
        </div>
    </section>

    <!-- Upload Form -->
    <section class="upload-page">
        <?php if ($message): ?>
            <p class="message" style="color:<?= strpos($message,'✅')!==false?'#4ade80':'#ff4d4d'; ?>;">
                <?= $message; ?>
            </p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label for="name">Plugin Name:</label>
            <input type="text" name="name" id="name" required placeholder="Enter plugin name">

            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4" required placeholder="Enter description"></textarea>

            <label for="version">Version:</label>
            <input type="text" name="version" id="version" required placeholder="e.g. v1.0.0">

            <label for="plugin_file">Plugin File (.jar):</label>
            <input type="file" name="plugin_file" id="plugin_file" accept=".jar" required>

            <button type="submit" class="btn">Upload Plugin</button>
        </form>
    </section>

    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <script src="hamburger.js"></script>
</body>
</html>