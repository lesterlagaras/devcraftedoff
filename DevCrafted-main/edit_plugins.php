<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Kunin user info
$stmt = $pdo->prepare("SELECT id, username FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Kunin plugin id
$plugin_id = $_GET['id'] ?? null;
if (!$plugin_id) {
    header("Location: upload_manager.php");
    exit();
}

// Kunin plugin data
$stmt = $pdo->prepare("SELECT * FROM plugins WHERE id = ? AND user_id = ?");
$stmt->execute([$plugin_id, $user['id']]);
$plugin = $stmt->fetch();

if (!$plugin) {
    header("Location: upload_manager.php");
    exit();
}

$message = "";

// Handle edit form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $version = trim($_POST['version']);
    $file_path = $plugin['file_path'];

    // Check if a new file is uploaded
    if (!empty($_FILES['plugin_file']['name'])) {
        $targetDir = "uploads/plugins/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = basename($_FILES["plugin_file"]["name"]);
        $targetFile = $targetDir . $fileName;

        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if ($fileType !== "jar") {
            $message = "❌ Only .jar files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["plugin_file"]["tmp_name"], $targetFile)) {
                $file_path = $targetFile;
            } else {
                $message = "❌ Failed to upload file.";
            }
        }
    }

    // Update plugin info
    if (!$message) {
        $stmt = $pdo->prepare("UPDATE plugins SET name = ?, description = ?, version = ?, file_path = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$name, $description, $version, $file_path, $plugin_id, $user['id']]);
        $message = "✅ Plugin updated successfully!";
        // Refresh plugin data
        $stmt = $pdo->prepare("SELECT * FROM plugins WHERE id = ? AND user_id = ?");
        $stmt->execute([$plugin_id, $user['id']]);
        $plugin = $stmt->fetch();
    }
}

// Kunin lahat ng versions ng plugin na ito
$stmt = $pdo->prepare("SELECT * FROM plugins WHERE name = ? AND user_id = ? ORDER BY created_at DESC");
$stmt->execute([$plugin['name'], $user['id']]);
$versions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Plugin - DevCrafted</title>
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
    <h1>Edit Plugin: <?= htmlspecialchars($plugin['name']); ?></h1>
    <p>Edit name, description, version, or upload a new file.</p>
</section>

<!-- Edit Plugin Form -->
<section class="upload-page">
<?php if ($message): ?>
<p class="message" style="color:<?= strpos($message,'✅')!==false?'#4ade80':'#ff4d4d'; ?>; font-weight:bold;"><?= $message; ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label for="name">Plugin Name:</label>
    <input type="text" name="name" id="name" required value="<?= htmlspecialchars($plugin['name']); ?>">

    <label for="description">Description:</label>
    <textarea name="description" id="description" rows="4" required><?= htmlspecialchars($plugin['description']); ?></textarea>

    <label for="version">Version:</label>
    <input type="text" name="version" id="version" required value="<?= htmlspecialchars($plugin['version']); ?>">

    <label for="plugin_file">Plugin File (.jar):</label>
    <input type="file" name="plugin_file" id="plugin_file" accept=".jar">

    <button type="submit" class="btn">Update Plugin</button>
</form>
</section>

<!-- Existing Versions -->
<section class="featured">
<h2>Existing Versions</h2>
<div class="plugin-grid">
<?php if ($versions): ?>
    <?php foreach ($versions as $v): ?>
    <div class="plugin-card">
        <h3><?= htmlspecialchars($v['name']); ?> - <?= htmlspecialchars($v['version']); ?></h3>
        <p><?= htmlspecialchars($v['description']); ?></p>
        <a href="<?= htmlspecialchars($v['file_path']); ?>" download class="btn">Download</a>
        <p class="plugin-meta">Uploaded: <?= date("F j, Y g:i A", strtotime($v['created_at'])); ?></p>
    </div>
    <?php endforeach; ?>
<?php else: ?>
<p>No versions uploaded yet.</p>
<?php endif; ?>
</div>
</section>

<footer>
<p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
</footer>

<script src="hamburger.js"></script>
</body>
</html>