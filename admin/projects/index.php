<?php 
require_once __DIR__ . '/../../config/config.php';

$view = isset($_GET['view']) ? $_GET['view'] : 'active';

// Handle Actions (Must be before any HTML output)
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action == 'trash') {
        $pdo->prepare("UPDATE projects SET status = 'trash' WHERE id = ?")->execute([$id]);
    } elseif ($action == 'restore') {
        $pdo->prepare("UPDATE projects SET status = 'published' WHERE id = ?")->execute([$id]);
    } elseif ($action == 'delete_forever') {
        $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
    }
    redirect("index.php?view=$view");
}

require_once '../includes/admin-header.php';

if ($view == 'trash') {
    $projects = $pdo->query("SELECT * FROM projects WHERE status = 'trash' ORDER BY id DESC")->fetchAll();
    $title = "Trash Bin (Projects)";
} else {
    $projects = $pdo->query("SELECT * FROM projects WHERE status != 'trash' ORDER BY id DESC")->fetchAll();
    $title = "Manage Projects";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold"><?php echo $title; ?></h4>
    <div class="d-flex gap-2">
        <?php if($view == 'trash'): ?>
            <a href="index.php" class="btn btn-light rounded-pill px-4 border"><i class="fas fa-list me-2"></i> Active Projects</a>
        <?php else: ?>
            <a href="?view=trash" class="btn btn-outline-danger rounded-pill px-4"><i class="fas fa-trash me-2"></i> View Trash</a>
            <a href="add.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-plus me-2"></i> Add Project</a>
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-dark">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($projects as $project): ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?php echo get_image_url($project['main_image']); ?>" class="rounded" width="50" height="50" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                    </td>
                    <td><span class="fw-bold"><?php echo $project['title']; ?></span></td>
                    <td><?php echo $project['category']; ?></td>
                    <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                    <td class="text-end pe-4">
                        <?php if($view == 'trash'): ?>
                            <a href="?id=<?php echo $project['id']; ?>&action=restore&view=trash" class="btn btn-sm btn-outline-success me-2" title="Restore"><i class="fas fa-undo"></i></a>
                            <a href="?id=<?php echo $project['id']; ?>&action=delete_forever&view=trash" class="btn btn-sm btn-danger" onclick="return confirm('Delete forever?')" title="Delete Permanently"><i class="fas fa-times"></i></a>
                        <?php else: ?>
                            <a href="edit.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-edit"></i></a>
                            <a href="?id=<?php echo $project['id']; ?>&action=trash" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move to trash?')"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($projects)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">No <?php echo $view == 'trash' ? 'trashed' : ''; ?> projects found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
