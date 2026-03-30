<?php 
require_once 'config/config.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post) redirect('blog.php');
?>

<div class="container section-padding">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Blog Header -->
            <div class="text-center mb-5">
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <?php 
                    $tags = explode(',', $post['tags']);
                    foreach($tags as $tag): 
                    ?>
                    <span class="badge bg-soft-blue text-primary px-3 py-2 rounded-pill"><?php echo trim($tag); ?></span>
                    <?php endforeach; ?>
                </div>
                <h1 class="fw-bold mb-4 display-4"><?php echo $post['title']; ?></h1>
                <div class="text-muted d-flex align-items-center justify-content-center gap-4">
                    <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                    <span><i class="far fa-user me-1"></i> BY THEJAS BJ</span>
                </div>
            </div>

            <!-- Interactive Gallery -->
            <div class="gallery-container mb-5">
                <div class="main-preview rounded-5 overflow-hidden shadow-sm mb-3 bg-light">
                    <img id="main-img" src="uploads/blog/<?php echo $post['image']; ?>" class="img-fluid w-100" style="max-height: 550px; object-fit: contain;" alt="Blog Image">
                </div>
                
                <div class="thumbnail-row d-flex gap-2 overflow-auto pb-2">
                    <!-- Main Image Thumbnail -->
                    <div class="thumb-item active" onclick="switchPreview('uploads/blog/<?php echo $post['image']; ?>', this)">
                        <img src="uploads/blog/<?php echo $post['image']; ?>" class="rounded-3 border" width="100" height="70" style="object-fit: cover;">
                    </div>

                    <!-- Gallery Images -->
                    <?php
                    $gstmt = $pdo->prepare("SELECT * FROM blog_images WHERE blog_id = ?");
                    $gstmt->execute([$id]);
                    $gallery = $gstmt->fetchAll();
                    foreach($gallery as $img):
                    ?>
                    <div class="thumb-item" onclick="switchPreview('uploads/blog/<?php echo $img['image_path']; ?>', this)">
                        <img src="uploads/blog/<?php echo $img['image_path']; ?>" class="rounded-3 border" width="100" height="70" style="object-fit: cover;">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <script>
            function switchPreview(source, element) {
                const img = document.getElementById('main-img');
                
                // Update active thumbnail
                document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
                element.classList.add('active');

                img.src = source;
            }
            </script>

            <style>
            .thumb-item { cursor: pointer; opacity: 0.6; transition: 0.3s; flex-shrink: 0; }
            .thumb-item:hover, .thumb-item.active { opacity: 1; }
            .thumb-item.active img { border-color: var(--bs-primary) !important; border-width: 2px !important; }
            .thumbnail-row::-webkit-scrollbar { height: 4px; }
            .thumbnail-row::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
            </style>

            <!-- Blog Content -->
            <div class="blog-content text-dark fs-5 lh-lg mb-5">
                <?php echo nl2br($post['content']); ?>
            </div>

            <!-- Footer / Back button -->
            <hr class="my-5">
            <div class="d-flex justify-content-between align-items-center">
                <a href="blog.php" class="btn btn-outline-dark rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i> Back to Blog</a>
                <div class="share-links d-flex gap-3 align-items-center">
                    <span class="text-muted small fw-bold text-uppercase">Share this:</span>
                    <a href="#" class="text-dark"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-dark"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-dark"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.blog-content { max-width: 800px; margin: 0 auto; }
.blog-content p { margin-bottom: 2rem; }
.gallery-item { transition: transform 0.3s ease; cursor: pointer; }
.gallery-item:hover { transform: scale(1.02); }
</style>

<?php include 'includes/footer.php'; ?>
