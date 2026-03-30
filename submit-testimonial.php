<?php 
require_once 'config/config.php';
include 'includes/header.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $position = sanitize($_POST['position']);
    $content = sanitize($_POST['content']);
    $rating = (int)$_POST['rating'];
    $status_val = 'pending';

    // Image upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image_name = time() . '_' . $filename;
            move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image_name);
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO testimonials (name, position, content, image, rating, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $position, $content, $image_name, $rating, $status_val]);
        $message = "Thank you! Your testimonial has been submitted and is awaiting administrator approval.";
        $status = "success";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
        $status = "danger";
    }
}
?>

<div class="container section-padding">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Leave a Testimonial</h2>
                    <p class="text-muted">I'd love to hear about your experience working with me!</p>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $status; ?> rounded-pill px-4" role="alert">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($status != 'success'): ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control rounded-pill px-4 py-3" required placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Position / Company</label>
                        <input type="text" name="position" class="form-control rounded-pill px-4 py-3" required placeholder="CEO at TechCorp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Message</label>
                        <textarea name="content" class="form-control rounded-4 px-4 py-3" rows="5" required placeholder="Tell us about the project and the results..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rating</label>
                        <div class="d-flex gap-3">
                            <?php for($i=3; $i<=5; $i++): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="rating" id="rating<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo $i==5 ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="rating<?php echo $i; ?>">
                                    <?php echo $i; ?> Stars
                                </label>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Your Photo (optional)</label>
                        <input type="file" name="image" class="form-control">
                        <div class="form-text">Square images work best. Max 2MB.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-lg">Submit Testimonial <i class="fas fa-paper-plane ms-2"></i></button>
                </form>
                <?php else: ?>
                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-outline-primary rounded-pill px-5 py-3">Back to Homepage</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
