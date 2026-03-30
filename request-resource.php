<?php 
require_once 'config/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO orders_leads (product_id, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$id, $name, $email, $phone, $message])) {
            $success = true;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container section-padding">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-block">
                        <img src="<?php echo get_image_url($product['thumbnail']); ?>" class="img-fluid h-100" style="object-fit: cover;" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4 p-lg-5">
                            <?php if ($success): ?>
                                <div class="text-center py-5">
                                    <div class="mb-4">
                                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                                    </div>
                                    <h3 class="fw-bold">Request Sent!</h3>
                                    <p class="text-muted">Thank you for your interest in <strong><?php echo $product['name']; ?></strong>. I'll get back to you shortly via email with the access details.</p>
                                    <a href="shop.php" class="btn btn-primary rounded-pill px-5 mt-3">Back to Shop</a>
                                </div>
                            <?php else: ?>
                                <h4 class="fw-bold mb-1">Request Access</h4>
                                <p class="text-muted mb-4">Fill the form below to inquire about <strong><?php echo $product['name']; ?></strong> (<?php echo getSetting('currency_symbol', '₹'); ?><?php echo $product['price']; ?>)</p>
                                
                                <?php if($error): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>

                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Full Name</label>
                                        <input type="text" name="name" class="form-control" required placeholder="John Doe">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Email Address</label>
                                        <input type="email" name="email" class="form-control" required placeholder="john@example.com">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Phone Number (Optional)</label>
                                        <input type="text" name="phone" class="form-control" placeholder="+91 0000000000">
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold">Message/Requirements</label>
                                        <textarea name="message" class="form-control" rows="3" placeholder="Tell me more about your requirements..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">
                                        Send Request
                                    </button>
                                    <a href="shop.php" class="btn btn-link w-100 text-muted text-decoration-none mt-2 small">Cancel and Return</a>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
