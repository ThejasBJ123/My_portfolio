<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get image path to delete file
    $stmt = $pdo->prepare("SELECT image_path FROM certificates WHERE id = ?");
    $stmt->execute([$id]);
    $cert = $stmt->fetch();
    if ($cert && $cert['image_path']) {
        @unlink('../../uploads/certificates/' . $cert['image_path']);
    }

    $stmt = $pdo->prepare("DELETE FROM certificates WHERE id = ?");
    $stmt->execute([$id]);
    logActivity($pdo, "Deleted certificate ID: $id");
    redirect('index.php');
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $platform = sanitize($_POST['platform']);
    $issued_date = sanitize($_POST['issued_date']);
    $credential_url = sanitize($_POST['credential_url']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    $image_path = $_POST['existing_image'] ?? '';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $new_image = uploadFile($_FILES['image']);
        if ($new_image) {
            $image_path = $new_image;
        }
    }

    if ($id > 0) {
        // Update
        $stmt = $pdo->prepare("UPDATE certificates SET name=?, platform=?, issued_date=?, image_path=?, credential_url=? WHERE id=?");
        $stmt->execute([$name, $platform, $issued_date, $image_path, $credential_url, $id]);
        logActivity($pdo, "Updated certificate: $name");
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO certificates (name, platform, issued_date, image_path, credential_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $platform, $issued_date, $image_path, $credential_url]);
        logActivity($pdo, "Added new certificate: $name");
    }
    redirect('index.php');
}

$certificates = $pdo->query("SELECT * FROM certificates ORDER BY issued_date DESC")->fetchAll();

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Manage Certificates</h4>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#certModal" onclick="clearModal()">
        <i class="fas fa-plus me-2"></i> Add Certificate
    </button>
</div>

<div class="card border-0 shadow-sm overflow-hidden text-dark">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Image</th>
                    <th>Certificate Name</th>
                    <th>Platform</th>
                    <th>Issued Date</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($certificates as $cert): ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?php echo get_image_url($cert['image_path']); ?>" class="rounded" width="50" height="35" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                    </td>
                    <td class="fw-bold"><?php echo $cert['name']; ?></td>
                    <td><?php echo $cert['platform']; ?></td>
                    <td><?php echo date('M Y', strtotime($cert['issued_date'])); ?></td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-primary me-2" 
                                onclick='editCert(<?php echo json_encode($cert); ?>)'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="?delete=<?php echo $cert['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this certificate?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($certificates)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">No certificates found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Certificate Modal -->
<div class="modal fade" id="certModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="id" id="cert_id">
            <input type="hidden" name="existing_image" id="existing_image">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Certificate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label">Certificate Name</label>
                    <input type="text" name="name" id="cert_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Platform (e.g. Coursera, Udemy)</label>
                    <input type="text" name="platform" id="cert_platform" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Issued Date</label>
                    <input type="date" name="issued_date" id="cert_issued_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Credential URL</label>
                    <input type="url" name="credential_url" id="cert_url" class="form-control" placeholder="https://...">
                </div>
                <div class="mb-3">
                    <label class="form-label">Certificate Image</label>
                    <input type="file" name="image" class="form-control" id="cert_image_input">
                    <div id="image_preview" class="mt-2 text-center d-none">
                        <img src="" id="preview_src" class="img-fluid rounded border" style="max-height: 150px;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4">Save Certificate</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCert(cert) {
    document.getElementById('modalTitle').innerText = 'Edit Certificate';
    document.getElementById('cert_id').value = cert.id;
    document.getElementById('cert_name').value = cert.name;
    document.getElementById('cert_platform').value = cert.platform;
    document.getElementById('cert_issued_date').value = cert.issued_date;
    document.getElementById('cert_url').value = cert.credential_url;
    document.getElementById('existing_image').value = cert.image_path;
    
    // Show preview
    const preview = document.getElementById('image_preview');
    const previewImg = document.getElementById('preview_src');
    if (cert.image_path) {
        let imageUrl = cert.image_path;
        if (!imageUrl.startsWith('http')) {
            imageUrl = '<?php echo BASE_URL; ?>' + 'uploads/' + imageUrl;
        }
        previewImg.src = imageUrl;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
    
    new bootstrap.Modal(document.getElementById('certModal')).show();
}

function clearModal() {
    document.getElementById('modalTitle').innerText = 'Add Certificate';
    document.getElementById('cert_id').value = '';
    document.getElementById('cert_name').value = '';
    document.getElementById('cert_platform').value = '';
    document.getElementById('cert_issued_date').value = '';
    document.getElementById('cert_url').value = '';
    document.getElementById('existing_image').value = '';
    document.getElementById('image_preview').classList.add('d-none');
    document.getElementById('cert_image_input').value = '';
}
</script>

<?php require_once '../includes/admin-footer.php'; ?>
