<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'project';

// Map type to table name
$tables = [
    'project' => 'projects',
    'design' => 'designs',
    'blog' => 'blog_posts',
    'event' => 'events'
];

// Handle backward compatibility for project_id
if (isset($_GET['project_id'])) {
    $id = (int)$_GET['project_id'];
    $type = 'project';
}

if ($id > 0 && array_key_exists($type, $tables)) {
    $table = $tables[$type];
    $cookie_name = 'liked_' . $type . '_' . $id;

    if (!isset($_COOKIE[$cookie_name])) {
        try {
            $stmt = $pdo->prepare("UPDATE $table SET likes_count = likes_count + 1 WHERE id = ?");
            $stmt->execute([$id]);
            
            setcookie($cookie_name, 'true', time() + (86400 * 365), "/");
            
            $stmt = $pdo->prepare("SELECT likes_count FROM $table WHERE id = ?");
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            echo json_encode(['success' => true, 'count' => $count]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Already liked']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
