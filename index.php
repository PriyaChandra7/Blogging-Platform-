
<?php
require __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

// Show success message
if (isset($_GET['msg'])) {
    echo "<div class='alert alert-success mt-3' id='msgAlert'>" . htmlspecialchars($_GET['msg']) . "</div>";
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE title LIKE ? OR author LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
}

$posts = $stmt->fetchAll();
?>

<style>
/* Card hover effect */
.card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
}
</style>

<div class="container mt-5">
    <h2 class="mb-4 text-center">All Blog Posts</h2>

    <!-- Search Form -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by title or author..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            <button class="btn btn-dark" type="submit">Search</button>
        </div>
    </form>

    <div class="row">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <div class="col-md-4 mb-4">
                    <div class="card bg-secondary text-light h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($post['content'], 0, 120)) ?>...</p>
                            <p class="mt-auto"><small>By <?= htmlspecialchars($post['author']) ?> on <?= htmlspecialchars($post['created_at']) ?></small></p>
                            <div class="mt-2">
                                <a href="view.php?id=<?= $post['id'] ?>" class="btn btn-light btn-sm me-1">Read More</a>
                                <a href="update.php?id=<?= $post['id'] ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                                <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center mt-4">No posts found<?= $search ? " matching \"$search\"" : "" ?>.</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Auto-hide success message after 3 seconds
setTimeout(() => {
    const alert = document.getElementById('msgAlert');
    if (alert) alert.style.display = 'none';
}, 3000);
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>


