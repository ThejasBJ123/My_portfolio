<?php 
require_once 'config/config.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if(!$project) redirect('projects.php');

// Helper to get YouTube ID
function getYouTubeId($url) {
    if(!$url) return null;
    preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?v=|(?:embed|v|vi|user|shorts)\/))([^\?&\"'>]+)/", $url, $matches);
    return $matches[1] ?? null;
}

$yt_id = getYouTubeId($project['youtube_link'] ?? $project['video_url'] ?? null);
$main_image_url = get_image_url($project['main_image']);
?>

<div class="container section-padding">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-3"><?php echo $project['title']; ?></h1>
            <nav aria-label="breadcrumb" class="mb-4">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="projects.php">Projects</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $project['category']; ?></li>
              </ol>
            </nav>
            
            <!-- Interactive Gallery -->
            <div class="gallery-container mb-5">
                <div id="media-preview" class="main-preview rounded-4 overflow-hidden shadow-sm mb-3 bg-light position-relative" style="min-height: 400px;">
                    <?php if($yt_id): ?>
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/<?php echo $yt_id; ?>?autoplay=0" title="YouTube video player" frameborder="0" allowfullscreen></iframe>
                        </div>
                    <?php else: ?>
                        <img src="<?php echo $main_image_url; ?>" class="img-fluid w-100 h-100" style="object-fit: contain;" alt="Project Image">
                    <?php endif; ?>
                </div>
                
                <div class="thumbnail-row d-flex gap-2 overflow-auto pb-2 px-1">
                    <!-- YouTube Thumbnail -->
                    <?php if($yt_id): ?>
                    <div class="thumb-item active" onclick="switchMedia('video', '<?php echo $yt_id; ?>', this)">
                        <div class="position-relative">
                            <img src="https://img.youtube.com/vi/<?php echo $yt_id; ?>/mqdefault.jpg" class="rounded-3 border" width="100" height="70" style="object-fit: cover;">
                            <div class="position-absolute top-50 start-50 translate-middle text-white shadow-sm">
                                <i class="fas fa-play-circle fa-lg"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Main Image Thumbnail -->
                    <div class="thumb-item <?php echo !$yt_id ? 'active' : ''; ?>" onclick="switchMedia('image', '<?php echo $main_image_url; ?>', this)">
                        <img src="<?php echo $main_image_url; ?>" class="rounded-3 border" width="100" height="70" style="object-fit: cover;">
                    </div>

                    <!-- Gallery Images -->
                    <?php
                    $gstmt = $pdo->prepare("SELECT * FROM project_images WHERE project_id = ?");
                    $gstmt->execute([$id]);
                    $gallery = $gstmt->fetchAll();
                    foreach($gallery as $img):
                        $img_url = get_image_url($img['image_path']);
                    ?>
                    <div class="thumb-item" onclick="switchMedia('image', '<?php echo $img_url; ?>', this)">
                        <img src="<?php echo $img_url; ?>" class="rounded-3 border" width="100" height="70" style="object-fit: cover;">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="content mt-5">
                <h4 class="fw-bold mb-3 py-2 border-bottom d-inline-block">Project Overview</h4>
                <div class="text-muted fs-5 lh-lg" style="white-space: pre-line;">
                    <?php echo $project['description']; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top rounded-4" style="top: 100px;">
                <h5 class="fw-bold mb-4">Project Details</h5>
                <ul class="list-unstyled">
                    <li class="mb-4">
                        <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Category</small>
                        <span class="fw-bold h6 text-primary"><?php echo $project['category']; ?></span>
                    </li>
                    <li class="mb-4">
                        <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Technologies</small>
                        <div class="mt-2 d-flex flex-wrap gap-2">
                            <?php 
                            $tags = explode(',', $project['tech_stack']);
                            foreach($tags as $tag): 
                                if(empty(trim($tag))) continue;
                            ?>
                            <span class="badge bg-soft-blue text-primary px-3 py-2 rounded-pill font-monospace" style="font-size: 0.75rem;"><i class="fas fa-code-branch me-1 small"></i> <?php echo trim($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </li>
                    <li class="mb-4">
                        <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Published Date</small>
                        <span class="fw-bold text-dark"><i class="far fa-calendar-alt me-2 text-muted"></i> <?php echo date('F d, Y', strtotime($project['created_at'])); ?></span>
                    </li>
                </ul>
                <hr class="my-4 opacity-50">
                <div class="d-grid gap-3">
                    <button class="btn <?php echo isset($_COOKIE['liked_project_'.$id]) ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill py-3 fw-bold like-btn" data-id="<?php echo $id; ?>" data-type="project" <?php echo isset($_COOKIE['liked_project_'.$id]) ? 'disabled' : ''; ?>>
                        <i class="<?php echo isset($_COOKIE['liked_project_'.$id]) ? 'fas' : 'far'; ?> fa-heart me-2 animate__animated <?php echo isset($_COOKIE['liked_project_'.$id]) ? 'animate__heartBeat' : ''; ?>"></i> 
                        <span class="btn-text"><?php echo isset($_COOKIE['liked_project_'.$id]) ? 'Project Liked ('.$project['likes_count'].')' : 'Like Project ('.$project['likes_count'].')'; ?></span>
                    </button>

                    <?php if($project['live_demo']): ?>
                    <a href="<?php echo $project['live_demo']; ?>" target="_blank" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm"><i class="fas fa-external-link-alt me-2"></i> Live Demo</a>
                    <?php endif; ?>

                    <?php if($project['github_link']): ?>
                    <a href="<?php echo $project['github_link']; ?>" target="_blank" class="btn btn-outline-dark rounded-pill py-3 fw-bold"><i class="fab fa-github me-2"></i> Source Code</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchMedia(type, source, element) {
    const preview = document.getElementById('media-preview');
    
    // Add fade out effect
    preview.style.opacity = '0';
    
    setTimeout(() => {
        if (type === 'video') {
            preview.innerHTML = `<div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/${source}?autoplay=1" title="YouTube video player" frameborder="0" allowfullscreen></iframe>
            </div>`;
        } else {
            preview.innerHTML = `<img src="${source}" class="img-fluid w-100 h-100" style="object-fit: contain;" alt="Project Image">`;
        }
        
        // Update active thumbnail
        document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
        element.classList.add('active');
        
        // Fade back in
        preview.style.opacity = '1';
    }, 300);
}
</script>

<style>
.main-preview { transition: opacity 0.3s ease-in-out; }
.thumb-item { cursor: pointer; opacity: 0.6; transition: all 0.3s ease; flex-shrink: 0; }
.thumb-item:hover, .thumb-item.active { opacity: 1; transform: translateY(-2px); }
.thumb-item.active img { border-color: var(--primary-blue) !important; border-width: 2px !important; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.thumbnail-row::-webkit-scrollbar { height: 4px; }
.thumbnail-row::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.bg-soft-blue { background-color: #eef6ff; }
.section-padding { padding-top: 100px; padding-bottom: 100px; }
.like-btn:disabled { opacity: 1 !important; cursor: default; }
</style>

<?php include 'includes/footer.php'; ?>
