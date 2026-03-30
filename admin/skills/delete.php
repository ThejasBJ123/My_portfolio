<?php
require_once '../../config/config.php';

if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->execute([$id]);
    logActivity($pdo, "Deleted skill ID $id");
}

redirect('index.php');
?>
