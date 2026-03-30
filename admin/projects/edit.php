<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Gallery Image Deletion
if (isset($_GET['delete_image'])) {
    $img_id = (int)$_GET['delete_image'];
    $stmt = $pdo->prepare("SELECT image_path FROM project_gallery WHERE id = ? AND project_id = ?");
    $stmt->execute([$img_id, $id]);
    $img = $stmt->fetch();
    if ($img) {
        if (!filter_var($img['image_path'], FILTER_VALIDATE_URL)) {
            @unlink('../../uploads/' . $img['image_path']);
        }
        $pdo->prepare("DELETE FROM project_gallery WHERE id = ?")->execute([$img_id]);
    }
    redirect("edit.php?id=$id");
}

$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $category = sanitize($_POST['category']);
    $description = $_POST['description'];
    $tech_stack = sanitize($_POST['tech_stack']);
    $live_demo = sanitize($_POST['live_demo']);
    $github_link = sanitize($_POST['github_link']);
    $youtube_link = sanitize($_POST['youtube_link']);
    $project_date = sanitize($_POST['project_date']);
    $featured = isset($_POST['featured']) ? 1 : 0;

    $main_image = $project['main_image'];
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] == 0) {
        $main_image = uploadFile($_FILES['main_image']);
    }

    $stmt = $pdo->prepare("UPDATE projects SET title = ?, category = ?, description = ?, tech_stack = ?, project_date = ?, live_demo = ?, github_link = ?, youtube_link = ?, featured = ?, main_image = ? WHERE id = ?");
    $stmt->execute([$title, $category, $description, $tech_stack, $project_date, $live_demo, $github_link, $youtube_link, $featured, $main_image, $id]);

    // Handle Extra Gallery Images
    if (isset($_FILES['project_gallery']) && !empty($_FILES['project_gallery']['name'][0])) {
        $files = $_FILES['project_gallery'];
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
                $pdo->prepare("INSERT INTO project_gallery (project_id, image_path) VALUES (?, ?)")->execute([$id, $cloud_url]);
            }
        }
    }

    logActivity($pdo, "Updated project: $title");
    redirect('index.php');
}

// Fetch Gallery Images
$gallery = $pdo->prepare("SELECT * FROM project_images WHERE project_id = ?");
$gallery->execute([$id]);
$images = $gallery->fetchAll();

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Edit Project</h4>
    <a href="index.php" class="btn btn-light rounded-pill px-4">Back to List</a>
</div>

<div class="card border-0 shadow-sm p-4 text-dark">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Project Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo $project['title']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="12"><?php echo $project['description']; ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Gallery Images (Add More)</label>
                    <input type="file" name="project_gallery[]" class="form-control" multiple>
                    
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
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" class="form-control">
                        <?php 
                        $cats = ['Web Development', 'App Development', 'UI/UX Design', 'AI Solutions', '3D Animation'];
                        foreach($cats as $cat): ?>
                            <option <?php echo $project['category'] == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Current Main Image</label>
                    <?php if($project['main_image']): ?>
                        <div class="mb-2">
                            <img src="<?php echo get_image_url($project['main_image']); ?>" class="img-fluid rounded border shadow-sm" style="max-height: 200px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="main_image" class="form-control">
                    <small class="text-muted">Leave empty to keep current image.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Project Date</label>
                    <input type="date" name="project_date" class="form-control" value="<?php echo $project['project_date']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tech Stack</label>
                    <input type="text" name="tech_stack" class="form-control" value="<?php echo $project['tech_stack']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">YouTube URL</label>
                    <input type="url" name="youtube_link" class="form-control" value="<?php echo $project['youtube_link']; ?>" placeholder="https://youtube.com/...">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Live Demo URL</label>
                    <input type="url" name="live_demo" class="form-control" value="<?php echo $project['live_demo']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">GitHub URL</label>
                    <input type="url" name="github_link" class="form-control" value="<?php echo $project['github_link']; ?>">
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="featured" id="featured" <?php echo $project['featured'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="featured">Highlight on Homepage</label>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                    <i class="fas fa-save me-2"></i> Update Project
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
