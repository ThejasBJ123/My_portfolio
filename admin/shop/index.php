<?php 
require_once __DIR__ . '/../../config/config.php';

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    logActivity($pdo, "Deleted shop product ID: $id");
    redirect('index.php');
}

require_once '../includes/admin-header.php';

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Shop & Resources</h4>
    <a href="add.php" class="btn btn-primary rounded-pill px-4">
        <i class="fas fa-plus me-2"></i> Add Product
    </a>
</div>

<div class="card border-0 shadow-sm overflow-hidden text-dark">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Preview</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $product): ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?php echo get_image_url($product['thumbnail']); ?>" class="rounded" width="50" height="50" style="object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                    </td>
                    <td class="fw-bold"><?php echo $product['name']; ?></td>
                    <td><span class="badge bg-soft-blue text-primary"><?php echo $product['category']; ?></span></td>
                    <td class="fw-bold text-success"><?php echo getSetting('currency_symbol', '₹'); ?><?php echo $product['price']; ?></td>
                    <td class="text-end pe-4">
                        <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary me-2">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($products)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">No products found in the shop.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
