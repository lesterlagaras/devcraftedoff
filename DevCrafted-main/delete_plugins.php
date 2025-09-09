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

// Kunin plugin id
$plugin_id = $_GET['id'] ?? null;
if (!$plugin_id) {
    header("Location: upload_manager.php");
    exit();
}

// Kunin plugin file path bago idelete sa DB
$stmt = $pdo->prepare("SELECT file_path FROM plugins WHERE id = ? AND user_id = ?");
$stmt->execute([$plugin_id, $user['id']]);
$plugin = $stmt->fetch();

if ($plugin) {
    // Delete file from server
    if (file_exists($plugin['file_path'])) {
        unlink($plugin['file_path']);
    }

    // Delete record from database
    $stmt = $pdo->prepare("DELETE FROM plugins WHERE id = ? AND user_id = ?");
    $stmt->execute([$plugin_id, $user['id']]);
}

// Redirect pabalik sa upload manager
header("Location: upload_manager.php");
exit();
?>