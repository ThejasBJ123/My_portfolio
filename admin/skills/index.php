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
        $stmt = $pdo->prepare("UPDATE skills SET status = 'trash' WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Moved skill #$id to trash");
    } elseif ($action == 'restore') {
        $stmt = $pdo->prepare("UPDATE skills SET status = 'published' WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Restored skill #$id");
    } elseif ($action == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($pdo, "Permanently deleted skill #$id");
    }
    redirect('index.php' . (isset($_GET['view']) ? '?view='.$_GET['view'] : ''));
}

if(isset($_POST['add_skill'])) {
    $name = sanitize($_POST['name']);
    $cat = sanitize($_POST['category']);
    $level = (int)$_POST['level'];
    $exp = (int)$_POST['years_exp'];
    
    $stmt = $pdo->prepare("INSERT INTO skills (name, category, level, years_exp, status) VALUES (?, ?, ?, ?, 'published')");
    $stmt->execute([$name, $cat, $level, $exp]);
    logActivity($pdo, "Added new skill: $name");
    redirect('index.php');
}

require_once '../includes/admin-header.php';

$view = $_GET['view'] ?? 'active';
$status_filter = ($view == 'trash') ? 'trash' : 'published';
$skills = $pdo->prepare("SELECT * FROM skills WHERE status = ? ORDER BY category, level DESC");
$skills->execute([$status_filter]);
$skills = $skills->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Technical Skills</h4>
    <div class="d-flex gap-2">
        <a href="<?php echo BASE_URL; ?>skills.php" target="_blank" class="btn btn-outline-dark rounded-pill"><i class="fas fa-external-link-alt"></i></a>
        <div class="btn-group rounded-pill overflow-hidden border">
            <a href="index.php?view=active" class="btn btn-sm <?php echo $view != 'trash' ? 'btn-primary' : 'btn-light'; ?>">Active</a>
            <a href="index.php?view=trash" class="btn btn-sm <?php echo $view == 'trash' ? 'btn-primary' : 'btn-light'; ?>">Trash</a>
        </div>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addSkillModal"><i class="fas fa-plus me-2"></i> Add Skill</button>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Skill Name</th>
                            <th>Category</th>
                            <th>Level (%)</th>
                            <th>Exp (Years)</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($skills as $skill): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo $skill['name']; ?></td>
                            <td><span class="badge bg-soft-blue text-primary"><?php echo $skill['category']; ?></span></td>
                            <td>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: <?php echo $skill['level']; ?>%"></div>
                                </div>
                                <small class="text-muted"><?php echo $skill['level']; ?>%</small>
                            </td>
                            <td><?php echo $skill['years_exp']; ?> Yrs</td>
                            <td class="text-end pe-4">
                                <?php if($view == 'trash'): ?>
                                    <a href="?action=restore&id=<?php echo $skill['id']; ?>&view=trash" class="btn btn-sm btn-outline-success me-2" title="Restore">
                                        <i class="fas fa-undo"></i>
                                    </a>
                                    <a href="?action=delete&id=<?php echo $skill['id']; ?>&view=trash" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this skill?')" title="Delete Forever">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="?action=trash&id=<?php echo $skill['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move skill to trash?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addSkillModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content border-0 rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Add New Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Skill Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option>Frontend</option>
                        <option>Backend</option>
                        <option>Tools</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Level (%)</label>
                        <input type="number" name="level" class="form-control" min="0" max="100" value="80">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Exp (Years)</label>
                        <input type="number" name="years_exp" class="form-control" value="1">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" name="add_skill" class="btn btn-primary w-100 rounded-pill py-2">Save Skill</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
