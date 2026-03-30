<?php 
require_once '../includes/admin-header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM subscribers WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='index.php';</script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Subscribers List</h4>
    <button class="btn btn-outline-primary rounded-pill px-4" onclick="window.print()">
        <i class="fas fa-print me-2"></i> Print List
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">#</th>
                        <th class="py-3">Email Address</th>
                        <th class="py-3">Subscribed Date</th>
                        <th class="pe-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM subscribers ORDER BY created_at DESC");
                    $subscribers = $stmt->fetchAll();
                    
                    if ($subscribers):
                        foreach ($subscribers as $sub):
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?php echo $sub['id']; ?></td>
                        <td class="fw-bold text-primary"><?php echo $sub['email']; ?></td>
                        <td class="text-muted small"><i class="far fa-clock me-1"></i> <?php echo date('M d, Y h:i A', strtotime($sub['created_at'])); ?></td>
                        <td class="pe-4 text-end">
                            <a href="?delete=<?php echo $sub['id']; ?>" class="btn btn-sm btn-light text-danger rounded-circle" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-users-slash fa-2x mb-3 opacity-25"></i>
                            <p class="mb-0">No subscribers yet.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
