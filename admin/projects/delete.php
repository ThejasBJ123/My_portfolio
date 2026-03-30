<?php
require_once '../../config/config.php';

if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    // Soft delete - move to trash
    $stmt = $pdo->prepare("UPDATE projects SET status = 'trash' WHERE id = ?");
    $stmt->execute([$id]);
    logActivity($pdo, "Moved project ID $id to trash");
}

redirect('index.php');
?>
