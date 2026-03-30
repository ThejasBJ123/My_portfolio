<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM education WHERE id = ?");
    $stmt->execute([$id]);
    logActivity($pdo, "Deleted education ID: $id");
    redirect('index.php');
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $institution = sanitize($_POST['institution']);
    $degree = sanitize($_POST['degree']);
    $start_year = sanitize($_POST['start_year']);
    $end_year = sanitize($_POST['end_year']);
    $description = $_POST['description'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE education SET institution=?, degree=?, start_year=?, end_year=?, description=? WHERE id=?");
        $stmt->execute([$institution, $degree, $start_year, $end_year, $description, $id]);
        logActivity($pdo, "Updated education: $degree at $institution");
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO education (institution, degree, start_year, end_year, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$institution, $degree, $start_year, $end_year, $description]);
        logActivity($pdo, "Added new education: $degree at $institution");
    }
    redirect('index.php');
}

$educations = $pdo->query("SELECT * FROM education ORDER BY start_year DESC")->fetchAll();

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Manage Education</h4>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#educationModal" onclick="clearModal()">
        <i class="fas fa-plus me-2"></i> Add Education
    </button>
</div>

<div class="card border-0 shadow-sm overflow-hidden text-dark">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Institution</th>
                    <th>Degree</th>
                    <th>Years</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($educations as $edu): ?>
                <tr>
                    <td class="ps-4 fw-bold"><?php echo $edu['institution']; ?></td>
                    <td><?php echo $edu['degree']; ?></td>
                    <td><?php echo $edu['start_year']; ?> - <?php echo $edu['end_year'] ?: 'Present'; ?></td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-primary me-2" 
                                onclick="editEducation(<?php echo htmlspecialchars(json_encode($edu)); ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="?delete=<?php echo $edu['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this record?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($educations)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">No education records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Education Modal -->
<div class="modal fade" id="educationModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="id" id="edu_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Education</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label">Institution</label>
                    <input type="text" name="institution" id="edu_institution" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Degree/Certificate</label>
                    <input type="text" name="degree" id="edu_degree" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Start Year</label>
                        <input type="text" name="start_year" id="edu_start_year" class="form-control" placeholder="e.g. 2018" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">End Year</label>
                        <input type="text" name="end_year" id="edu_end_year" class="form-control" placeholder="e.g. 2022 or Present">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edu_description" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editEducation(edu) {
    document.getElementById('modalTitle').innerText = 'Edit Education';
    document.getElementById('edu_id').value = edu.id;
    document.getElementById('edu_institution').value = edu.institution;
    document.getElementById('edu_degree').value = edu.degree;
    document.getElementById('edu_start_year').value = edu.start_year;
    document.getElementById('edu_end_year').value = edu.end_year;
    document.getElementById('edu_description').value = edu.description;
    new bootstrap.Modal(document.getElementById('educationModal')).show();
}

function clearModal() {
    document.getElementById('modalTitle').innerText = 'Add Education';
    document.getElementById('edu_id').value = '';
    document.getElementById('edu_institution').value = '';
    document.getElementById('edu_degree').value = '';
    document.getElementById('edu_start_year').value = '';
    document.getElementById('edu_end_year').value = '';
    document.getElementById('edu_description').value = '';
}
</script>

<?php require_once '../includes/admin-footer.php'; ?>
