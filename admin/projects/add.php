<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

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

    // Main File upload
    $main_image = '';
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] == 0) {
        $main_image = uploadFile($_FILES['main_image']);
    }

    $stmt = $pdo->prepare("INSERT INTO projects (title, category, description, tech_stack, project_date, live_demo, github_link, youtube_link, featured, main_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $category, $description, $tech_stack, $project_date, $live_demo, $github_link, $youtube_link, $featured, $main_image]);
    
    $project_id = $pdo->lastInsertId();

    // Handle Multiple Images Upload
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
                $pdo->prepare("INSERT INTO project_images (project_id, image_path) VALUES (?, ?)")->execute([$project_id, $cloud_url]);
            }
        }
    }

    // Log activity
    logActivity($pdo, "Added new project: $title");

    redirect('index.php');
}

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Add New Project</h4>
    <a href="index.php" class="btn btn-light rounded-pill px-4">Back to List</a>
</div>

<div class="card border-0 shadow-sm p-4">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Project Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. AI Chatbot System">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="12" placeholder="Describe your project, challenges, and solutions..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Multiple Images (Gallery)</label>
                    <input type="file" name="project_gallery[]" class="form-control" multiple>
                    <div class="form-text">Select multiple images to showcase your project workflow or different views.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" class="form-control">
                        <option>Web Development</option>
                        <option>App Development</option>
                        <option>UI/UX Design</option>
                        <option>AI Solutions</option>
                        <option>3D Animation</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Main Cover Image/Video</label>
                    <input type="file" name="main_image" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Project Date</label>
                    <input type="date" name="project_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tech Stack</label>
                    <input type="text" name="tech_stack" class="form-control" placeholder="PHP, MySQL, React, Python">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">YouTube URL</label>
                    <input type="url" name="youtube_link" class="form-control" placeholder="https://youtube.com/watch?v=...">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Live Demo URL</label>
                    <input type="url" name="live_demo" class="form-control" placeholder="https://example.com">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">GitHub URL</label>
                    <input type="url" name="github_link" class="form-control" placeholder="https://github.com/your-username/repo">
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="featured" id="featured">
                    <label class="form-check-label" for="featured">Highlight on Homepage</label>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                    <i class="fas fa-save me-2"></i> Save & Publish
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
