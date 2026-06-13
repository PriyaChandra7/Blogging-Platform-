<?php
// create.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'] ?: 'Admin'; // default to Admin if empty
    $content = $_POST['content'];

    // Generate slug from title (URL-friendly)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    // Handle optional image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imagePath = 'uploads/' . uniqid() . '.' . $ext;
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    // Insert into database including slug
    $stmt = $pdo->prepare("INSERT INTO posts (title, content, author, image, slug) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $content, $author, $imagePath, $slug])) {
        header("Location: index.php?msg=Post created successfully");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error creating post.</div>";
    }
}
?>

<div class="row">
  <div class="col-md-8 offset-md-2">
    <h2 class="mb-3">Create a New Post</h2>

    <form id="createPostForm" method="post" enctype="multipart/form-data" novalidate>
      <div class="mb-3">
        <label for="title" class="form-label">Title <small class="text-muted">(min 3 chars)</small></label>
        <input type="text" name="title" id="title" class="form-control" required minlength="3">
      </div>

      <div class="mb-3">
        <label for="author" class="form-label">Author</label>
        <input type="text" name="author" id="author" class="form-control" placeholder="Admin">
      </div>

      <div class="mb-3">
        <label for="content" class="form-label">Content <small class="text-muted">(min 20 chars)</small></label>
        <textarea name="content" id="content" class="form-control" rows="8" required minlength="20"></textarea>
        <div id="charCount" class="form-text">0 characters</div>
      </div>

      <div class="mb-3">
        <label for="image" class="form-label">Featured image (optional)</label>
        <input type="file" name="image" id="image" accept="image/*" class="form-control">
        <img id="preview" src="" alt="preview" class="img-fluid mt-2" style="display:none; max-height:180px;">
      </div>

      <button type="submit" class="btn btn-primary">Publish</button>
      <a href="index.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
  </div>
</div>

<script>
// Character count
const contentEl = document.getElementById('content');
const charCount = document.getElementById('charCount');
contentEl.addEventListener('input', () => {
  charCount.textContent = contentEl.value.length + ' characters';
});

// Image preview
const imageInput = document.getElementById('image');
const preview = document.getElementById('preview');
imageInput.addEventListener('change', () => {
  const file = imageInput.files[0];
  if (!file) { preview.style.display = 'none'; preview.src = ''; return; }
  const url = URL.createObjectURL(file);
  preview.src = url;
  preview.style.display = 'block';
});
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
