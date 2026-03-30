<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$id = $_GET['id'] ?? null;
if (!$id) redirect('index.php');

$stmt = $pdo->prepare("SELECT * FROM coding_profiles WHERE id = ?");
$stmt->execute([$id]);
$profile = $stmt->fetch();

if (!$profile) redirect('index.php');

if(isset($_POST['update_profile'])) {
    $platform = sanitize($_POST['platform_name']);
    $url = sanitize($_POST['profile_url']);
    $ranking = sanitize($_POST['ranking']);
    $solved = sanitize($_POST['problems_solved']);
    $badge = sanitize($_POST['badge_text']);
    $icon = sanitize($_POST['icon_class']);
    $bg = sanitize($_POST['bg_color']);
    $text_color = sanitize($_POST['text_color']);
    
    $stmt = $pdo->prepare("UPDATE coding_profiles SET platform_name=?, profile_url=?, ranking=?, problems_solved=?, badge_text=?, icon_class=?, bg_color=?, text_color=? WHERE id=?");
    $stmt->execute([$platform, $url, $ranking, $solved, $badge, $icon, $bg, $text_color, $id]);
    
    logActivity($pdo, "Updated coding profile #$id");
    redirect('index.php');
}

require_once '../includes/admin-header.php';
?>

<div class="mb-4">
    <a href="index.php" class="btn btn-light rounded-pill mb-3"><i class="fas fa-arrow-left me-2"></i> Back to List</a>
    <h4 class="fw-bold">Edit Profile: <?php echo $profile['platform_name']; ?></h4>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Platform Name</label>
                    <input type="text" name="platform_name" class="form-control" value="<?php echo $profile['platform_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Profile URL</label>
                    <input type="url" name="profile_url" class="form-control" value="<?php echo $profile['profile_url']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Ranking / Title</label>
                        <input type="text" name="ranking" class="form-control" value="<?php echo $profile['ranking']; ?>">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Problems Solved</label>
                        <input type="text" name="problems_solved" class="form-control" value="<?php echo $profile['problems_solved']; ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Badge Text</label>
                    <input type="text" name="badge_text" class="form-control" value="<?php echo $profile['badge_text']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Icon Class (FontAwesome)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="<?php echo $profile['icon_class']; ?>"></i></span>
                        <input type="text" name="icon_class" class="form-control" value="<?php echo $profile['icon_class']; ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Card Color (Hex)</label>
                        <input type="color" name="bg_color" class="form-control form-control-color w-100" value="<?php echo $profile['bg_color']; ?>">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Text Color (Hex)</label>
                        <input type="color" name="text_color" class="form-control form-control-color w-100" value="<?php echo $profile['text_color']; ?>">
                    </div>
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" name="update_profile" class="btn btn-primary rounded-pill py-2">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
