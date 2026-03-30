<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<div class="container section-padding position-relative overflow-hidden">
    <!-- Background Blobs
    <div class="shape-blob two" style="top: 0; left: -10%;"></div>
    <div class="shape-blob one" style="bottom: 0; right: -10%;"></div> -->

    <div class="text-center mb-5 position-relative z-1">
        <h2 class="section-title text-gradient">Certifications</h2>
        <p class="text-muted">Badges of honor and continuous learning</p>
    </div>

    <div class="row g-4 position-relative z-1">
        <?php
        $stmt = $pdo->query("SELECT * FROM certificates ORDER BY issued_date DESC");
        while($cert = $stmt->fetch()):
        ?>
        <div class="col-md-4">
            <div class="card glass-card h-100 border-0 text-center p-4">
                <img src="<?php echo get_image_url($cert['image_path']); ?>" class="mx-auto mb-3" alt="<?php echo $cert['name']; ?>" style="width: 80px; height: 80px; object-fit: contain;" onerror="this.src='assets/img/placeholder.png'">
                <h5 class="fw-bold mb-1"><?php echo $cert['name']; ?></h5>
                <p class="text-primary small mb-2"><?php echo $cert['platform']; ?></p>
                <p class="text-muted small mb-4">Issued: <?php echo date('M Y', strtotime($cert['issued_date'])); ?></p>
                <a href="certificate-details.php?id=<?php echo $cert['id']; ?>" class="btn btn-outline-primary rounded-pill btn-sm">View Credential</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
