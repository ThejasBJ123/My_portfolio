<?php
// config/config.php
require_once 'db.php';
require_once __DIR__ . '/../includes/functions.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Site Base URL (Fully Dynamic Detection)
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script = $_SERVER['SCRIPT_NAME'];
$admin_pos = strpos($script, '/admin');
if ($admin_pos !== false) {
    $dir = substr($script, 0, $admin_pos);
} else {
    $dir = dirname($script);
}
$dir = str_replace('\\', '/', $dir);
$dir = rtrim($dir, '/') . '/';
define('BASE_URL', $protocol . "://" . $host . $dir);

// Fetch Site Settings
$settings = [];
try {
    $stmt = $pdo->query("SELECT meta_key, meta_value FROM site_settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['meta_key']] = $row['meta_value'];
    }
} catch (PDOException $e) {
    // If table doesn't exist yet, use defaults or silence error
}

// Helper functions
function getSetting($key, $default = '') {
    global $settings;
    return isset($settings[$key]) ? $settings[$key] : $default;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}
// Visitor Tracking logic
if (!isset($_SESSION['visited'])) {
    $stmt = $pdo->prepare("INSERT INTO site_settings (meta_key, meta_value) VALUES ('site_visitors', '1') ON DUPLICATE KEY UPDATE meta_value = CAST(meta_value AS UNSIGNED) + 1");
    $stmt->execute();
    $_SESSION['visited'] = true;
}

function get_visitor_count($pdo) {
    $stmt = $pdo->prepare("SELECT meta_value FROM site_settings WHERE meta_key = 'site_visitors'");
    $stmt->execute();
    return (int)($stmt->fetchColumn() ?: 0);
}
?>
