<?php 
require_once '../includes/admin-header.php';

$messages = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll();

// Mark all as read
$pdo->query("UPDATE messages SET is_read = 1 WHERE is_read = 0");
?>

<h4 class="fw-bold mb-4">Contact Messages</h4>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-nowrap">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Sender</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($messages as $msg): ?>
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold"><?php echo $msg['name']; ?></div>
                        <small class="text-muted"><?php echo $msg['phone']; ?></small>
                    </td>
                    <td><?php echo $msg['email']; ?></td>
                    <td><?php echo $msg['subject']; ?></td>
                    <td><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $msg['id']; ?>"><i class="fas fa-eye"></i> View</button>
                    </td>
                </tr>

                <!-- Modal -->
                <div class="modal fade" id="msgModal<?php echo $msg['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content border-0 rounded-4">
                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-bold">From: <?php echo $msg['name']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Subject:</strong> <?php echo $msg['subject']; ?></p>
                                <p><strong>Message:</strong></p>
                                <p class="text-muted"><?php echo nl2br($msg['message']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($messages)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">No messages yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
