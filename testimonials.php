<?php 
require_once 'config/config.php';
include 'includes/header.php';

$feedback_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_testimonial'])) {
    $name = sanitize($_POST['name']);
    $position = sanitize($_POST['position']);
    $content = sanitize($_POST['content']);
    $rating = (int)$_POST['rating'];

    $stmt = $pdo->prepare("INSERT INTO testimonials (name, position, content, rating, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$name, $position, $content, $rating]);
    $feedback_sent = true;
}
?>

<div class="container section-padding position-relative overflow-hidden">
    <!-- Background Blobs -->
    <div class="shape-blob one" style="top: 0; left: -10%;"></div>
    <div class="shape-blob three" style="bottom: 0; right: -10%;"></div>

    <div class="text-center mb-5 position-relative z-1">
        <h2 class="section-title text-gradient">Client Testimonials</h2>
        <p class="text-muted">What people say about working with me</p>
    </div>

    <!-- Approved Testimonials -->
    <div class="row g-4 mb-5 position-relative z-1">
        <?php
        $stmt = $pdo->query("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY created_at DESC");
        while($testi = $stmt->fetch()):
        ?>
        <div class="col-md-4">
            <div class="card glass-card h-100 border-0 p-4">
                <div class="text-warning mb-3">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="<?php echo $i <= $testi['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-muted mb-4">"<?php echo $testi['content']; ?>"</p>
                <div class="d-flex align-items-center">
                    <img src="uploads/<?php echo $testi['image']; ?>" class="rounded-circle me-3" width="50" height="50" style="object-fit: cover;" onerror="this.src='assets/img/default_user.png'">
                    <div>
                        <h6 class="fw-bold mb-0"><?php echo $testi['name']; ?></h6>
                        <small class="text-muted"><?php echo $testi['position']; ?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Submit Form -->
    <div class="row justify-content-center position-relative z-1">
        <div class="col-lg-7">
            <div class="card glass-card p-5 border-0 rounded-4">
                <h4 class="fw-bold text-center mb-4">Leave a Review</h4>
                <?php if($feedback_sent): ?>
                    <div class="alert alert-success">Your testimonial has been submitted for approval. Thank you!</div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Position/Company</label>
                            <input type="text" name="position" class="form-control">
                        </div>
                        <div class="col-12 mb-3 text-center">
                            <label class="form-label d-block">Rating</label>
                            <div class="rating-input h3">
                                <input type="hidden" name="rating" id="rating_val" value="5">
                                <i class="fas fa-star text-warning rating-star" data-val="1"></i>
                                <i class="fas fa-star text-warning rating-star" data-val="2"></i>
                                <i class="fas fa-star text-warning rating-star" data-val="3"></i>
                                <i class="fas fa-star text-warning rating-star" data-val="4"></i>
                                <i class="fas fa-star text-warning rating-star" data-val="5"></i>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">Your Experience</label>
                            <textarea name="content" class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" name="submit_testimonial" class="btn btn-primary rounded-pill py-3 fw-bold">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.rating-star').forEach(star => {
    star.addEventListener('click', function() {
        const val = this.getAttribute('data-val');
        document.getElementById('rating_val').value = val;
        document.querySelectorAll('.rating-star').forEach(s => {
            s.classList.remove('fas', 'far');
            s.classList.add(s.getAttribute('data-val') <= val ? 'fas' : 'far');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
