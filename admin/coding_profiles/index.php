<?php 
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM coding_profiles WHERE id = ?");
    $stmt->execute([$id]);
    logActivity($pdo, "Deleted coding profile #$id");
    redirect('index.php');
}

// Handle Add
if(isset($_POST['add_profile'])) {
    $platform = sanitize($_POST['platform_name']);
    $url = sanitize($_POST['profile_url']);
    $ranking = sanitize($_POST['ranking']);
    $solved = sanitize($_POST['problems_solved']);
    $badge = sanitize($_POST['badge_text']);
    $icon = sanitize($_POST['icon_class']);
    $bg = sanitize($_POST['bg_color']);
    $text_color = sanitize($_POST['text_color']);
    
    $stmt = $pdo->prepare("INSERT INTO coding_profiles (platform_name, profile_url, ranking, problems_solved, badge_text, icon_class, bg_color, text_color) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$platform, $url, $ranking, $solved, $badge, $icon, $bg, $text_color]);
    
    logActivity($pdo, "Added coding profile: $platform");
    redirect('index.php');
}

require_once '../includes/admin-header.php';

$profiles = $pdo->query("SELECT * FROM coding_profiles ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Coding Profiles</h4>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addProfileModal"><i class="fas fa-plus me-2"></i> Add Profile</button>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Platform</th>
                            <th>Stats</th>
                            <th>Badge</th>
                            <th>Preview</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($profiles as $p): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-box me-2 d-flex align-items-center justify-content-center rounded-circle" style="width:30px; height:30px; background:<?php echo $p['bg_color']; ?>; color:<?php echo $p['text_color']; ?>">
                                        <i class="<?php echo $p['icon_class']; ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?php echo $p['platform_name']; ?></div>
                                        <a href="<?php echo $p['profile_url']; ?>" target="_blank" class="small text-muted text-decoration-none">View Link</a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><strong>Title/Rank:</strong> <?php echo $p['ranking']; ?></div>
                                <div class="small text-muted">Solved: <?php echo $p['problems_solved']; ?></div>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo $p['badge_text']; ?></span></td>
                            <td>
                                <!-- Mini Preview Card -->
                                <div class="card p-2 border-0 shadow-sm" style="width: 120px; background: linear-gradient(135deg, <?php echo $p['bg_color']; ?> 0%, <?php echo $p['bg_color']; ?>dd 100%); color: <?php echo $p['text_color']; ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="<?php echo $p['icon_class']; ?>"></i>
                                        <span class="fw-bold small"><?php echo $p['problems_solved']; ?></span>
                                    </div>
                                    <div class="small fw-bold mt-1 text-truncate"><?php echo $p['platform_name']; ?></div>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this profile? there is no undo.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($profiles)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No coding profiles added yet.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content border-0 rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Add Coding Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Platform Name</label>
                    <input type="text" name="platform_name" class="form-control" placeholder="e.g. LeetCode" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Profile URL</label>
                    <input type="url" name="profile_url" class="form-control" placeholder="https://leetcode.com/u/yourname" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Ranking / Title</label>
                        <input type="text" name="ranking" class="form-control" placeholder="e.g. Top 1.5% or 1650">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Problems Solved</label>
                        <input type="text" name="problems_solved" class="form-control" placeholder="e.g. 450+">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Badge Text</label>
                    <input type="text" name="badge_text" class="form-control" placeholder="e.g. Guardian, 5 Star">
                </div>
                <div class="mb-3">
                    <label class="form-label">Icon Class (FontAwesome)</label>
                    <input type="text" name="icon_class" class="form-control" value="fas fa-code">
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Card Color (Hex)</label>
                        <input type="color" name="bg_color" class="form-control form-control-color w-100" value="#ffa116" title="Choose Card Color">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Text Color (Hex)</label>
                        <input type="color" name="text_color" class="form-control form-control-color w-100" value="#ffffff" title="Choose Text Color">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" name="add_profile" class="btn btn-primary w-100 rounded-pill py-2">Save Profile</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
