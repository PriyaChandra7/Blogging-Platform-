<?php
require __DIR__ . '/inc/db.php';

// 1. Check if ID is given
if (!isset($_GET['id'])) {
    die("Error: No post ID provided.");
}
$id = (int) $_GET['id'];

// 2. Delete the post
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
if ($stmt->execute([$id])) {
    header("Location: index.php?msg=Post deleted successfully");
    exit;
} else {
    echo "<div class='alert alert-danger'>Error deleting post.</div>";
}
?>
