<?php 
require_once 'config/config.php';
include 'includes/header.php';

$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $subject, $message]);
    $message_sent = true;
}
?>

<div class="container section-padding position-relative overflow-hidden">
    

    <div class="row position-relative z-1">
        <div class="col-lg-5">
            <h2 class="section-title"><?php echo getSetting('contact_title', 'Get in Touch'); ?></h2>
            <p class="text-muted mb-5"><?php echo getSetting('contact_intro', "Have a project in mind? Let's talk about it. I'm always open to new opportunities and collaborations."); ?></p>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white p-3 rounded-4"><i class="fas fa-envelope"></i></div>
                </div>
                <div class="ms-4">
                    <h6 class="fw-bold mb-1">Email Me</h6>
                    <p class="text-muted"><?php echo getSetting('email_address', 'contact@thejasbj.com'); ?></p>
                </div>
            </div>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white p-3 rounded-4"><i class="fas fa-phone"></i></div>
                </div>
                <div class="ms-4">
                    <h6 class="fw-bold mb-1">WhatsApp</h6>
                    <p class="text-muted">+<?php echo getSetting('whatsapp_number', '910000000000'); ?></p>
                </div>
            </div>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white p-3 rounded-4"><i class="fas fa-map-marker-alt"></i></div>
                </div>
                <div class="ms-4">
                    <h6 class="fw-bold mb-1">Location</h6>
                    <p class="text-muted"><?php echo getSetting('location', 'India'); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-7 ps-lg-5 mt-5 mt-lg-0">
            <div class="card glass-card p-5 border-0 rounded-4">
                <?php if($message_sent): ?>
                    <div class="alert alert-info">Thank you! Your message has been sent.</div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-3 rounded-3" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Email</label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-3 rounded-3" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold small text-muted">Subject</label>
                            <input type="text" name="subject" class="form-control bg-light border-0 py-3 rounded-3" required>
                        </div>
                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold small text-muted">Message</label>
                            <textarea name="message" class="form-control bg-light border-0 py-3 rounded-3" rows="5" required></textarea>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
