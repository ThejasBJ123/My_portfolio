<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Gallery Image Deletion
if (isset($_GET['delete_image'])) {
    $img_id = (int)$_GET['delete_image'];
    $stmt = $pdo->prepare("SELECT image_path FROM blog_images WHERE id = ? AND blog_id = ?");
    $stmt->execute([$img_id, $id]);
    $img = $stmt->fetch();
    if ($img) {
        // Only attempt unlink if it's a local path
        if (!filter_var($img['image_path'], FILTER_VALIDATE_URL)) {
            @unlink('../../uploads/blog/' . $img['image_path']);
        }
        $pdo->prepare("DELETE FROM blog_images WHERE id = ?")->execute([$img_id]);
    }
    redirect("edit.php?id=$id");
}

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = $_POST['content'];
    $excerpt = sanitize($_POST['excerpt']);
    $tags = sanitize($_POST['tags']);

    $image = $post['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = uploadFile($_FILES['image']);
    }

    $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, content = ?, excerpt = ?, tags = ?, image = ? WHERE id = ?");
    $stmt->execute([$title, $content, $excerpt, $tags, $image, $id]);

    // Handle Extra Gallery Images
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
                $pdo->prepare("INSERT INTO blog_images (blog_id, image_path) VALUES (?, ?)")->execute([$id, $cloud_url]);
            }
        }
    }

    logActivity($pdo, "Updated blog post: $title");
    redirect('index.php');
}

// Fetch Gallery Images
$gallery = $pdo->prepare("SELECT * FROM blog_images WHERE blog_id = ?");
$gallery->execute([$id]);
$images = $gallery->fetchAll();

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Edit Blog Post</h4>
    <a href="index.php" class="btn btn-light rounded-pill px-4">Back to List</a>
</div>

<div class="card border-0 shadow-sm p-4 text-dark">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-9">
                <div class="mb-3">
                    <label class="form-label fw-bold">Post Title</label>
                    <input type="text" name="title" class="form-control form-control-lg" value="<?php echo $post['title']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Excerpt (Short Summary)</label>
                    <textarea name="excerpt" class="form-control" rows="2"><?php echo $post['excerpt']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Content</label>
                    <textarea name="content" class="form-control" rows="15" id="editor"><?php echo $post['content']; ?></textarea>
                </div>
                <div class="mb-3 text-dark">
                    <label class="form-label fw-bold">Gallery Images (Add More)</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                    
                    <div class="row mt-4 g-3">
                        <?php foreach($images as $img): ?>
                        <div class="col-md-3">
                            <div class="position-relative">
                                <img src="<?php echo get_image_url($img['image_path']); ?>" class="img-fluid rounded border shadow-sm" style="height: 120px; width: 100%; object-fit: cover;">
                                <a href="?id=<?php echo $id; ?>&delete_image=<?php echo $img['id']; ?>" 
                                   class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" 
                                   onclick="return confirm('Remove this image?')">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-4">
                    <label class="form-label fw-bold">Current Thumbnail</label>
                    <?php if($post['image']): ?>
                        <div class="mb-2">
                            <img src="<?php echo get_image_url($post['image']); ?>" class="img-fluid rounded border shadow-sm">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Leave empty to keep current image.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Tags (Comma separated)</label>
                    <input type="text" name="tags" class="form-control" value="<?php echo $post['tags']; ?>">
                </div>
                <hr>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Update Post</button>
                <a href="index.php" class="btn btn-light w-100 rounded-pill py-3 mt-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
