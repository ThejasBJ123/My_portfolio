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
        $stmt = $pdo->prepare("UPDATE experience SET status = 'trash' WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Moved experience #$id to trash");
    } elseif ($action == 'restore') {
        $stmt = $pdo->prepare("UPDATE experience SET status = 'published' WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Restored experience #$id");
    } elseif ($action == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM experience WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Permanently deleted experience #$id");
    }
    redirect('index.php' . (isset($_GET['view']) ? '?view='.$_GET['view'] : ''));
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company = sanitize($_POST['company']);
    $position = sanitize($_POST['position']);
    $start_date = sanitize($_POST['start_date']);
    $end_date = !empty($_POST['end_date']) ? sanitize($_POST['end_date']) : null;
    $description = $_POST['description'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE experience SET company=?, position=?, start_date=?, end_date=?, description=? WHERE id=?");
        $stmt->execute([$company, $position, $start_date, $end_date, $description, $id]);
        logActivity($pdo, "Updated experience: $position at $company");
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO experience (company, position, start_date, end_date, description, status) VALUES (?, ?, ?, ?, ?, 'published')");
        $stmt->execute([$company, $position, $start_date, $end_date, $description]);
        logActivity($pdo, "Added new experience: $position at $company");
    }
    redirect('index.php');
}

$view = $_GET['view'] ?? 'active';
$status_filter = ($view == 'trash') ? 'trash' : 'published';
$experiences = $pdo->prepare("SELECT * FROM experience WHERE status = ? ORDER BY start_date DESC");
$experiences->execute([$status_filter]);
$experiences = $experiences->fetchAll();

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Manage Experience</h4>
    <div class="d-flex gap-2">
        <div class="btn-group rounded-pill overflow-hidden border">
            <a href="index.php?view=active" class="btn btn-sm <?php echo $view != 'trash' ? 'btn-primary' : 'btn-light'; ?>">Active</a>
            <a href="index.php?view=trash" class="btn btn-sm <?php echo $view == 'trash' ? 'btn-primary' : 'btn-light'; ?>">Trash</a>
        </div>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#experienceModal" onclick="clearModal()">
            <i class="fas fa-plus me-2"></i> Add Experience
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden text-dark">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Company</th>
                    <th>Position</th>
                    <th>Duration</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($experiences as $exp): ?>
                <tr>
                    <td class="ps-4 fw-bold"><?php echo $exp['company']; ?></td>
                    <td><?php echo $exp['position']; ?></td>
                    <td>
                        <?php echo date('M Y', strtotime($exp['start_date'])); ?> - 
                        <?php echo $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Present'; ?>
                    </td>
                    <td class="text-end pe-4">
                        <?php if($view == 'trash'): ?>
                            <a href="?action=restore&id=<?php echo $exp['id']; ?>&view=trash" class="btn btn-sm btn-outline-success me-2" title="Restore">
                                <i class="fas fa-undo"></i>
                            </a>
                            <a href="?action=delete&id=<?php echo $exp['id']; ?>&view=trash" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this record?')" title="Delete Forever">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-outline-primary me-2" 
                                    onclick="editExperience(<?php echo htmlspecialchars(json_encode($exp)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?action=trash&id=<?php echo $exp['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move to trash?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($experiences)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Experience Modal -->
<div class="modal fade" id="experienceModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="id" id="exp_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="company" id="exp_company" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" id="exp_position" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="exp_start_date" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label d-flex justify-content-between">
                            End Date
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="exp_present" onchange="toggleEndDate()">
                                <label class="form-check-label small" for="exp_present">Presently Working</label>
                            </div>
                        </label>
                        <input type="date" name="end_date" id="exp_end_date" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="exp_description" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4">Save Experience</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleEndDate() {
    const isPresent = document.getElementById('exp_present').checked;
    const endDateInput = document.getElementById('exp_end_date');
    if (isPresent) {
        endDateInput.value = '';
        endDateInput.disabled = true;
    } else {
        endDateInput.disabled = false;
    }
}

function editExperience(exp) {
    document.getElementById('modalTitle').innerText = 'Edit Experience';
    document.getElementById('exp_id').value = exp.id;
    document.getElementById('exp_company').value = exp.company;
    document.getElementById('exp_position').value = exp.position;
    document.getElementById('exp_start_date').value = exp.start_date;
    
    if (exp.end_date) {
        document.getElementById('exp_end_date').value = exp.end_date;
        document.getElementById('exp_present').checked = false;
        document.getElementById('exp_end_date').disabled = false;
    } else {
        document.getElementById('exp_end_date').value = '';
        document.getElementById('exp_present').checked = true;
        document.getElementById('exp_end_date').disabled = true;
    }
    
    document.getElementById('exp_description').value = exp.description;
    new bootstrap.Modal(document.getElementById('experienceModal')).show();
}

function clearModal() {
    document.getElementById('modalTitle').innerText = 'Add Experience';
    document.getElementById('exp_id').value = '';
    document.getElementById('exp_company').value = '';
    document.getElementById('exp_position').value = '';
    document.getElementById('exp_start_date').value = '';
    document.getElementById('exp_end_date').value = '';
    document.getElementById('exp_end_date').disabled = false;
    document.getElementById('exp_present').checked = false;
    document.getElementById('exp_description').value = '';
}
</script>

<?php require_once '../includes/admin-footer.php'; ?>
