<?php
// includes/functions.php

/**
 * Handle File Upload
 * @param array $file $_FILES['input_name']
 * @param string $destination folder path
 * @param array $allowed_ext allowed extensions
 * @return string|bool filename on success, false on failure
 */
/**
 * Upload File to Cloudinary
 */
function uploadToCloudinary($file) {
    $cloudName = getSetting('cloudinary_cloud_name');
    $apiKey = getSetting('cloudinary_api_key');
    $apiSecret = getSetting('cloudinary_api_secret');

    if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
        return false;
    }

    $timestamp = time();
    $signature = "timestamp=$timestamp$apiSecret";
    $signature = sha1($signature);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.cloudinary.com/v1_1/$cloudName/auto/upload");
    curl_setopt($ch, CURLOPT_POST, 1);
    
    // Determine if it's a video or image for the payload
    $fileData = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
    
    $postData = [
        'file' => $fileData,
        'timestamp' => $timestamp,
        'api_key' => $apiKey,
        'signature' => $signature,
    ];

    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    
    if (isset($result['secure_url'])) {
        return $result['secure_url'];
    }

    return false;
}

function uploadFile($file, $destination = 'uploads/', $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'mp4', 'pdf']) {
    global $pdo;
    if ($file['error'] !== 0) return false;

    // Try Cloudinary first if configured
    $cloudinary_url = uploadToCloudinary($file);
    if ($cloudinary_url) {
        // Record in media library
        try {
            $stmt = $pdo->prepare("INSERT INTO media_library (file_name, file_path, file_type, file_size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$file['name'], $cloudinary_url, $file['type'], $file['size']]);
        } catch (Exception $e) {}
        return $cloudinary_url;
    }

    // Fallback to local upload
    $filename = $file['name'];
    $tmp_path = $file['tmp_name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) return false;

    $new_name = time() . '_' . uniqid() . '.' . $ext;
    $target_path = __DIR__ . '/../' . $destination . $new_name;

    if (move_uploaded_file($tmp_path, $target_path)) {
        // Record in media library
        try {
            $stmt = $pdo->prepare("INSERT INTO media_library (file_name, file_path, file_type, file_size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$filename, $new_name, $file['type'], $file['size']]);
        } catch (Exception $e) {}
        return $new_name;
    }

    return false;
}

/**
 * Log activity for admin
 */
function logActivity($pdo, $action) {
    if (isset($_SESSION['admin_id'])) {
        $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['admin_id'], $action, $_SERVER['REMOTE_ADDR']]);
    }
}
/**
 * Get Correct Image URL (Local or Cloud)
 */
function get_image_url($path) {
    if (empty($path)) return BASE_URL . 'assets/img/placeholder.png';
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return $path;
    }
    return BASE_URL . 'uploads/' . $path;
}

/**
 * Get Active Resume URL
 */
function get_resume_url() {
    $source = getSetting('resume_source', 'local');
    $local = getSetting('resume_path', 'uploads/resume.pdf');
    $drive = getSetting('resume_drive_link');
    $cloudinary = getSetting('resume_cloudinary_link');

    if ($source == 'drive' && !empty($drive)) {
        return $drive;
    } elseif ($source == 'cloudinary' && !empty($cloudinary)) {
        return $cloudinary;
    }
    
    // Default to local
    if (empty($local)) return '#';
    if (filter_var($local, FILTER_VALIDATE_URL)) return $local;
    return BASE_URL . $local;
}
?>
