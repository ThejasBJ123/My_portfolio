<?php 
require_once __DIR__ . '/../../config/config.php';

$view = isset($_GET['view']) ? $_GET['view'] : 'active';

// Handle Actions (Must be before any HTML output)
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action == 'trash') {
        $pdo->prepare("UPDATE blog_posts SET status = 'trash' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Moved blog post ID $id to trash");
    } elseif ($action == 'restore') {
        $pdo->prepare("UPDATE blog_posts SET status = 'active' WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Restored blog post ID $id");
    } elseif ($action == 'delete_forever') {
        // Delete gallery files and main image...
        $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([$id]);
    }
    redirect("index.php?view=$view");
}

require_once '../includes/admin-header.php';

if ($view == 'trash') {
    $blogs = $pdo->query("SELECT * FROM blog_posts WHERE status = 'trash' ORDER BY id DESC")->fetchAll();
    $title = "Trash Bin (Blog Posts)";
} else {
    $blogs = $pdo->query("SELECT * FROM blog_posts WHERE status != 'trash' ORDER BY id DESC")->fetchAll();
    $title = "Manage Blog Posts";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold"><?php echo $title; ?></h4>
    <div class="d-flex gap-2">
        <?php if($view == 'trash'): ?>
            <a href="index.php" class="btn btn-light rounded-pill px-4 border"><i class="fas fa-list me-2"></i> Active Posts</a>
        <?php else: ?>
            <a href="?view=trash" class="btn btn-outline-danger rounded-pill px-4"><i class="fas fa-trash me-2"></i> View Trash</a>
            <a href="add.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-plus me-2"></i> New Post</a>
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
                    <th>Date</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($blogs as $post): ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?php echo get_image_url($post['image']); ?>" class="rounded" width="50" height="50" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                    </td>
                    <td><span class="fw-bold"><?php echo $post['title']; ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                    <td class="text-end pe-4">
                        <?php if($view == 'trash'): ?>
                            <a href="?id=<?php echo $post['id']; ?>&action=restore&view=trash" class="btn btn-sm btn-outline-success me-2" title="Restore"><i class="fas fa-undo"></i></a>
                            <a href="?id=<?php echo $post['id']; ?>&action=delete_forever&view=trash" class="btn btn-sm btn-danger" onclick="return confirm('Delete forever?')" title="Delete Permanently"><i class="fas fa-times"></i></a>
                        <?php else: ?>
                            <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-edit"></i></a>
                            <a href="?id=<?php echo $post['id']; ?>&action=trash" class="btn btn-sm btn-outline-danger" onclick="return confirm('Move to trash?')"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($blogs)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">No <?php echo $view == 'trash' ? 'trashed' : ''; ?> posts found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
