<?php 
require_once '../includes/admin-header.php';

$upload_success = false;
$error_msg = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT file_path FROM media_library WHERE id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetch();
    
    if ($file) {
        // Only delete locally if it's not a Cloudinary URL
        if (!filter_var($file['file_path'], FILTER_VALIDATE_URL)) {
            @unlink('../../uploads/' . $file['file_path']);
        }
        $pdo->prepare("DELETE FROM media_library WHERE id = ?")->execute([$id]);
        logActivity($pdo, "Deleted media: " . $file['file_path']);
    }
    redirect('index.php');
}

// Handle Upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['media_file'])) {
    $file = $_FILES['media_file'];
    $cloud_url = uploadFile($file);
    
    if ($cloud_url) {
        $upload_success = $cloud_url;
        logActivity($pdo, "Uploaded media: $cloud_url");
    } else {
        $error_msg = "Failed to upload file. Please check your settings.";
    }
}

// Fetch Library
$media = $pdo->query("SELECT * FROM media_library ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="fas fa-photo-video me-2"></i> Media Storage</h4>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold mb-3">Upload New File</h6>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <input type="file" name="media_file" class="form-control" required>
                    <div class="form-text small">Upload to Cloudinary (if configured) or local storage.</div>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill">
                    <i class="fas fa-cloud-upload-alt me-2"></i> Upload
                </button>
            </form>

            <?php if ($upload_success): ?>
                <div class="alert alert-success mt-3 p-3 small overflow-hidden">
                    <strong>Success!</strong> File uploaded:
                    <div class="input-group mt-2">
                        <input type="text" value="<?php echo $upload_success; ?>" id="copyUrl" class="form-control form-control-sm" readonly>
                        <button class="btn btn-outline-success btn-sm" onclick="copyUrlFunc('copyUrl')">Copy URL</button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_msg): ?>
                <div class="alert alert-danger mt-3 small"><?php echo $error_msg; ?></div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-4">Your Media Storage (<?php echo count($media); ?> items)</h6>
            
            <div class="row g-3">
                <?php if (empty($media)): ?>
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                        <p>No files uploaded yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($media as $item): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card border h-100 shadow-none overflow-hidden position-relative group">
                            <?php 
                            $url = get_image_url($item['file_path']);
                            $ext = strtolower(pathinfo($item['file_path'], PATHINFO_EXTENSION));
                            if (in_array($ext, ['mp4', 'webm', 'ogg'])): ?>
                                <video src="<?php echo $url; ?>" class="card-img-top" style="height: 120px; object-fit: cover;"></video>
                                <div class="position-absolute top-0 start-0 m-2"><span class="badge bg-dark"><i class="fas fa-video"></i></span></div>
                            <?php else: ?>
                                <img src="<?php echo $url; ?>" class="card-img-top" style="height: 120px; object-fit: cover;" onerror="this.src='../../assets/img/placeholder.png'">
                            <?php endif; ?>
                            
                            <div class="card-body p-2 border-top">
                                <div class="small fw-bold text-truncate mb-2" title="<?php echo $item['file_name']; ?>">
                                    <?php echo $item['file_name']; ?>
                                </div>
                                <div class="d-flex gap-1 justify-content-between">
                                    <button class="btn btn-light btn-sm flex-grow-1" onclick="copyUrlFunc('url_<?php echo $item['id']; ?>')">
                                        <i class="fas fa-copy"></i> URL
                                    </button>
                                    <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this file?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                                <input type="text" value="<?php echo $url; ?>" id="url_<?php echo $item['id']; ?>" style="position: absolute; left: -9999px;">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function copyUrlFunc(id) {
    var copyText = document.getElementById(id);
    copyText.select();
    copyText.setSelectionRange(0, 99999); // For mobile devices
    navigator.clipboard.writeText(copyText.value).then(() => {
        alert("URL Copied to clipboard!");
    });
}
</script>

<?php require_once '../includes/admin-footer.php'; ?>
