<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to follow users.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $follower_id = $_SESSION['user_id']; 
    $following_id = intval($_POST['following_id']);

    if ($follower_id === $following_id) {
        die("You cannot follow yourself.");
    }

    // FOLLOW
    if (isset($_POST['follow'])) {
        $stmt = $pdo->prepare("INSERT INTO follows (follower_id, following_id) VALUES (?, ?)");
        $stmt->execute([$follower_id, $following_id]);
    }

    // UNFOLLOW
    if (isset($_POST['unfollow'])) {
        $stmt = $pdo->prepare("DELETE FROM follows WHERE follower_id=? AND following_id=?");
        $stmt->execute([$follower_id, $following_id]);
    }

    // Redirect pabalik sa profile
    header("Location: user_profile.php?id=" . $following_id);
    exit();
}
?>
