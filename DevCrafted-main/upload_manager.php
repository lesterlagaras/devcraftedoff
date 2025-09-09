<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Kunin user info
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Kunin lahat ng servers ng user
$stmt = $pdo->prepare("SELECT id, title, description, ip, created_at FROM servers WHERE user_id = ?");
$stmt->execute([$user['id']]);
$servers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Kunin lahat ng plugins ng user
$stmt = $pdo->prepare("SELECT id, name, description, version, created_at FROM plugins WHERE user_id = ?");
$stmt->execute([$user['id']]);
$plugins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Manager - DevCrafted</title>
<link rel="stylesheet" href="upload_manager.css">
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

<!-- Hero Section -->
<section class="hero">
    <h1>Upload Manager</h1>
    <p>Manage all your uploaded servers and plugins here. Edit or delete anytime.</p>
</section>

<!-- Servers Table -->
<section class="featured">
    <h2>Your Uploaded Servers</h2>
    <div class="table-container">
        <table cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Server IP</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($servers): ?>
                    <?php foreach ($servers as $server): ?>
                        <tr>
                            <td data-label="Title"><?= htmlspecialchars($server['title']); ?></td>
                            <td data-label="Description"><?= htmlspecialchars($server['description']); ?></td>
                            <td data-label="Server IP"><?= htmlspecialchars($server['ip']); ?></td>
                            <td data-label="Uploaded At"><?= date("F j, Y g:i A", strtotime($server['created_at'])); ?></td>
                            <td data-label="Actions">
                                <a href="edit_server.php?id=<?= $server['id']; ?>" class="btn-action btn-edit">Edit</a>
                                <a href="delete_server.php?id=<?= $server['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No servers uploaded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Plugins Table -->
<section class="featured">
    <h2>Your Uploaded Plugins</h2>
    <div class="table-container">
        <table cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Version</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($plugins): ?>
                    <?php foreach ($plugins as $plugin): ?>
                        <tr>
                            <td data-label="Name"><?= htmlspecialchars($plugin['name']); ?></td>
                            <td data-label="Description"><?= htmlspecialchars($plugin['description']); ?></td>
                            <td data-label="Version"><?= htmlspecialchars($plugin['version']); ?></td>
                            <td data-label="Uploaded At"><?= date("F j, Y g:i A", strtotime($plugin['created_at'])); ?></td>
                            <td data-label="Actions">
                                <a href="edit_plugins.php?id=<?= $plugin['id']; ?>" class="btn-action btn-edit">Edit</a>
                                <a href="delete_plugins.php?id=<?= $plugin['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No plugins uploaded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>© 2025 DevCrafted | Crafted with ❤️ for the Minecraft community</p>
</footer>

<script src="hamburger.js"></script>
</body>
</html>