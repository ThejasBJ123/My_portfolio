<?php
require_once '../includes/admin-header.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'orders';

// Handle Actions for Orders
if ($type == 'orders' && isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['action'] == 'approve' ? 'approved' : 'rejected';
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    logActivity($pdo, "Order #$id marked as $status");
    echo "<script>window.location.href='index.php?type=orders';</script>";
}

// Handle Actions for Leads
if ($type == 'leads' && isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['action'] == 'complete' ? 'completed' : ($_GET['action'] == 'cancel' ? 'cancelled' : 'pending');
    
    $stmt = $pdo->prepare("UPDATE orders_leads SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    logActivity($pdo, "Lead #$id marked as $status");
    echo "<script>window.location.href='index.php?type=leads';</script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="fas fa-file-invoice-dollar me-2 text-primary"></i> Orders & Leads</h4>
</div>

<ul class="nav nav-pills mb-4 bg-white p-2 rounded-4 shadow-sm">
    <li class="nav-item">
        <a class="nav-link rounded-pill px-4 <?php echo $type == 'orders' ? 'active' : ''; ?>" href="?type=orders">
            <i class="fas fa-shopping-cart me-2"></i> Paid Orders
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link rounded-pill px-4 <?php echo $type == 'leads' ? 'active' : ''; ?>" href="?type=leads">
            <i class="fas fa-headset me-2"></i> Resource Leads
        </a>
    </li>
</ul>

<?php if ($type == 'orders'): ?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-dark">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">#ID</th>
                        <th class="py-3">Customer</th>
                        <th class="py-3">Product</th>
                        <th class="py-3">Payment Info</th>
                        <th class="py-3">Status</th>
                        <th class="pe-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT o.*, p.name as product_name, p.price 
                        FROM orders o 
                        LEFT JOIN products p ON o.product_id = p.id 
                        ORDER BY o.created_at DESC
                    ");
                    $orders = $stmt->fetchAll();
                    
                    if ($orders):
                        foreach ($orders as $order):
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?php echo $order['id']; ?></td>
                        <td>
                            <div class="fw-bold"><?php echo $order['user_email']; ?></div>
                            <small class="text-muted"><?php echo date('M d, h:i A', strtotime($order['created_at'])); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?php echo $order['product_name'] ?? 'Unknown Product'; ?></span>
                            <div class="small text-success fw-bold mt-1"><?php echo getSetting('currency_symbol', '₹') . ($order['price'] ?? 0); ?></div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="<?php echo get_image_url($order['screenshot']); ?>" target="_blank">
                                    <img src="<?php echo get_image_url($order['screenshot']); ?>" class="rounded border" width="40" height="40" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                                </a>
                                <div>
                                    <div class="small fw-bold">ID: <?php echo $order['transaction_id']; ?></div>
                                    <a href="<?php echo get_image_url($order['screenshot']); ?>" target="_blank" class="small text-primary text-decoration-none">View Proof</a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($order['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                            <?php elseif ($order['status'] == 'approved'): ?>
                                <span class="badge bg-success rounded-pill">Approved</span>
                            <?php else: ?>
                                <span class="badge bg-danger rounded-pill">Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td class="pe-4 text-end">
                            <?php if ($order['status'] == 'pending'): ?>
                                <a href="?type=orders&action=approve&id=<?php echo $order['id']; ?>" class="btn btn-success btn-sm rounded-pill px-3" onclick="return confirm('Approve this order?')"><i class="fas fa-check me-1"></i> Approve</a>
                                <a href="?type=orders&action=reject&id=<?php echo $order['id']; ?>" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Reject this order?')"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm text-muted rounded-pill" disabled><?php echo ucfirst($order['status']); ?></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No paid orders found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php else: ?>
<!-- RESOURCE LEADS TAB -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-dark">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">#ID</th>
                        <th class="py-3">Requester</th>
                        <th class="py-3">Resource</th>
                        <th class="py-3">Message</th>
                        <th class="py-3">Status</th>
                        <th class="pe-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT l.*, p.name as product_name
                        FROM orders_leads l
                        LEFT JOIN products p ON l.product_id = p.id
                        ORDER BY l.created_at DESC
                    ");
                    $leads = $stmt->fetchAll();
                    
                    if ($leads):
                        foreach ($leads as $lead):
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?php echo $lead['id']; ?></td>
                        <td>
                            <div class="fw-bold"><?php echo $lead['name']; ?></div>
                            <div class="small text-muted"><?php echo $lead['email']; ?></div>
                            <small class="text-muted"><?php echo $lead['phone']; ?></small>
                        </td>
                        <td>
                            <span class="badge bg-soft-blue text-primary border"><?php echo $lead['product_name'] ?? 'General Inquiry'; ?></span>
                            <div class="small text-muted mt-1"><?php echo date('M d, Y', strtotime($lead['created_at'])); ?></div>
                        </td>
                        <td>
                            <div class="small text-muted" title="<?php echo $lead['message']; ?>">
                                <?php echo substr($lead['message'], 0, 50) . (strlen($lead['message']) > 50 ? '...' : ''); ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($lead['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                            <?php elseif ($lead['status'] == 'completed'): ?>
                                <span class="badge bg-success rounded-pill">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill"><?php echo ucfirst($lead['status']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="pe-4 text-end text-nowrap">
                            <?php if ($lead['status'] == 'pending'): ?>
                                <a href="?type=leads&action=complete&id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3" title="Mark as Completed"><i class="fas fa-check"></i></a>
                                <a href="?type=leads&action=cancel&id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" title="Mark as Cancelled"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm text-muted rounded-pill" disabled><?php echo ucfirst($lead['status']); ?></button>
                            <?php endif; ?>
                            <a href="mailto:<?php echo $lead['email']; ?>" class="btn btn-sm btn-primary rounded-pill"><i class="fas fa-reply"></i></a>
                        </td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No resource leads found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.bg-soft-blue { background-color: #e7f1ff; }
.nav-pills .nav-link.active { background-color: #007bff; }
.nav-pills .nav-link { color: #666; font-weight: 500; }
</style>

<?php require_once '../includes/admin-footer.php'; ?>
