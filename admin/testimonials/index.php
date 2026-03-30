<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$view = isset($_GET['view']) ? $_GET['view'] : 'pending';

// Handle Actions (Must be before any HTML output)
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        $pdo->prepare("UPDATE testimonials SET status = 'approved' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Approved testimonial ID $id");
    } elseif ($action == 'reject' || $action == 'trash') {
        $pdo->prepare("UPDATE testimonials SET status = 'trash' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Moved testimonial ID $id to trash");
    } elseif ($action == 'restore') {
        $pdo->prepare("UPDATE testimonials SET status = 'pending' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Restored testimonial ID $id to pending");
    } elseif ($action == 'delete_forever') {
        $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Permanently deleted testimonial ID $id");
    }
    redirect("index.php?view=$view");
}

require_once '../includes/admin-header.php';

// Fetch Testimonials based on view
if ($view == 'trash') {
    $testimonials = $pdo->query("SELECT * FROM testimonials WHERE status = 'trash' ORDER BY id DESC")->fetchAll();
    $title = "Trash Bin (Testimonials)";
} elseif ($view == 'approved') {
    $testimonials = $pdo->query("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY id DESC")->fetchAll();
    $title = "Approved Testimonials";
} else {
    $testimonials = $pdo->query("SELECT * FROM testimonials WHERE status = 'pending' ORDER BY id DESC")->fetchAll();
    $title = "Pending Testimonials";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold"><?php echo $title; ?></h4>
    <div class="d-flex gap-2">
        <a href="index.php" class="btn <?php echo $view == 'pending' ? 'btn-primary' : 'btn-light border'; ?> rounded-pill px-4">Pending</a>
        <a href="?view=approved" class="btn <?php echo $view == 'approved' ? 'btn-primary' : 'btn-light border'; ?> rounded-pill px-4">Approved</a>
        <a href="?view=trash" class="btn <?php echo $view == 'trash' ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill px-4"><i class="fas fa-trash me-2"></i> Trash</a>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-dark">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Client</th>
                    <th>Message</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($testimonials as $t): ?>
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo get_image_url($t['image']); ?>" class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                            <div>
                                <div class="fw-bold"><?php echo $t['name']; ?></div>
                                <small class="text-muted"><?php echo $t['position'] ?? 'Client'; ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-truncate" style="max-width: 200px;" title="<?php echo $t['content']; ?>">
                            <?php echo $t['content']; ?>
                        </div>
                    </td>
                    <td>
                        <div class="text-warning small">
                            <?php for($i=0; $i<$t['rating']; $i++): ?>
                            <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td>
                        <?php 
                        $badge = 'bg-warning';
                        if($t['status'] == 'approved') $badge = 'bg-success';
                        if($t['status'] == 'trash') $badge = 'bg-danger';
                        ?>
                        <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($t['status']); ?></span>
                    </td>
                    <td class="text-end pe-4">
                        <?php if($view == 'trash'): ?>
                            <a href="?id=<?php echo $t['id']; ?>&action=restore&view=trash" class="btn btn-sm btn-outline-success me-2" title="Restore"><i class="fas fa-undo"></i></a>
                            <a href="?id=<?php echo $t['id']; ?>&action=delete_forever&view=trash" class="btn btn-sm btn-danger" onclick="return confirm('Delete forever?')" title="Delete Permanently"><i class="fas fa-times"></i></a>
                        <?php else: ?>
                            <?php if($t['status'] == 'pending'): ?>
                                <a href="?id=<?php echo $t['id']; ?>&action=approve&view=<?php echo $view; ?>" class="btn btn-sm btn-outline-success me-2" title="Approve"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <a href="?id=<?php echo $t['id']; ?>&action=trash&view=<?php echo $view; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move to trash?')" title="Move to Trash"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($testimonials)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">No <?php echo $view; ?> testimonials found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
