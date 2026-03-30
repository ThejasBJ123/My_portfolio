<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $transaction_id = filter_input(INPUT_POST, 'transaction_id', FILTER_SANITIZE_STRING);
    
    // Validate File
    if (!$product_id || !$email || !$transaction_id || !isset($_FILES['screenshot'])) {
        echo json_encode(['success' => false, 'message' => 'All fields and screenshot are required.']);
        exit;
    }

    $file = $_FILES['screenshot'];
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file format. Only JPG, PNG, WEBP, and JFIF allowed.']);
        exit;
    }

    // Upload
    $upload_dir = '../uploads/orders/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $filename = 'order_' . time() . '_' . uniqid() . '.' . $ext;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        try {
            // Insert into Database
            $stmt = $pdo->prepare("INSERT INTO orders (product_id, user_email, transaction_id, screenshot, status) VALUES (?, ?, ?, ?, 'pending')");
            $db_path = 'orders/' . $filename; // Relative to uploads/
            $stmt->execute([$product_id, $email, $transaction_id, $db_path]);
            
            echo json_encode(['success' => true, 'message' => 'Order placed successfully! Please wait for admin approval.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload screenshot.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
