<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = $_POST['content'];
    $excerpt = sanitize($_POST['excerpt']);
    $tags = sanitize($_POST['tags']);

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = uploadFile($_FILES['image']);
    }

    $stmt = $pdo->prepare("INSERT INTO blog_posts (title, content, excerpt, tags, image, status) VALUES (?, ?, ?, ?, ?, 'active')");
    $stmt->execute([$title, $content, $excerpt, $tags, $image]);
    $blog_id = $pdo->lastInsertId();

    // Multiple images
    if (isset($_FILES['gallery']) && !empty($_FILES['gallery']['name'][0])) {
        $files = $_FILES['gallery'];
        for ($i = 0; $i < count($files['name']); $i++) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i]
            ];
            $cloud_url = uploadFile($file);
            if ($cloud_url) {
                $pdo->prepare("INSERT INTO blog_images (blog_id, image_path) VALUES (?, ?)")->execute([$blog_id, $cloud_url]);
            }
        }
    }

    logActivity($pdo, "Added new blog post: $title");
    redirect('index.php');
}

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Add New Blog Post</h4>
    <a href="index.php" class="btn btn-light rounded-pill px-4">Back to List</a>
</div>

<div class="card border-0 shadow-sm p-4 text-dark">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-9">
                <div class="mb-3">
                    <label class="form-label fw-bold">Post Title</label>
                    <input type="text" name="title" class="form-control form-control-lg" placeholder="Enter title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Excerpt (Short Summary)</label>
                    <textarea name="excerpt" class="form-control" rows="2" placeholder="Brief summary of the post..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Content</label>
                    <textarea name="content" class="form-control" rows="15" id="editor" placeholder="Write your post content here..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Additional Gallery Images</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                    <div class="form-text">You can select multiple images to show within or at the end of your post.</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-4">
                    <label class="form-label fw-bold">Thumbnail Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Tags (Comma separated)</label>
                    <input type="text" name="tags" class="form-control" placeholder="AI, Web, UI">
                </div>
                <hr>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Publish Post</button>
                <a href="index.php" class="btn btn-light w-100 rounded-pill py-3 mt-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
