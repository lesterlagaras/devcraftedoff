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
        $targetDir = "plugins/";
        $fileName = basename($_FILES["plugin_file"]["name"]);
        $targetFile = $targetDir . $fileName;

        // Check extension
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if ($fileType !== "jar") {
            $message = "❌ Only .jar files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["plugin_file"]["tmp_name"], $targetFile)) {
                // Insert sa plugins table
                $stmt = $pdo->prepare("INSERT INTO plugins (name, description, file_path, user_id) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $description, $targetFile, $user['id']]);

                $plugin_id = $pdo->lastInsertId();

                // Optional: Insert version sa plugin_versions table kung meron
                $stmt = $pdo->prepare("INSERT INTO plugin_versions (plugin_id, version, file_path) VALUES (?, ?, ?)");
                $stmt->execute([$plugin_id, $version, $targetFile]);

                $message = "✅ Plugin uploaded successfully!";
            } else {
                $message = "❌ Failed to upload plugin file.";
            }
        }
    } else {
        $message = "❌ Please choose a plugin file.";
    }
}

// Kunin lahat ng plugins ng user
$stmt = $pdo->prepare("SELECT * FROM plugins WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$plugins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plugins - DevCrafted</title>
    <link rel="stylesheet" href="plugins.css">
    <link rel="stylesheet" href="hamburger.css">
    <link rel="stylesheet" href="upload_plugin.css">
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
                <li><a href="plugins.php" class="active">Plugins</a></li>
                <li><a href="server.php">Servers</a></li>
                <li><a href="models.php">Models</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="<?= isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">Account</a></li>
            </ul>
        </nav>
    </header>

    <section class="upload-page">
        <h1>Upload Plugin</h1>
        <?php if ($message): ?>
            <p class="message"><?= $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label for="name">Plugin Name:</label>
            <input type="text" name="name" id="name" required>

            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4" required></textarea>

            <label for="version">Version:</label>
            <input type="text" name="version" id="version" placeholder="e.g. v1.0.0" required>

            <label for="plugin_file">Plugin File (.jar):</label>
            <input type="file" name="plugin_file" id="plugin_file" accept=".jar" required>

            <button type="submit">Upload Plugin</button>
        </form>
    </section>

    <section class="featured">
        <h2>Your Uploaded Plugins</h2>
        <?php if ($plugins): ?>
            <div class="plugin-grid">
                <?php foreach ($plugins as $plugin): ?>
                    <div class="plugin-card">
                        <h3><?= htmlspecialchars($plugin['name']); ?></h3>
                        <p><?= htmlspecialchars($plugin['description']); ?></p>
                        <div class="plugin-actions">
                            <a href="<?= htmlspecialchars($plugin['file_path']); ?>" download class="btn">Download</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No plugins uploaded yet.</p>
        <?php endif; ?>
    </section>

    <footer>
        <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
    </footer>

    <script src="hamburger.js"></script>
</body>
</html>