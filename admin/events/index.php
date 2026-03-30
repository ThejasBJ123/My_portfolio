<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$view = isset($_GET['view']) ? $_GET['view'] : 'active';

// Handle Actions (Must be before any HTML output)
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action == 'trash') {
        $pdo->prepare("UPDATE events SET status = 'trash' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Moved achievement ID $id to trash");
    } elseif ($action == 'restore') {
        $pdo->prepare("UPDATE events SET status = 'published' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Restored achievement ID $id");
    } elseif ($action == 'delete') {
        // Delete image...
        $pdo->prepare("DELETE FROM events WHERE id = ?")->execute([$id]);
    }
    redirect("index.php?view=$view");
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $role = sanitize($_POST['role']);
    $event_date = sanitize($_POST['event_date']);
    $description = $_POST['description'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    $thumbnail = $_POST['existing_thumbnail'] ?? '';

    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $new_thumb = uploadFile($_FILES['thumbnail']);
        if ($new_thumb) {
            $thumbnail = $new_thumb;
        }
    }

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE events SET title=?, role=?, event_date=?, description=?, thumbnail=? WHERE id=?");
        $stmt->execute([$title, $role, $event_date, $description, $thumbnail, $id]);
        logActivity($pdo, "Updated achievement: $title");
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title, role, event_date, description, thumbnail, status) VALUES (?, ?, ?, ?, ?, 'published')");
        $stmt->execute([$title, $role, $event_date, $description, $thumbnail]);
        logActivity($pdo, "Added new achievement: $title");
    }
    redirect('index.php');
}

require_once '../includes/admin-header.php';

if ($view == 'trash') {
    $events = $pdo->query("SELECT * FROM events WHERE status = 'trash' ORDER BY event_date DESC")->fetchAll();
    $page_title = "Trash Bin (Achievements)";
} else {
    $events = $pdo->query("SELECT * FROM events WHERE status != 'trash' ORDER BY event_date DESC")->fetchAll();
    $page_title = "Participated & Achievements";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold"><?php echo $page_title; ?></h4>
    <div class="d-flex gap-2">
        <?php if($view == 'trash'): ?>
            <a href="index.php" class="btn btn-light rounded-pill px-4 border">Active Achievements</a>
        <?php else: ?>
            <a href="?view=trash" class="btn btn-outline-danger rounded-pill px-4"><i class="fas fa-trash me-2"></i> View Trash</a>
            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#eventModal" onclick="clearModal()">
                <i class="fas fa-plus me-2"></i> Add Achievement
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden text-dark">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Thumbnail</th>
                    <th>Title</th>
                    <th>Role</th>
                    <th>Date</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($events as $event): ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?php echo get_image_url($event['thumbnail']); ?>" class="rounded" width="50" height="50" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                    </td>
                    <td class="fw-bold"><?php echo $event['title']; ?></td>
                    <td><span class="badge bg-light text-muted border"><?php echo $event['role']; ?></span></td>
                    <td><?php echo date('M Y', strtotime($event['event_date'])); ?></td>
                    <td class="text-end pe-4">
                        <?php if($view == 'trash'): ?>
                            <a href="?id=<?php echo $event['id']; ?>&action=restore&view=trash" class="btn btn-sm btn-outline-success me-2"><i class="fas fa-undo"></i></a>
                            <a href="?id=<?php echo $event['id']; ?>&action=delete&view=trash" class="btn btn-sm btn-danger" onclick="return confirm('Delete forever?')"><i class="fas fa-times"></i></a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-outline-primary me-2" onclick='editEvent(<?php echo json_encode($event); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?id=<?php echo $event['id']; ?>&action=trash" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move to trash?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($events)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="id" id="event_id">
            <input type="hidden" name="existing_thumbnail" id="existing_thumbnail">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Achievement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label">Title / Event Name</label>
                    <input type="text" name="title" id="event_title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role / Achievement (e.g. Participant, Winner)</label>
                    <input type="text" name="role" id="event_role" class="form-control mb-2" required>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-soft-blue text-primary border cursor-pointer px-3 py-2 rounded-pill" onclick="setRole('Winner')">Winner</span>
                        <span class="badge bg-soft-blue text-primary border cursor-pointer px-3 py-2 rounded-pill" onclick="setRole('1st Place')">1st Place</span>
                        <span class="badge bg-soft-blue text-primary border cursor-pointer px-3 py-2 rounded-pill" onclick="setRole('2nd Place')">2nd Place</span>
                        <span class="badge bg-soft-blue text-primary border cursor-pointer px-3 py-2 rounded-pill" onclick="setRole('3rd Place')">3rd Place</span>
                        <span class="badge bg-soft-blue text-primary border cursor-pointer px-3 py-2 rounded-pill" onclick="setRole('Participant')">Participant</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="event_date" id="event_date_val" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="event_desc" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Thumbnail Image</label>
                    <input type="file" name="thumbnail" class="form-control">
                    <div id="thumb_preview" class="mt-2 d-none">
                        <img src="" id="preview_img" class="img-fluid rounded border" style="max-height: 100px;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4">Save Achievement</button>
            </div>
        </form>
    </div>
</div>

<script>
function setRole(role) {
    document.getElementById('event_role').value = role;
}

function editEvent(event) {
    document.getElementById('modalTitle').innerText = 'Edit Achievement';
    document.getElementById('event_id').value = event.id;
    document.getElementById('event_title').value = event.title;
    document.getElementById('event_role').value = event.role;
    document.getElementById('event_date_val').value = event.event_date;
    document.getElementById('event_desc').value = event.description;
    document.getElementById('existing_thumbnail').value = event.thumbnail;
    
    const preview = document.getElementById('thumb_preview');
    if (event.thumbnail) {
        let imageUrl = event.thumbnail;
        if (!imageUrl.startsWith('http')) {
            imageUrl = '<?php echo BASE_URL; ?>' + 'uploads/' + imageUrl;
        }
        document.getElementById('preview_img').src = imageUrl;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
    
    new bootstrap.Modal(document.getElementById('eventModal')).show();
}

function clearModal() {
    document.getElementById('modalTitle').innerText = 'Add Achievement';
    document.getElementById('event_id').value = '';
    document.getElementById('event_title').value = '';
    document.getElementById('event_role').value = '';
    document.getElementById('event_date_val').value = '';
    document.getElementById('event_desc').value = '';
    document.getElementById('existing_thumbnail').value = '';
    document.getElementById('thumb_preview').classList.add('d-none');
}
</script>

<?php require_once '../includes/admin-footer.php'; ?>
