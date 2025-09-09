<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'db.php'; // PDO connection

// Handle form submit
if (isset($_POST['upload'])) {
    // Kunin muna yung user_id ng naka-login
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $user = $stmt->fetch();

    if ($user) {
        $title = $_POST['title'];
        $desc  = $_POST['description'];
        $ip    = $_POST['ip'];

        // I-save sa database
        $stmt = $pdo->prepare("INSERT INTO servers (user_id, title, description, ip) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user['id'], $title, $desc, $ip]);

        // Pagkatapos mag-upload, punta agad sa Upload Manager
        header("Location: upload_manager.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Server - DevCrafted</title>
    <link rel="stylesheet" href="upload.css">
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
                <li><a href="dashboard.php">Account</a></li>
            </ul>
        </nav>
    </header>

    <div class="upload-container">
        <h2>Upload Your Server</h2>
        <form action="serverupload.php" method="POST">
            <label for="title">Server Title</label>
            <input type="text" name="title" id="title" required>

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" required></textarea>

            <label for="ip">Server IP</label>
            <input type="text" name="ip" id="ip" required>

            <button type="submit" name="upload" class="btn">Upload Server</button>
        </form>
    </div>

    <script src="hamburger.js"></script>
</body>
</html>