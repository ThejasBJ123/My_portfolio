<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if (!$email) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }

    try {
        // Check if already subscribed
        $stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'You are already subscribed!']);
            exit;
        }

        // Insert new subscriber
        $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
        if ($stmt->execute([$email])) {
            echo json_encode(['success' => true, 'message' => 'Successfully subscribed!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'An error occurred.']);
    }
}
?>
