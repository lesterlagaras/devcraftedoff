<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Kunin server na ia-edit
if (!isset($_GET['id'])) {
    header("Location: server.php");
    exit();
}

$server_id = $_GET['id'];

// Kunin user_id ng naka-login
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Kunin details ng server na pagmamay-ari ng user
$stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ? AND user_id = ?");
$stmt->execute([$server_id, $user['id']]);
$server = $stmt->fetch();

if (!$server) {
    header("Location: server.php");
    exit();
}

// Kung may POST request (pag-save ng edits)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $ip = $_POST['ip'] ?? '';

    $stmt = $pdo->prepare("UPDATE servers SET title = ?, description = ?, ip = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $description, $ip, $server_id, $user['id']]);

    header("Location: server.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Server - DevCrafted</title>

    <link rel="stylesheet" href="edit_server.css">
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
                    <a href="<?php echo isset($_SESSION['username']) ? 'dashboard.php' : 'register.php'; ?>">
                        Account
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Edit Server</h1>
        <p>Update your server details below.</p>
    </section>

    <!-- Edit Form -->
    <section>
        <div class="form-container">
            <form method="POST">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($server['title']); ?>" required>

                <label for="description">Description</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($server['description']); ?></textarea>

                <label for="ip">Server IP</label>
                <input type="text" id="ip" name="ip" value="<?= htmlspecialchars($server['ip']); ?>" required>

                <button type="submit" class="btn-edit">Save Changes</button>
                <a href="delete_server.php?id=<?= $server['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this server?')">Delete Server</a>
            </form>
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