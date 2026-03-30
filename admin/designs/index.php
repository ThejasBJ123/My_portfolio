<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$view = isset($_GET['view']) ? $_GET['view'] : 'active';

// Handle Add Design
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['design_image'])) {
    $title = sanitize($_POST['title']);
    $category = sanitize($_POST['category']);
    
    $main_image_url = uploadFile($_FILES['design_image']);
    if ($main_image_url) {
        $stmt = $pdo->prepare("INSERT INTO designs (title, category, image_url, status) VALUES (?, ?, ?, 'active')");
        $stmt->execute([$title, $category, $main_image_url]);
        $design_id = $pdo->lastInsertId();

        // Extra Images (Gallery)
        if (isset($_FILES['design_gallery']) && !empty($_FILES['design_gallery']['name'][0])) {
            $files = $_FILES['design_gallery'];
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
                    $pdo->prepare("INSERT INTO design_images (design_id, image_path) VALUES (?, ?)")->execute([$design_id, $cloud_url]);
                }
            }
        }

        logActivity($pdo, "Added new design: $title");
        redirect('index.php');
    }
}

// Handle Actions (Must be before any HTML output)
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action == 'trash') {
        $pdo->prepare("UPDATE designs SET status = 'trash' WHERE id = ?")->execute([$id]);
    } elseif ($action == 'restore') {
        $pdo->prepare("UPDATE designs SET status = 'active' WHERE id = ?")->execute([$id]);
    } elseif ($action == 'delete_forever') {
        // Delete gallery and main images...
        $pdo->prepare("DELETE FROM designs WHERE id = ?")->execute([$id]);
    }
    redirect("index.php?view=$view");
}

require_once '../includes/admin-header.php';

if ($view == 'trash') {
    $designs = $pdo->query("SELECT * FROM designs WHERE status = 'trash' ORDER BY id DESC")->fetchAll();
    $title_page = "Trash Bin (Designs)";
} else {
    $designs = $pdo->query("SELECT * FROM designs WHERE status != 'trash' ORDER BY id DESC")->fetchAll();
    $title_page = "Manage Designs";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold"><?php echo $title_page; ?></h4>
    <div class="d-flex gap-2">
        <?php if($view == 'trash'): ?>
            <a href="index.php" class="btn btn-light rounded-pill px-4 border"><i class="fas fa-list me-2"></i> Active Designs</a>
        <?php else: ?>
            <a href="?view=trash" class="btn btn-outline-danger rounded-pill px-4"><i class="fas fa-trash me-2"></i> View Trash</a>
            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addDesign">
                <i class="fas fa-plus me-2"></i> Add Design
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="category-sections">
    <?php 
    // Group designs by category
    $grouped_designs = [];
    foreach($designs as $design) {
        $grouped_designs[$design['category']][] = $design;
    }

    if(empty($grouped_designs)): ?>
        <div class="col-12 text-center py-5 text-muted card border-0 shadow-sm">No <?php echo $view == 'trash' ? 'trashed' : ''; ?> designs found.</div>
    <?php else: 
        foreach($grouped_designs as $cat => $cat_designs): ?>
            <div class="mb-5">
                <h5 class="fw-bold mb-4 d-flex align-items-center">
                    <span class="badge bg-soft-blue text-primary me-2"><?php echo count($cat_designs); ?></span>
                    <?php echo $cat; ?>
                </h5>
                <div class="row g-4">
                    <?php foreach($cat_designs as $design): ?>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100 hover-up">
                            <div class="position-relative">
                                <img src="<?php echo get_image_url($design['image_url']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                <?php 
                                // Count extra images
                                $img_count = $pdo->prepare("SELECT count(*) FROM design_images WHERE design_id = ?");
                                $img_count->execute([$design['id']]);
                                $count = $img_count->fetchColumn();
                                if($count > 0):
                                ?>
                                <span class="badge bg-primary position-absolute bottom-0 end-0 m-2"><i class="fas fa-image me-1"></i> +<?php echo $count; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body text-dark">
                                <h6 class="fw-bold mb-3"><?php echo $design['title']; ?></h6>
                                
                                <div class="d-flex gap-2">
                                    <?php if($view == 'trash'): ?>
                                        <a href="?id=<?php echo $design['id']; ?>&action=restore&view=trash" class="btn btn-sm btn-outline-success w-50" title="Restore"><i class="fas fa-undo"></i></a>
                                        <a href="?id=<?php echo $design['id']; ?>&action=delete_forever&view=trash" class="btn btn-sm btn-danger w-50" onclick="return confirm('Delete forever?')" title="Delete Permanently"><i class="fas fa-times"></i></a>
                                    <?php else: ?>
                                        <a href="?id=<?php echo $design['id']; ?>&action=trash" class="btn btn-sm btn-outline-danger w-100 py-2" onclick="return confirm('Move to trash?')">
                                            <i class="fas fa-trash me-1"></i> Move to Trash
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; 
    endif; ?>
</div>

<style>
.bg-soft-blue { background-color: #e7f1ff; }
.hover-up { transition: all 0.3s ease; }
.hover-up:hover { transform: translateY(-5px); }
</style>

<!-- Add Modal -->
<div class="modal fade" id="addDesign" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Design</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. Modern Sofa UI">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" class="form-control">
                        <option>UI Design</option>
                        <option>Logo Design</option>
                        <option>3D Design</option>
                        <option>App Design</option>
                        <option>Poster Design</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Primary Preview Image</label>
                    <input type="file" name="design_image" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Additional Gallery Images</label>
                    <input type="file" name="design_gallery[]" class="form-control" multiple>
                    <div class="form-text">Optional: select multiple images to show more details.</div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Upload Design</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
