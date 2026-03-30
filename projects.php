<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<div class="container section-padding position-relative overflow-hidden">
    <!-- minimalist look with no blobs -->
    
    <div class="text-center mb-5 position-relative z-1">
        <h2 class="section-title text-gradient">My Projects</h2>
        <p class="text-muted">Explore my latest work, from web applications to AI solutions.</p>
        
        <div class="mt-4 mb-5">
            <button class="btn btn-outline-primary rounded-pill px-4 active mx-1 shadow-sm" data-filter="all">All</button>
            <?php
            $cat_stmt = $pdo->query("SELECT DISTINCT category FROM projects WHERE status != 'trash'");
            while($cat = $cat_stmt->fetch()):
                if(empty($cat['category'])) continue;
            ?>
            <button class="btn btn-outline-primary rounded-pill px-4 mx-1 shadow-sm" data-filter="<?php echo $cat['category']; ?>"><?php echo $cat['category']; ?></button>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="row g-4 position-relative z-1" id="project-gallery">
        <?php
        $stmt = $pdo->query("SELECT * FROM projects WHERE status != 'trash' ORDER BY project_date DESC, created_at DESC");
        $delay = 0;
        while($project = $stmt->fetch()):
        ?>
        <div class="col-md-4 project-item reveal-on-scroll" data-category="<?php echo $project['category']; ?>" style="transition-delay: <?php echo $delay; ?>s;">
            <div class="card glass-card h-100 border-0 overflow-hidden rounded-4 hover-up shadow-sm">
                <div class="position-relative">
                    <img src="<?php echo get_image_url($project['main_image']); ?>" class="card-img-top" alt="<?php echo $project['title']; ?>" style="height: 250px; object-fit: cover;" onerror="this.src='assets/img/placeholder.png'">
                    <div class="overlay d-flex align-items-center justify-content-center">
                        <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-bold">View Case Study</a>
                    </div>
                </div>
                <div class="card-body p-4 text-dark">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-soft-blue text-primary rounded-pill px-3"><?php echo $project['category']; ?></span>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-link btn-sm text-decoration-none text-muted p-0 like-btn me-2" data-id="<?php echo $project['id']; ?>" data-type="project">
                                <i class="<?php echo isset($_COOKIE['liked_project_'.$project['id']]) ? 'fas' : 'far'; ?> fa-heart text-danger"></i> 
                                <span class="like-count"><?php echo $project['likes_count']; ?></span>
                            </button>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-3"><?php echo $project['title']; ?></h5>
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <?php 
                        $tags = explode(',', $project['tech_stack']);
                        foreach(array_slice($tags, 0, 3) as $tag): 
                        ?>
                        <span class="badge bg-light text-muted border-0 small px-2 py-1" style="font-size: 0.7rem;"><?php echo trim($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?php echo !empty($project['project_date']) ? date('M Y', strtotime($project['project_date'])) : date('M Y', strtotime($project['created_at'])); ?></small>
                        <a href="project-details.php?id=<?php echo $project['id']; ?>" class="text-primary text-decoration-none fw-bold small">Details <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php 
        $delay += 0.1;
        endwhile; 
        ?>
    </div>
</div>

<style>
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    opacity: 0;
    transition: 0.3s ease;
    backdrop-filter: blur(5px);
}
.card:hover .overlay { opacity: 1; }
.hover-up { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-up:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelectorAll('[data-filter]');
    const items = document.querySelectorAll('.project-item');

    filters.forEach(filter => {
        filter.addEventListener('click', function() {
            filters.forEach(f => f.classList.remove('active'));
            this.classList.add('active');
            
            const category = this.getAttribute('data-filter');
            items.forEach(item => {
                if(category === 'all' || item.getAttribute('data-category') === category) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
