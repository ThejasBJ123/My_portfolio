<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

// Handle Actions
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == 'trash') {
        $stmt = $pdo->prepare("UPDATE services SET status = 'trash' WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Moved service #$id to trash");
    } elseif ($action == 'restore') {
        $stmt = $pdo->prepare("UPDATE services SET status = 'published' WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Restored service #$id");
    } elseif ($action == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Permanently deleted service #$id");
    }
    redirect('index.php' . (isset($_GET['view']) ? '?view='.$_GET['view'] : ''));
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_service'])) {
    $title = sanitize($_POST['title']);
    $description = $_POST['description'];
    $icon_class = sanitize($_POST['icon_class']);
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon_class=? WHERE id=?");
        $stmt->execute([$title, $description, $icon_class, $id]);
        logActivity($pdo, "Updated service: $title");
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO services (title, description, icon_class, status) VALUES (?, ?, ?, 'published')");
        $stmt->execute([$title, $description, $icon_class]);
        logActivity($pdo, "Added new service: $title");
    }
    redirect('index.php');
}

$view = $_GET['view'] ?? 'active';
$status_filter = ($view == 'trash') ? 'trash' : 'published';
$services = $pdo->prepare("SELECT * FROM services WHERE status = ? ORDER BY id DESC");
$services->execute([$status_filter]);
$services = $services->fetchAll();

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Manage Services</h4>
    <div class="d-flex gap-2">
        <div class="btn-group rounded-pill overflow-hidden border">
            <a href="index.php?view=active" class="btn btn-sm <?php echo $view != 'trash' ? 'btn-primary' : 'btn-light'; ?>">Active</a>
            <a href="index.php?view=trash" class="btn btn-sm <?php echo $view == 'trash' ? 'btn-primary' : 'btn-light'; ?>">Trash</a>
        </div>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#serviceModal" onclick="clearModal()">
            <i class="fas fa-plus me-2"></i> Add Service
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden text-dark">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Icon</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($services as $s): ?>
                <tr>
                    <td class="ps-4">
                        <div class="bg-light p-2 rounded d-inline-block">
                            <i class="<?php echo $s['icon_class']; ?> text-primary"></i>
                        </div>
                    </td>
                    <td class="fw-bold"><?php echo $s['title']; ?></td>
                    <td class="small text-muted"><?php echo substr(strip_tags($s['description']), 0, 100); ?>...</td>
                    <td class="text-end pe-4">
                        <?php if($view == 'trash'): ?>
                            <a href="?action=restore&id=<?php echo $s['id']; ?>&view=trash" class="btn btn-sm btn-outline-success me-2" title="Restore">
                                <i class="fas fa-undo"></i>
                            </a>
                            <a href="?action=delete&id=<?php echo $s['id']; ?>&view=trash" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this service?')" title="Delete Forever">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-outline-primary me-2" 
                                    onclick="editService(<?php echo htmlspecialchars(json_encode($s)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?action=trash&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move to trash?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($services)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Service Modal -->
<div class="modal fade" id="serviceModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="id" id="serv_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="serv_title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Icon Class (FontAwesome)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i id="iconPreview" class="fas fa-magic"></i></span>
                        <input type="text" name="icon_class" id="serv_icon" class="form-control" placeholder="fas fa-code" value="fas fa-magic" onkeyup="updateIconPreview(this.value)">
                    </div>
                    <small class="text-muted">Example: <code>fas fa-code</code>, <code>fas fa-paint-brush</code>, <code>fas fa-robot</code></small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="serv_description" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="save_service" class="btn btn-primary px-4">Save Service</button>
            </div>
        </form>
    </div>
</div>

<script>
function updateIconPreview(val) {
    document.getElementById('iconPreview').className = val || 'fas fa-magic';
}

function editService(s) {
    document.getElementById('modalTitle').innerText = 'Edit Service';
    document.getElementById('serv_id').value = s.id;
    document.getElementById('serv_title').value = s.title;
    document.getElementById('serv_icon').value = s.icon_class;
    document.getElementById('serv_description').value = s.description;
    updateIconPreview(s.icon_class);
    new bootstrap.Modal(document.getElementById('serviceModal')).show();
}

function clearModal() {
    document.getElementById('modalTitle').innerText = 'Add Service';
    document.getElementById('serv_id').value = '';
    document.getElementById('serv_title').value = '';
    document.getElementById('serv_icon').value = 'fas fa-magic';
    document.getElementById('serv_description').value = '';
    updateIconPreview('fas fa-magic');
}
</script>

<?php require_once '../includes/admin-footer.php'; ?>
