<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<!-- Hero / About Intro Section -->
<section class="section-padding overflow-hidden position-relative">
    <!-- Background Blobs removed -->
    <!-- <div class="shape-blob one" style="top: 0; left: -5%;"></div>
    <div class="shape-blob two" style="bottom: 0; right: -5%;"></div> -->

    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <!-- Left Side: Image Container -->
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="about-img-wrapper">
                    <!-- Decorative Background Blob -->
                    <div class="about-blob"></div>
                    
                    <!-- Main Profile Image -->
                    <img src="<?php echo getSetting('about_image', 'assets/img/profile.jpg'); ?>" 
                         class="img-fluid rounded-4 shadow-lg position-relative" 
                         alt="THEJAS BJ"
                         style="width: 100%; height: auto; z-index: 1; border: 1px solid rgba(0,0,0,0.05);">
                    
                    <!-- Floating Experience Badge -->
                    <div class="exp-badge-float animate__animated animate__fadeInUp">
                        <h2 class="fw-bold mb-0 text-dark"><?php echo getSetting('exp_badge', '4+'); ?></h2>
                        <p class="text-muted small mb-0">Years Exp.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Content -->
            <div class="col-lg-7 ps-lg-5">
                <h1 class="about-title-large text-gradient"><?php echo getSetting('about_title', 'Crafting Digital Experiences That Matter'); ?></h1>
                <p class="text-muted fs-5 mb-5"><?php echo getSetting('about_lead', 'This is your About page content. Customize it from the admin panel.'); ?></p>
                
                <div class="d-flex gap-3 mb-5">
                    <a href="contact.php" class="btn btn-primary rounded-pill px-5 py-3 shadow-lg">Let's Talk <i class="fas fa-arrow-right ms-2 small"></i></a>
                    <a href="<?php echo get_resume_url(); ?>" target="_blank" class="btn btn-outline-dark rounded-pill px-5 py-3">Download Resume</a>
                </div>

                <!-- Stats Cards Row -->
                <?php
                $real_project_count = $pdo->query("SELECT count(*) FROM projects WHERE status = 'published'")->fetchColumn();
                $project_offset = (int)getSetting('project_offset', '0');
                $display_projects = $real_project_count + $project_offset;
                ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="about-stat-card">
                            <div class="icon-box bg-soft-blue text-primary">
                                <i class="fas fa-file-code"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0"><?php echo $display_projects; ?>+</h5>
                                <small class="text-muted">Projects</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="about-stat-card">
                            <div class="icon-box" style="background: #fff1f2; color: #e11d48;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0"><?php echo getSetting('client_count', '20+'); ?></h5>
                                <small class="text-muted">Clients</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="about-stat-card">
                            <div class="icon-box" style="background: #f0fdf4; color: #16a34a;">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0"><?php echo get_visitor_count($pdo); ?></h5>
                                <small class="text-muted">Visits</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Transition Wave -->
<div class="header-wave-divider">
    <svg class="header-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
            <path id="gentle-wave-about" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax-header">
            <use xlink:href="#gentle-wave-about" x="48" y="0" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.05)" />
            <use xlink:href="#gentle-wave-about" x="48" y="3" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.03)" />
            <use xlink:href="#gentle-wave-about" x="48" y="5" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.01)" />
            <use xlink:href="#gentle-wave-about" x="48" y="7" fill="#ffffff" />
        </g>
    </svg>
</div>

<style>
.header-wave-divider {
    position: relative;
    width: 100%;
    height: 60px;
    margin-top: -60px;
    z-index: 10;
}
.header-waves {
    width: 100%;
    height: 60px;
}
.parallax-header > use {
    animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
}
.parallax-header > use:nth-child(1) { animation-delay: -2s; animation-duration: 7s; }
.parallax-header > use:nth-child(2) { animation-delay: -3s; animation-duration: 10s; }
.parallax-header > use:nth-child(3) { animation-delay: -4s; animation-duration: 13s; }
.parallax-header > use:nth-child(4) { animation-delay: -5s; animation-duration: 20s; }

body.dark-mode .header-wave-divider g use:last-child {
    fill: #1e293b; /* Match next section background if needed */
}
</style>

<!-- Detailed Bio (Optional) -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-muted fs-6 lh-lg" style="white-space: pre-line;">
                    <?php echo getSetting('about_description', "Add a detailed description about yourself in the admin panel."); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Education & Experience Timeline -->
<section class="section-padding bg-soft-blue">
    <div class="container">
        <div class="row">
            <!-- Education Column -->
            <div class="col-md-6 mb-5 mb-md-0">
                <h2 class="fw-bold mb-5 section-title reveal-on-scroll">Education</h2>
                <div class="timeline ps-2">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM education ORDER BY start_year DESC");
                    while($edu = $stmt->fetch()):
                    ?>
                    <div class="timeline-item pb-5 border-start ps-5 position-relative ms-3 reveal-on-scroll" data-animation="animate__fadeInLeft">
                        <div class="timeline-dot position-absolute start-0 top-0 bg-primary rounded-circle" style="width: 20px; height: 20px; left: -10px !important; border: 4px solid #fff; box-shadow: 0 0 0 2px var(--primary-blue);"></div>
                        <h5 class="fw-bold mb-1"><?php echo $edu['degree']; ?></h5>
                        <div class="text-primary mb-2 fw-medium"><?php echo $edu['institution']; ?></div>
                        <small class="bg-white shadow-sm border rounded-pill px-3 py-1 text-muted mb-2 d-inline-block fw-bold"><?php echo $edu['start_year']; ?> - <?php echo $edu['end_year']; ?></small>
                        <p class="mt-3 text-muted small lh-lg"><?php echo $edu['description']; ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <!-- Experience Column -->
            <div class="col-md-6">
                <h2 class="fw-bold mb-5 section-title reveal-on-scroll" style="transition-delay: 0.2s;">Professional Experience</h2>
                <div class="timeline ps-2">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM experience ORDER BY start_date DESC");
                    while($exp = $stmt->fetch()):
                    ?>
                    <div class="timeline-item pb-5 border-start ps-5 position-relative ms-3 reveal-on-scroll" data-animation="animate__fadeInRight">
                        <div class="timeline-dot position-absolute start-0 top-0 bg-primary rounded-circle" style="width: 20px; height: 20px; left: -10px !important; border: 4px solid #fff; box-shadow: 0 0 0 2px var(--primary-blue);"></div>
                        <h5 class="fw-bold mb-1"><?php echo $exp['position']; ?></h5>
                        <div class="text-primary mb-2 fw-medium"><?php echo $exp['company']; ?></div>
                        <small class="bg-white shadow-sm border rounded-pill px-3 py-1 text-muted mb-2 d-inline-block fw-bold">
                            <?php echo date('M Y', strtotime($exp['start_date'])); ?> - <?php echo $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Present'; ?>
                        </small>
                        <p class="mt-3 text-muted small lh-lg"><?php echo $exp['description']; ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>
