<?php
require __DIR__ . '/inc/db.php';

// 1. Get post ID from URL
if (!isset($_GET['id'])) {
    die("Error: No post ID provided.");
}
$id = (int) $_GET['id'];

// 2. Fetch post details
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Error: Post not found.");
}

// 3. Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];

    $sql = "UPDATE posts SET title = ?, content = ?, author = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$title, $content, $author, $id])) {
        header("Location: index.php?msg=Post updated successfully");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error updating post.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Edit Post</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($post['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($post['author']) ?>" required>
        </div>
        <button type="submit" class="btn btn-dark">Update Post</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
