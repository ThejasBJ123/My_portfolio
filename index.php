<?php 
require_once 'config/config.php';
include 'includes/header.php';

// Fetch Dynamic Data for Homepage
$current_work = $pdo->query("SELECT * FROM experience WHERE end_date IS NULL AND status = 'published' ORDER BY start_date DESC LIMIT 1")->fetch();
$services_data = $pdo->query("SELECT * FROM services WHERE status = 'published' ORDER BY id ASC")->fetchAll();
?>

<!-- Hero Section -->
<?php if(getSetting('show_section_hero', '1') == '1'): ?>
<section class="hero-section position-relative overflow-hidden">
    <!-- Background Blobs removed for minimalist look -->
    <!-- <div class="shape-blob one"></div>
    <div class="shape-blob two"></div> -->

    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge badge-gradient-primary px-3 py-2 mb-3 rounded-pill shadow-sm">Welcome to my universe</span>
                <h1 class="hero-title">
                    <?php 
                    $ht = getSetting('hero_title', "Hi, I'm THEJAS BJ");
                    // Split title to apply gradient to the name part if possible, or just apply to all
                    // For now, let's just use the gradient class on the H1 which is already set in CSS
                    echo $ht; 
                    ?>
                </h1>
                <p class="lead text-muted mb-4 fs-4"><?php echo getSetting('hero_tagline', "I build modern websites & AI solutions"); ?></p>
                
                <?php if($current_work): ?>
                <div class="current-work-badge mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="glass-card d-inline-flex align-items-center px-3 py-2 rounded-pill border shadow-sm">
                        <span class="pulse-dot me-2"></span>
                        <small class="fw-bold text-dark">Currently @ <span class="text-primary"><?php echo $current_work['company']; ?></span></small>
                    </div>
                </div>
                <style>
                .pulse-dot {
                    width: 8px;
                    height: 8px;
                    background-color: var(--primary-color, #007bff);
                    border-radius: 50%;
                    display: inline-block;
                    animation: dot-pulse 2s infinite;
                }
                @keyframes dot-pulse {
                    0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4); }
                    70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
                    100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
                }
                </style>
                <?php endif; ?>

                <!-- Typed Scramble Target -->
                <p class="d-none"><span id="typed-tagline"></span></p>

                <div class="d-flex gap-3">
                    <a href="projects.php" class="btn btn-primary rounded-pill px-5 py-3 shadow-lg fw-bold">View Projects</a>
                    <a href="contact.php" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-bold">Contact Me</a>
                </div>
            </div>
            <div class="col-lg-6 mt-lg-0 text-center d-flex align-items-center justify-content-center" data-aos="fade-left" data-aos-delay="200">
                <!-- Premium Spline 3D Animation -->
                <div class="spline-container glass-card border-0" style="width: 100%; position: relative; overflow: hidden;">
                    <?php 
                    $default_spline = "<iframe src='https://my.spline.design/zerogravityphysicslandingpage-M89ogPAw4jTRibq7fQbiAnGN/' frameborder='0' width='100%' height='100%' style='border-radius: 20px;'></iframe>";
                    echo getSetting('hero_spline', $default_spline); 
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Transition Wave -->
<div class="header-wave-divider">
    <svg class="header-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
            <path id="gentle-wave-header" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax-header">
            <use xlink:href="#gentle-wave-header" x="48" y="0" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.05)" />
            <use xlink:href="#gentle-wave-header" x="48" y="3" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.03)" />
            <use xlink:href="#gentle-wave-header" x="48" y="5" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.01)" />
            <use xlink:href="#gentle-wave-header" x="48" y="7" fill="#ffffff" />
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
    fill: #0f172a;
}
</style>
<?php endif; ?>

<!-- Services Section -->
<?php if(getSetting('show_section_services', '1') == '1'): ?>
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title"><?php echo getSetting('services_title', 'My Services'); ?></h2>
            <p class="text-muted"><?php echo getSetting('services_intro', 'Specializing in high-performance digital solutions'); ?></p>
        </div>
        <div class="row g-4 text-center">
            <?php 
            $delay = 100;
            foreach($services_data as $service): 
            ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="card glass-card p-5 h-100 border-0 service-item-animated position-relative overflow-hidden">
                    <div class="position-absolute top-0 end-0 p-3 service-icon-bg" style="opacity: 0.1;">
                        <i class="<?php echo $service['icon_class']; ?> fa-5x text-primary"></i>
                    </div>
                    <div class="service-icon mb-4">
                        <i class="<?php echo $service['icon_class']; ?> fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3"><?php echo $service['title']; ?></h4>
                    <p class="text-muted"><?php echo nl2br($service['description']); ?></p>
                </div>
            </div>
            <?php 
                $delay += 100;
            endforeach; 
            ?>
        </div>
        <style>
        .service-item-animated {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0, 123, 255, 0.05) !important;
        }
        .service-item-animated:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(0, 123, 255, 0.3) !important;
            box-shadow: 0 20px 40px rgba(0, 123, 255, 0.1) !important;
        }
        .service-item-animated:hover .service-icon {
            animation: icon-bounce 0.5s ease;
        }
        @keyframes icon-bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .service-icon-bg {
            transition: transform 0.6s ease;
        }
        .service-item-animated:hover .service-icon-bg {
            transform: scale(1.2) rotate(-10deg);
            opacity: 0.15 !important;
        }
        </style>
    </div>
</section>
<?php endif; ?>

<!-- Problem Solving Stats -->
<?php
$coding_profiles = $pdo->query("SELECT * FROM coding_profiles ORDER BY id DESC")->fetchAll();
if(!empty($coding_profiles)):
?>
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Problem Solving</h2>
            <p class="text-muted">My competitive programming stats</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach($coding_profiles as $cp): ?>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="<?php echo $cp['profile_url']; ?>" target="_blank" class="card text-decoration-none h-100 border-0 shadow-sm hover-up text-center overflow-hidden" style="border-radius: 20px;">
                    <div class="card-body p-4 d-flex flex-column align-items-center">
                        <div class="icon-box mb-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px; background-color: <?php echo $cp['bg_color']; ?>; color: <?php echo $cp['text_color']; ?>;">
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

<!-- Stats Section -->
<?php
$count_projects = $pdo->query("SELECT count(*) FROM projects WHERE status != 'trash'")->fetchColumn();
$count_designs = $pdo->query("SELECT count(*) FROM designs WHERE status != 'trash'")->fetchColumn();
$count_events = $pdo->query("SELECT count(*) FROM events WHERE status != 'trash'")->fetchColumn();
$count_testimonials = $pdo->query("SELECT count(*) FROM testimonials WHERE status = 'approved'")->fetchColumn();
$count_likes = $pdo->query("SELECT SUM(likes_count) FROM projects WHERE status != 'trash'")->fetchColumn() ?? 0;
$count_visitors = get_visitor_count($pdo);

// Show dynamic data combined with admin offsets
$base_projects = (int)getSetting('base_projects', '0');
$base_designs = (int)getSetting('base_designs', '0');
$base_likes = (int)getSetting('base_likes', '0');
$base_visitors = (int)getSetting('base_visitors', '0');

// Calculate ONLY project likes for the Projects stats box if you want, 
// OR total likes to match the admin dashboard. 
// Given the designs.php page has likes, we should probably include those in "Likes" stat.
$real_project_likes = $pdo->query("SELECT SUM(likes_count) FROM projects WHERE status != 'trash'")->fetchColumn() ?: 0;
$real_design_likes = $pdo->query("SELECT SUM(likes_count) FROM designs WHERE status != 'trash'")->fetchColumn() ?: 0;
$total_real_likes = $real_project_likes + $real_design_likes;
?>
<section class="section-padding bg-soft-blue">
    <div class="container">
        <div class="row g-4 d-flex justify-content-center">
            <div class="col-md-2 col-6" data-aos="zoom-in">
                <div class="counter-box glass-card border-0 p-4 text-center rounded-4 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-gradient mb-1 display-5"><?php echo $count_projects + $base_projects; ?></h2>
                    <p class="text-muted small mb-0 fw-bold">Projects</p>
                </div>
            </div>
            <div class="col-md-2 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="counter-box glass-card border-0 p-4 text-center rounded-4 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-gradient mb-1 display-5"><?php echo $count_designs + $base_designs; ?></h2>
                    <p class="text-muted small mb-0 fw-bold">Designs</p>
                </div>
            </div>
            <div class="col-md-2 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="counter-box glass-card border-0 p-4 text-center rounded-4 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-gradient mb-1 display-5"><?php echo $count_visitors + $base_visitors; ?></h2>
                    <p class="text-muted small mb-0 fw-bold">Visitors</p>
                </div>
            </div>
            <div class="col-md-2 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="counter-box glass-card border-0 p-4 text-center rounded-4 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-gradient mb-1 display-5"><?php echo $count_testimonials; ?></h2>
                    <p class="text-muted small mb-0 fw-bold">Reviews</p>
                </div>
            </div>
            <div class="col-md-2 col-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="counter-box glass-card border-0 p-4 text-center rounded-4 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-gradient mb-1 display-5"><?php echo $total_real_likes + $base_likes; ?></h2>
                    <p class="text-muted small mb-0 fw-bold">Likes</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Project -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title mb-5"><?php echo getSetting('featured_title', 'Recent Highlight'); ?></h2>
        <?php
        // Try getting featured first, then fallback to latest published
        $stmt = $pdo->query("SELECT * FROM projects WHERE status = 'published' AND featured = 1 LIMIT 1");
        $featured = $stmt->fetch();
        
        if(!$featured) {
            $stmt = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY created_at DESC LIMIT 1");
            $featured = $stmt->fetch();
        }

        if($featured):
        ?>
        <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6">
                    <img src="<?php echo get_image_url($featured['main_image']); ?>" class="img-fluid h-100" alt="<?php echo $featured['title']; ?>" style="object-fit: cover; min-height: 400px;" onerror="this.src='assets/img/placeholder.png'">
                </div>
                <div class="col-md-6 p-5 d-flex flex-column justify-content-center bg-white">
                    <span class="badge bg-soft-blue text-primary rounded-pill px-3 py-2 mb-3 align-self-start small"><?php echo $featured['category']; ?></span>
                    <h3 class="fw-bold mb-3"><?php echo $featured['title']; ?></h3>
                    <p class="text-muted mb-4"><?php echo substr(strip_tags($featured['description']), 0, 200); ?>...</p>
                    <div class="d-flex gap-2 flex-wrap mb-4">
                        <?php 
                        $tags = explode(',', $featured['tech_stack']);
                        foreach($tags as $tag): 
                        ?>
                        <span class="badge bg-light text-muted border px-2 py-1"><?php echo trim($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <a href="project-details.php?id=<?php echo $featured['id']; ?>" class="btn btn-primary rounded-pill px-5">Explore Case Study</a>
                        <button class="btn btn-link text-decoration-none text-muted like-btn" data-id="<?php echo $featured['id']; ?>" data-type="project">
                            <i class="<?php echo isset($_COOKIE['liked_project_'.$featured['id']]) ? 'fas' : 'far'; ?> fa-heart text-danger fs-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center p-5 bg-white rounded-4 shadow-sm border border-dashed">
            <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-25"></i>
            <p class="text-muted">No projects found. Use the admin panel to add your work.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Experience Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title"><?php echo getSetting('exp_title', 'Work Experience'); ?></h2>
            <p class="text-muted"><?php echo getSetting('exp_intro', 'My professional journey so far'); ?></p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="timeline shadow-sm bg-white p-5 rounded-5">
                    <?php
                    $experiences = $pdo->query("SELECT * FROM experience ORDER BY start_date DESC")->fetchAll();
                    if(!empty($experiences)):
                        foreach($experiences as $exp):
                    ?>
                    <div class="timeline-item pb-5 border-start ps-5 position-relative ms-3">
                        <div class="timeline-dot position-absolute start-0 top-0 bg-primary rounded-circle" style="width: 20px; height: 20px; left: -10px !important;"></div>
                        <span class="badge bg-soft-blue text-primary mb-2">
                            <?php echo date('M Y', strtotime($exp['start_date'])); ?> - 
                            <?php echo $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Present'; ?>
                        </span>
                        <h4 class="fw-bold mb-1"><?php echo $exp['position']; ?></h4>
                        <h6 class="text-muted mb-3"><i class="fas fa-building me-2"></i><?php echo $exp['company']; ?></h6>
                        <p class="text-muted mb-0"><?php echo nl2br($exp['description']); ?></p>
                    </div>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <p class="text-center mb-0 text-muted italic">Professional experience records are being updated...</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Participated / Events Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Participated & Achievements</h2>
            <p class="text-muted">Hackathons, Events & Special Recognition</p>
        </div>
        <div class="row g-4">
            <?php
            $events = $pdo->query("SELECT * FROM events WHERE status != 'trash' ORDER BY event_date DESC")->fetchAll();
            if(!empty($events)):
                foreach($events as $event):
            ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-up overflow-hidden rounded-4">
                    <img src="<?php echo get_image_url($event['thumbnail']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;" onerror="this.src='assets/img/placeholder.png'">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-primary small fw-bold"><i class="fas fa-calendar-alt me-1"></i> <?php echo date('M Y', strtotime($event['event_date'])); ?></span>
                            <span class="badge bg-light text-muted border"><?php echo $event['role']; ?></span>
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo $event['title']; ?></h5>
                        <p class="text-muted small mb-3"><?php echo nl2br($event['description']); ?></p>
                        <div class="mt-auto pt-3 border-top">
                            <button class="btn btn-link btn-sm text-decoration-none text-muted p-0 like-btn" data-id="<?php echo $event['id']; ?>" data-type="event">
                                <i class="<?php echo isset($_COOKIE['liked_event_'.$event['id']]) ? 'fas' : 'far'; ?> fa-heart text-danger me-1"></i> 
                                <span class="like-count"><?php echo $event['likes_count'] ?? 0; ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-12 text-center py-5 bg-light rounded-4 border-dashed">
                <i class="fas fa-medal fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted">Working on some exciting events! Check back soon.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="section-padding bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What Clients Say</h2>
            <p class="text-muted">Feedback from people I've worked with</p>
            <a href="submit-testimonial.php" class="btn btn-outline-primary btn-sm rounded-pill mt-2">Leave a Testimonial <i class="fas fa-plus ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            <?php
            $testimonials = $pdo->query("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY id DESC LIMIT 3")->fetchAll();
            if(!empty($testimonials)):
                foreach($testimonials as $t):
            ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100 hover-up bg-white">
                    <div class="d-flex align-items-center mb-4">
                        <img src="<?php echo !empty($t['image']) ? get_image_url($t['image']) : 'assets/img/default-avatar.png'; ?>" class="rounded-circle me-3" width="60" height="60" style="object-fit: cover;" onerror="this.src='assets/img/default-avatar.png'">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><?php echo $t['name']; ?></h6>
                            <small class="text-muted"><?php echo $t['position']; ?></small>
                        </div>
                    </div>
                    <p class="text-muted mb-0 italic" style="font-style: italic;">"<?php echo $t['content']; ?>"</p>
                    <div class="mt-4 text-warning">
                        <?php for($i=0; $i<$t['rating']; $i++): ?>
                        <i class="fas fa-star"></i>
                        <?php endfor; ?>
                        <?php for($i=$t['rating']; $i<5; $i++): ?>
                        <i class="far fa-star"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-12 text-center py-5">
                <div class="opacity-25 pb-3"><i class="fas fa-quote-right fa-3x"></i></div>
                <p class="text-muted">No testimonials approved yet. They will appear here once the admin approves them.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Performance Pulse Dashboard -->
<?php
// 1. Fetch Skill Radar Data
$categories = ['Frontend', 'Backend', 'Tools', 'Other'];
$skill_stats = [];
foreach($categories as $cat) {
    $stmt = $pdo->prepare("SELECT AVG(level) as avg_lvl FROM skills WHERE category = ? AND status = 'published'");
    $stmt->execute([$cat]);
    $skill_stats[] = round($stmt->fetch()['avg_lvl'] ?? 0);
}

// 2. Fetch Activity Heatmap Data (Last 12 Months)
$activity_data = [];
$months = [];
for ($i = 11; $i >= 0; $i--) {
    $month_year = date('Y-m', strtotime("-$i months"));
    $display_month = date('M', strtotime("-$i months"));
    $months[] = $display_month;
    
    // Count Projects
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM projects WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $stmt->execute([$month_year]);
    $p_count = $stmt->fetchColumn();
    
    // Count Designs
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM designs WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $stmt->execute([$month_year]);
    $d_count = $stmt->fetchColumn();
    
    // Count Blogs
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $stmt->execute([$month_year]);
    $b_count = $stmt->fetchColumn();
    
    $total_activity = $p_count + $d_count + $b_count;
    $activity_data[] = $total_activity;
}
?>

<section class="section-padding bg-white pt-5 pb-5 border-top position-relative overflow-hidden">
    <!-- <div class="shape-blob one" style="bottom: 0; left: 0;"></div>
    <div class="shape-blob two" style="top: 0; right: 0;"></div> -->
    
    <div class="container position-relative z-1">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title text-gradient">Performance Pulse</h2>
            <p class="text-muted">Automated real-time visualization of my professional growth and productivity.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Radar Chart: Skill Balance -->
            <div class="col-lg-5" data-aos="fade-right">
                <div class="card glass-card border-0 p-4 h-100 rounded-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-bullseye text-primary me-2"></i> Skill Spectrum</h5>
                    <div class="chart-container">
                        <canvas id="skillRadarChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Line Chart: Upload Performance -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="card glass-card border-0 p-4 h-100 rounded-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-bolt text-primary me-2"></i> Productivity Pulse</h5>
                    <div class="chart-container">
                        <canvas id="activityPulseChart"></canvas>
                    </div>
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Upload Intensity (Last 12 Mo)</span>
                            <span class="badge bg-soft-blue text-primary px-3 rounded-pill"><?php echo array_sum($activity_data); ?> Total Entries</span>
                        </div>
                        <div class="intensity-grid">
                            <?php foreach($activity_data as $count): 
                                $level = min(4, ceil($count / 2)); // Dynamic level logic
                            ?>
                                <div class="intensity-cell level-<?php echo $level; ?>" title="<?php echo $count; ?> entries this month"></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <div class="legend-item"><div class="legend-color level-0"></div><span class="text-muted">Low</span></div>
                            <div class="legend-item"><div class="legend-color level-4"></div><span class="text-muted">High</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Skill Radar Chart
    const radarCtx = document.getElementById('skillRadarChart').getContext('2d');
    new Chart(radarCtx, {
        type: 'radar',
        data: {
            labels: <?php echo json_encode($categories); ?>,
            datasets: [{
                label: 'Proficiency',
                data: <?php echo json_encode($skill_stats); ?>,
                backgroundColor: 'rgba(0, 123, 255, 0.2)',
                borderColor: '#007bff',
                borderWidth: 3,
                pointBackgroundColor: '#007bff',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#007bff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    angleLines: { display: true, color: 'rgba(0,0,0,0.05)' },
                    suggestedMin: 0,
                    suggestedMax: 100,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // 2. Activity Pulse Chart
    const lineCtx = document.getElementById('activityPulseChart').getContext('2d');
    const gradient = lineCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0, 123, 255, 0.4)');
    gradient.addColorStop(1, 'rgba(0, 123, 255, 0)');

    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'New Content',
                data: <?php echo json_encode($activity_data); ?>,
                fill: true,
                backgroundColor: gradient,
                borderColor: '#007bff',
                borderWidth: 4,
                tension: 0.4,
                pointRadius: 0,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    displayColors: false
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                    ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 }
                }
            }
        }
    });
});
</script>

<!-- GitHub Contributions Section -->
<?php if(getSetting('show_github_contributions', '1') == '1'): ?>
<section class="section-padding bg-light border-top position-relative overflow-hidden">
    <div class="shape-blob three" style="top: 0; left: 0;"></div>
    <div class="container text-center position-relative z-1">
        <h2 class="section-title text-gradient mb-5">Open Source Impact</h2>
        <div class="github-graph glass-card overflow-hidden p-5 rounded-4 border-0">
            <img src="https://ghchart.rshah.org/<?php echo getSetting('github_username', 'thejasbj'); ?>" alt="GitHub contributions chart" class="img-fluid opacity-75" />
            <p class="mt-4 text-muted small">Real-time GitHub activity synced from <strong>@<?php echo getSetting('github_username', 'thejasbj'); ?></strong></p>
            <div class="mt-3">
                <a href="https://github.com/<?php echo getSetting('github_username', 'thejasbj'); ?>" target="_blank" class="btn btn-primary rounded-pill px-4 btn-sm">
                    <i class="fab fa-github me-2"></i> Follow on GitHub
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<style>
.hover-up { transition: all 0.3s ease; }
.hover-up:hover { transform: translateY(-10px); }
.shadow-inner { box-shadow: inset 0 2px 10px rgba(0,0,0,0.02); }
</style>


<?php include 'includes/footer.php'; ?>

