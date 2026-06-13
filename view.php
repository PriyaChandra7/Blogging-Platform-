<?php
require __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

// Get post ID from URL
if (!isset($_GET['id'])) {
    die("Error: No post ID provided.");
}
$id = (int) $_GET['id'];

// Fetch the post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Error: Post not found.");
}
?>

<div class="container mt-5">
    <div class="card bg-secondary text-light shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-3"><?= htmlspecialchars($post['title']) ?></h2>
            <p class="text-muted"><small>By <?= htmlspecialchars($post['author']) ?> on <?= htmlspecialchars($post['created_at']) ?></small></p>
            <hr class="border-light">
            <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
            <a href="index.php" class="btn btn-light mt-3">Back to Home</a>
            <a href="update.php?id=<?= $post['id'] ?>" class="btn btn-warning mt-3">Edit</a>
            <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger mt-3">Delete</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>

