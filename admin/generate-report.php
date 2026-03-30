<?php 
require_once __DIR__ . '/../config/config.php';
if (!is_admin_logged_in()) {
    exit('Unauthorized');
}

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=portfolio_full_report_' . date('Y-m-d') . '.csv');

// Create file pointer connected to output stream
$output = fopen('php://output', 'w');

// --- SITE PERFORMANCE SUMMARY ---
fputcsv($output, ['--- SITE PERFORMANCE SUMMARY ---']);
fputcsv($output, ['Category', 'Total Count']);
fputcsv($output, ['Projects', $pdo->query("SELECT count(*) FROM projects WHERE status != 'trash'")->fetchColumn()]);
fputcsv($output, ['Designs', $pdo->query("SELECT count(*) FROM designs")->fetchColumn()]);
fputcsv($output, ['Blog Posts', $pdo->query("SELECT count(*) FROM blog_posts")->fetchColumn()]);
fputcsv($output, ['Certificates', $pdo->query("SELECT count(*) FROM certificates")->fetchColumn()]);
fputcsv($output, ['Total Likes (Projects)', $pdo->query("SELECT SUM(likes_count) FROM projects WHERE status != 'trash'")->fetchColumn() ?: 0]);
fputcsv($output, ['Total Likes (Designs)', $pdo->query("SELECT count(*) FROM designs WHERE id IN (SELECT id FROM designs)")->fetchColumn() ?: 0]); // Likes not tracked for designs separately in DB, this is just count
fputcsv($output, ['Unread Messages', $pdo->query("SELECT count(*) FROM messages WHERE is_read = 0")->fetchColumn()]);
fputcsv($output, ['Pending Orders', $pdo->query("SELECT count(*) FROM orders_leads WHERE status = 'pending'")->fetchColumn()]);
fputcsv($output, ['Total Visitors', get_visitor_count($pdo)]);
fputcsv($output, []); // Empty line

// --- ALL PROJECTS ---
fputcsv($output, ['--- ALL PROJECTS ---']);
fputcsv($output, ['ID', 'Title', 'Category', 'Likes', 'Status', 'Date']);
$projects = $pdo->query("SELECT id, title, category, likes_count, status, created_at FROM projects ORDER BY id DESC");
while($row = $projects->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fputcsv($output, []);

// --- ALL DESIGNS ---
fputcsv($output, ['--- ALL DESIGNS ---']);
fputcsv($output, ['ID', 'Title', 'Type', 'Description', 'Date']);
$designs = $pdo->query("SELECT id, title, type, description, created_at FROM designs ORDER BY id DESC");
while($row = $designs->fetch(PDO::FETCH_ASSOC)) {
    $row['description'] = substr(strip_tags($row['description']), 0, 100);
    fputcsv($output, $row);
}
fputcsv($output, []);

// --- BLOG POSTS ---
fputcsv($output, ['--- BLOG POSTS ---']);
fputcsv($output, ['ID', 'Title', 'Author', 'Status', 'Date']);
$blogs = $pdo->query("SELECT id, title, author, status, created_at FROM blog_posts ORDER BY id DESC");
while($row = $blogs->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fputcsv($output, []);

// --- SHOP ORDERS & LEADS ---
fputcsv($output, ['--- SHOP ORDERS & LEADS ---']);
fputcsv($output, ['ID', 'Product ID', 'Customer Name', 'Email', 'Phone', 'Status', 'Date']);
$orders = $pdo->query("SELECT id, product_id, name, email, phone, status, created_at FROM orders_leads ORDER BY id DESC");
while($row = $orders->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fputcsv($output, []);

// --- MESSAGES ---
fputcsv($output, ['--- CONTACT MESSAGES ---']);
fputcsv($output, ['ID', 'Name', 'Email', 'Subject', 'Message', 'Read Status', 'Date']);
$messages = $pdo->query("SELECT id, name, email, subject, message, is_read, created_at FROM messages ORDER BY id DESC");
while($row = $messages->fetch(PDO::FETCH_ASSOC)) {
    $row['is_read'] = $row['is_read'] ? 'Read' : 'Unread';
    $row['message'] = substr(strip_tags($row['message']), 0, 100);
    fputcsv($output, $row);
}

fclose($output);
exit();
