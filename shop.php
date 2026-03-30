<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<div class="container section-padding position-relative overflow-hidden">
    
    <div class="text-center mb-5 position-relative z-1">
        <h2 class="section-title text-gradient">Shop & Resources</h2>
        <p class="text-muted">Premium assets, templates, and source codes</p>
    </div>

    <div class="row g-4 position-relative z-1">
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
        while($product = $stmt->fetch()):
        ?>
        <div class="col-md-4">
            <div class="card glass-card h-100 border-0 overflow-hidden">
                <div class="position-relative">
                    <img src="<?php echo get_image_url($product['thumbnail']); ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-primary px-3 py-2"><?php echo getSetting('currency_symbol', '₹'); ?><?php echo $product['price']; ?></span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <small class="text-primary fw-bold"><?php echo $product['category']; ?></small>
                    <h5 class="fw-bold mt-1"><?php echo $product['name']; ?></h5>
                    <p class="text-muted small my-3"><?php echo substr($product['description'], 0, 100); ?>...</p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary rounded-pill px-4 flex-grow-1" onclick="openBuyModal(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo $product['price']; ?>', '<?php echo $product['upi_id']; ?>')">
                            <i class="fas fa-shopping-bag me-2"></i> Buy Now
                        </button>
                        <?php if($product['preview_url']): ?>
                        <a href="<?php echo $product['preview_url']; ?>" target="_blank" class="btn btn-outline-primary rounded-pill" title="Live Preview"><i class="fas fa-eye"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Buy/Payment Modal -->
<div class="modal fade" id="buyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Secure Checkout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <?php if(getSetting('payment_qr_code')): ?>
                        <img src="<?php echo get_image_url(getSetting('payment_qr_code')); ?>" alt="Payment QR" class="img-fluid rounded border mb-2" style="max-height: 200px;">
                        <p class="small text-muted mb-1">Scan to Pay</p>
                    <?php else: ?>
                        <div class="alert alert-warning small">Admin has not configured a QR Code yet.</div>
                    <?php endif; ?>
                    
                    <div class="bg-light p-2 rounded d-inline-block px-3 border border-1" id="upiIdContainer" style="display: none;">
                        <span class="fw-bold text-dark font-monospace" id="upiIdDisplay"></span>
                        <button type="button" class="btn btn-sm btn-link p-0 ms-2 text-decoration-none" onclick="navigator.clipboard.writeText(document.getElementById('upiIdDisplay').innerText); alert('UPI ID copied!')"><i class="far fa-copy"></i></button>
                    </div>
                </div>

                <form id="orderForm">
                    <input type="hidden" name="product_id" id="productId">
                    <h6 class="fw-bold text-primary mb-3" id="productNameDisplay"></h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Your Email Address</label>
                        <input type="email" name="email" class="form-control rounded-3" required placeholder="To receive the files...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Transaction/Reference ID</label>
                        <input type="text" name="transaction_id" class="form-control rounded-3" required placeholder="e.g. UPI Ref No.">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Payment Screenshot</label>
                        <input type="file" name="screenshot" class="form-control rounded-3" accept="image/*" required>
                        <div class="form-text small">Upload proof of payment to verify your order.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
                        Confirm & Place Order <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    <div id="orderMsg" class="mt-2 text-center small"></div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openBuyModal(id, name, price, upi_id) {
    const productIdInput = document.getElementById('productId');
    const nameDisplay = document.getElementById('productNameDisplay');
    const upiDisplay = document.getElementById('upiIdDisplay');
    const upiContainer = document.getElementById('upiIdContainer');

    if (productIdInput) productIdInput.value = id;
    if (nameDisplay) nameDisplay.innerText = name + ' (' + '<?php echo getSetting('currency_symbol', '₹'); ?>' + price + ')';
    
    // Set UPI ID display
    if (upiDisplay && upiContainer) {
        if (upi_id && upi_id.trim() !== '') {
            upiDisplay.innerText = upi_id;
            upiContainer.style.display = 'inline-block';
        } else {
            // fallback to global setting
            const globalUpi = '<?php echo getSetting('payment_upi_id'); ?>';
            if (globalUpi) {
                upiDisplay.innerText = globalUpi;
                upiContainer.style.display = 'inline-block';
            } else {
                upiContainer.style.display = 'none';
            }
        }
    }
    
    // Initialize and show modal
    const modalEl = document.getElementById('buyModal');
    if (modalEl) {
        const myModal = new bootstrap.Modal(modalEl);
        myModal.show();
    }
}

document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const msg = document.getElementById('orderMsg');
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    
    const formData = new FormData(this);
    
    fetch('api/place_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            msg.className = 'mt-2 text-success fw-bold';
            msg.innerHTML = '<i class="fas fa-check-circle me-1"></i> ' + data.message;
            this.reset();
            setTimeout(() => { bootstrap.Modal.getInstance(document.getElementById('buyModal')).hide(); msg.innerHTML = ''; }, 3000);
        } else {
            msg.className = 'mt-2 text-danger fw-bold';
            msg.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> ' + data.message;
        }
    })
    .catch(err => {
        msg.className = 'mt-2 text-danger';
        msg.innerHTML = 'An error occurred. Please try again.';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
});
</script>

<?php include 'includes/footer.php'; ?>
