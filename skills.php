<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<div class="container section-padding position-relative overflow-hidden">
    <!-- Background Blobs Removed -->

    <div class="text-center mb-5 reveal-on-scroll position-relative z-1">
        <h2 class="section-title text-gradient"><?php echo getSetting('skills_title', 'Skills & Expertise'); ?></h2>
        <p class="text-muted"><?php echo getSetting('skills_subtitle', 'My technical toolkit and proficiency levels'); ?></p>
    </div>

    <div class="row g-5 position-relative z-1">
        <?php
        $categories = ['Frontend', 'Backend', 'Tools', 'Other'];
        $delay = 0;
        foreach($categories as $cat):
            $stmt = $pdo->prepare("SELECT * FROM skills WHERE category = ? AND status = 'published' ORDER BY level DESC");
            $stmt->execute([$cat]);
            $skills = $stmt->fetchAll();
            if(!empty($skills)):
        ?>
        <div class="col-md-6 reveal-on-scroll" style="transition-delay: <?php echo $delay; ?>s;">
            <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-code me-2"></i><?php echo $cat; ?></h4>
            <?php foreach($skills as $skill): ?>
            <div class="mb-4 skill-item">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-medium"><?php echo $skill['name']; ?></span>
                    <span class="text-muted counter"><?php echo $skill['level']; ?>%</span>
                </div>
                <div class="progress" style="height: 10px; border-radius: 10px; background-color: #f1f5f9;">
                    <div class="progress-bar" role="progressbar" style="width: 0%; background-color: var(--primary-blue); border-radius: 10px;" data-width="<?php echo $skill['level']; ?>%"></div>
                </div>
                <small class="text-muted mt-1 d-block"><i class="far fa-clock me-1"></i> <?php echo $skill['years_exp']; ?>+ Years Experience</small>
            </div>
            <?php endforeach; ?>
        </div>
        <?php 
            $delay += 0.2;
            endif; 
        endforeach; 
        ?>
    </div>
</div>

<!-- Problem Solving Stats -->
<?php
$coding_profiles = $pdo->query("SELECT * FROM coding_profiles ORDER BY id DESC")->fetchAll();
if(!empty($coding_profiles)):
?>
<section class="section-padding bg-light border-top">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Problem Solving</h2>
            <p class="text-muted">My competitive programming profiles and achievements</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach($coding_profiles as $cp): ?>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="<?php echo $cp['profile_url']; ?>" target="_blank" class="card glass-card text-decoration-none h-100 border-0 overflow-hidden" style="border-radius: 20px;">
                    <div class="card-body p-4 d-flex flex-column align-items-center">
                        <div class="icon-box mb-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px; background-color: <?php echo $cp['bg_color']; ?>; color: <?php echo $cp['text_color']; ?>; font_size: 24px;">
                            <i class="<?php echo $cp['icon_class']; ?> fa-2x"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?php echo $cp['platform_name']; ?></h5>
                        <p class="text-muted small mb-2"><?php echo $cp['badge_text']; ?></p>
                        
                        <div class="mt-2 w-100 pt-3 border-top d-flex justify-content-between text-muted small">
                            <span>Solved</span>
                            <span class="fw-bold text-dark"><?php echo $cp['problems_solved']; ?></span>
                        </div>
                        <div class="w-100 d-flex justify-content-between text-muted small">
                            <span>Rank</span>
                            <span class="fw-bold text-dark"><?php echo $cp['ranking']; ?></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<div>
    <!-- dummy div to maintain structure context if needed, but actually we closed the main container above -->
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Animate Progress Bars on Scroll
    const progressBars = document.querySelectorAll('.progress-bar');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                const width = bar.getAttribute('data-width');
                bar.style.width = width;
                bar.style.transition = 'width 1.5s ease-in-out';
                observer.unobserve(bar);
            }
        });
    }, { threshold: 0.5 });

    progressBars.forEach(bar => observer.observe(bar));
});
</script>

<?php include 'includes/footer.php'; ?>
