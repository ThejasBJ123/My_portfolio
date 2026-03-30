<?php 
require_once 'config/config.php';
include 'includes/header.php';
?>

<div class="container section-padding position-relative overflow-hidden">
    <!-- Background Blobs
    <div class="shape-blob one" style="top: 0; left: -10%;"></div>
    <div class="shape-blob two" style="bottom: 0; right: -10%;"></div> -->

    <div class="text-center mb-5 position-relative z-1">
        <h2 class="section-title text-gradient">Latest Blog Posts</h2>
        <p class="text-muted">Insights, tutorials, and thoughts on technology</p>
    </div>

    <div class="row g-4 position-relative z-1">
        <?php
        $stmt = $pdo->query("SELECT * FROM blog_posts WHERE status = 'active' OR status = 'published' ORDER BY created_at DESC");
        while($post = $stmt->fetch()):
            $slug = !empty($post['slug']) ? $post['slug'] : $post['id'];
        ?>
        <div class="col-md-4">
            <div class="card glass-card h-100 p-0 border-0 overflow-hidden rounded-4">
                <img src="<?php echo get_image_url($post['image']); ?>" class="card-img-top" alt="<?php echo $post['title']; ?>" style="height: 220px; object-fit: cover;">
                <div class="card-body p-4 text-dark">
                    <div class="d-flex gap-2 mb-2">
                        <?php 
                        $tags = explode(',', $post['tags']);
                        foreach($tags as $tag): 
                        ?>
                        <span class="badge bg-soft-blue text-primary px-3 py-2 rounded-pill"><?php echo trim($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <h5 class="fw-bold mb-3"><?php echo $post['title']; ?></h5>
                    <p class="text-muted small mb-4"><?php echo $post['excerpt'] ? $post['excerpt'] : substr(strip_tags($post['content']), 0, 100).'...'; ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?php echo date('M d, Y', strtotime($post['created_at'])); ?></small>
                        <div class="d-flex align-items-center gap-3">
                            <button class="btn btn-link btn-sm text-decoration-none text-muted p-0 like-btn" data-id="<?php echo $post['id']; ?>" data-type="blog">
                                <i class="<?php echo isset($_COOKIE['liked_blog_'.$post['id']]) ? 'fas' : 'far'; ?> fa-heart text-danger me-1"></i> 
                                <span class="like-count"><?php echo $post['likes_count']; ?></span>
                            </button>
                            <a href="blog-details.php?id=<?php echo $post['id']; ?>" class="text-primary fw-bold text-decoration-none h6 mb-0">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
