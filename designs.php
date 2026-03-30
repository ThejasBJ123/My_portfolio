<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<div class="container section-padding position-relative overflow-hidden">
    

    <div class="text-center mb-5 position-relative z-1">
        <h2 class="section-title text-gradient"><?php echo getSetting('designs_title', 'Design Showcase'); ?></h2>
        <p class="text-muted"><?php echo getSetting('designs_subtitle', 'A blend of creativity and aesthetics'); ?></p>
        
        <div class="mt-4 mb-5">
            <button class="btn btn-outline-primary rounded-pill px-4 active mx-1 shadow-sm" data-filter="all">All</button>
            <?php
            $cat_stmt = $pdo->query("SELECT DISTINCT category FROM designs WHERE status != 'trash'");
            while($cat = $cat_stmt->fetch()):
            ?>
            <button class="btn btn-outline-primary rounded-pill px-4 mx-1 shadow-sm" data-filter="<?php echo $cat['category']; ?>"><?php echo $cat['category']; ?></button>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="row g-4 position-relative z-1" id="gallery">
        <?php
        $stmt = $pdo->query("SELECT * FROM designs WHERE status != 'trash' ORDER BY id DESC");
        $delay = 0;
        while($design = $stmt->fetch()):
            // Get extra images for lightbox
            $gstmt = $pdo->prepare("SELECT image_path FROM design_images WHERE design_id = ?");
            $gstmt->execute([$design['id']]);
            $gallery = $gstmt->fetchAll();
        ?>
        <div class="col-md-4 design-item reveal-on-scroll" data-category="<?php echo $design['category']; ?>" style="transition-delay: <?php echo $delay; ?>s;">
            <div class="card glass-card h-100 border-0 overflow-hidden rounded-4">
                <div class="position-relative">
                    <img src="<?php echo get_image_url($design['image_url']); ?>" class="card-img-top" alt="<?php echo $design['title']; ?>" style="height: 300px; object-fit: cover;" onerror="this.src='assets/img/placeholder.png'">
                    <div class="overlay d-flex align-items-center justify-content-center">
                        <a href="<?php echo get_image_url($design['image_url']); ?>" class="btn btn-light rounded-circle p-3 mx-1" data-lightbox="gallery-<?php echo $design['id']; ?>"><i class="fas fa-search-plus"></i></a>
                        <?php foreach($gallery as $img): ?>
                            <a href="<?php echo get_image_url($img['image_path']); ?>" class="d-none" data-lightbox="gallery-<?php echo $design['id']; ?>"></a>
                        <?php endforeach; ?>
                    </div>
                    <?php if(!empty($gallery)): ?>
                        <span class="badge bg-primary position-absolute top-0 end-0 m-3"><i class="fas fa-images me-1"></i> +<?php echo count($gallery); ?></span>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4 text-dark">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-soft-blue text-primary"><?php echo $design['category']; ?></span>
                        <button class="btn btn-link btn-sm text-decoration-none text-muted p-0 like-btn" data-id="<?php echo $design['id']; ?>" data-type="design">
                            <i class="<?php echo isset($_COOKIE['liked_design_'.$design['id']]) ? 'fas' : 'far'; ?> fa-heart text-danger me-1"></i> 
                            <span class="like-count"><?php echo $design['likes_count']; ?></span>
                        </button>
                    </div>
                    <h5 class="fw-bold mb-0"><?php echo $design['title']; ?></h5>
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
    background: rgba(0, 123, 255, 0.7);
    opacity: 0;
    transition: 0.3s;
}
.card:hover .overlay { opacity: 1; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelectorAll('[data-filter]');
    const items = document.querySelectorAll('.design-item');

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
