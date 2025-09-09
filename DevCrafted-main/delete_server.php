<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Check kung may ID na pinasa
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

// I-check kung pagmamay-ari niya talaga yung server
$stmt = $pdo->prepare("SELECT id FROM servers WHERE id = ? AND user_id = ?");
$stmt->execute([$server_id, $user['id']]);
$server = $stmt->fetch();

if (!$server) {
    header("Location: server.php");
    exit();
}

// Burahin yung server
$stmt = $pdo->prepare("DELETE FROM servers WHERE id = ? AND user_id = ?");
$stmt->execute([$server_id, $user['id']]);

// Redirect back with success message
header("Location: server.php?deleted=1");
exit();