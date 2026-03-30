<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $category = sanitize($_POST['category']);
    $price = (float)$_POST['price'];
    $description = $_POST['description'];
    $preview_url = sanitize($_POST['preview_url']);

    $thumbnail = $product['thumbnail'];
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $thumbnail = uploadFile($_FILES['thumbnail']);
    }

    $upi_id = sanitize($_POST['upi_id']);

    $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, description = ?, thumbnail = ?, preview_url = ?, upi_id = ? WHERE id = ?");
    $stmt->execute([$name, $category, $price, $description, $thumbnail, $preview_url, $upi_id, $id]);
    
    logActivity($pdo, "Updated shop product: $name");
    redirect('index.php');
}

require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold">Edit Product</h4>
    <a href="index.php" class="btn btn-light rounded-pill px-4 border">Back to List</a>
</div>

<div class="card border-0 shadow-sm p-4 text-dark">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Product Name</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo $product['name']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="10"><?php echo $product['description']; ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <input type="text" name="category" class="form-control" required value="<?php echo $product['category']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Price (<?php echo getSetting('currency_symbol', '₹'); ?>)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $product['price']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Current Thumbnail</label>
                    <div class="mb-2">
                        <img src="<?php echo get_image_url($product['thumbnail']); ?>" class="img-fluid rounded border" style="max-height: 150px;">
                    </div>
                    <input type="file" name="thumbnail" class="form-control">
                    <small class="text-muted">Leave empty to keep current thumbnail.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Preview URL</label>
                    <input type="url" name="preview_url" class="form-control" value="<?php echo $product['preview_url']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Custom UPI ID (Optional)</label>
                    <input type="text" name="upi_id" class="form-control" placeholder="Override global UPI setting" value="<?php echo $product['upi_id']; ?>">
                </div>
                <hr>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">
                    <i class="fas fa-save me-2"></i> Update Product
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
