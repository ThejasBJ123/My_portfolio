<?php 
require_once 'config/config.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
$stmt->execute([$id]);
$cert = $stmt->fetch();

if(!$cert) {
    redirect('certificates.php');
}
?>

<div class="container section-padding">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="certificates.php" class="text-decoration-none">Certificates</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $cert['name']; ?></li>
                </ol>
            </nav>

            <div class="card border-0 shadow-lg overflow-hidden rounded-5 bg-white">
                <div class="row g-0">
                    <!-- Certificate Image Preview -->
                    <div class="col-md-7 bg-light d-flex align-items-center justify-content-center p-4 p-lg-5" style="min-height: 400px;">
                        <div class="certificate-frame shadow-sm bg-white p-2 rounded-3">
                            <img src="uploads/certificates/<?php echo $cert['image_path']; ?>" 
                                 class="img-fluid rounded-2" 
                                 alt="<?php echo $cert['name']; ?>"
                                 style="max-height: 500px; width: auto;"
                                 onerror="this.src='assets/img/placeholder.png'">
                        </div>
                    </div>

                    <!-- Certificate Details -->
                    <div class="col-md-5">
                        <div class="card-body p-4 p-lg-5 h-100 d-flex flex-column justify-content-center text-dark">
                            <div class="mb-4">
                                <span class="badge bg-soft-blue text-primary px-3 py-2 rounded-pill mb-3">
                                    <i class="fas fa-medal me-2"></i> Verified Credential
                                </span>
                                <h1 class="fw-bold mb-2 display-6"><?php echo $cert['name']; ?></h1>
                                <p class="text-muted fs-5 mb-0">Issued by <span class="text-primary fw-bold"><?php echo $cert['platform']; ?></span></p>
                            </div>

                            <hr class="my-4 opacity-50">

                            <div class="mb-5">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-box bg-light rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                        <i class="far fa-calendar-alt text-muted"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">ISSUE DATE</small>
                                        <span class="fw-bold"><?php echo date('F Y', strtotime($cert['issued_date'])); ?></span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="icon-box bg-light rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                        <i class="fas fa-id-card text-muted"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">CREDENTIAL ID</small>
                                        <span class="fw-bold">CERT-<?php echo str_pad($cert['id'], 6, '0', STR_PAD_LEFT); ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-3">
                                <?php if($cert['credential_url']): ?>
                                <a href="<?php echo $cert['credential_url']; ?>" target="_blank" class="btn btn-primary rounded-pill py-3 fw-bold">
                                    Verify Credential <i class="fas fa-external-link-alt ms-2 small"></i>
                                </a>
                                <?php endif; ?>
                                <a href="certificates.php" class="btn btn-outline-dark rounded-pill py-3">
                                    <i class="fas fa-arrow-left me-2"></i> All Certificates
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- More from this platform (Optional) -->
            <?php
            $stmt = $pdo->prepare("SELECT * FROM certificates WHERE platform = ? AND id != ? LIMIT 3");
            $stmt->execute([$cert['platform'], $id]);
            $related = $stmt->fetchAll();
            if($related):
            ?>
            <div class="mt-5 pt-5">
                <h4 class="fw-bold mb-4">Other Certifications from <?php echo $cert['platform']; ?></h4>
                <div class="row g-4">
                    <?php foreach($related as $r): ?>
                    <div class="col-md-4">
                        <a href="certificate-details.php?id=<?php echo $r['id']; ?>" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm hover-up rounded-4 overflow-hidden bg-white">
                                <div class="p-4 text-center">
                                    <img src="uploads/certificates/<?php echo $r['image_path']; ?>" class="img-fluid mb-3" style="height: 60px; object-fit: contain;">
                                    <h6 class="fw-bold text-dark mb-0"><?php echo $r['name']; ?></h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.certificate-frame {
    transition: transform 0.5s ease;
}
.certificate-frame:hover {
    transform: scale(1.02);
}
.bg-soft-blue { background-color: #eef6ff; }
.hover-up { transition: 0.3s; }
.hover-up:hover { transform: translateY(-5px); }
</style>

<?php include 'includes/footer.php'; ?>
