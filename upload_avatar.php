<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Disable HTML errors - we want JSON only
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['userid'];

try {
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Check if file was uploaded
    if (!isset($_FILES['avatar']) || !is_uploaded_file($_FILES['avatar']['tmp_name'])) {
        throw new Exception('No file uploaded or invalid upload');
    }

    $file = $_FILES['avatar'];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $upload_errors = [
            1 => 'File exceeds server upload limit',
            2 => 'File exceeds form upload limit',
            3 => 'Partial file upload',
            4 => 'No file was uploaded',
            6 => 'Missing temporary folder',
            7 => 'Failed to write to disk',
            8 => 'File upload stopped by extension'
        ];
        throw new Exception('Upload error: ' . ($upload_errors[$file['error']] ?? 'Unknown error'));
    }

    // Validate file type
    $allowed_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!array_key_exists($mime_type, $allowed_types)) {
        throw new Exception('Only JPG, PNG, GIF, or WEBP images allowed');
    }

    // Validate file size (2MB limit)
    $max_size = 2 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        throw new Exception('Image must be less than 2MB');
    }

    // Set up secure upload directory
    $upload_dir = __DIR__ . '/assets/avatars/';
    
    // Create directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            throw new Exception('Failed to create upload directory');
        }
        // Add extra security - create an index.html to prevent directory listing
        file_put_contents($upload_dir . 'index.html', '<!-- Silent is golden -->');
    }

    // Verify directory is writable
    if (!is_writable($upload_dir)) {
        throw new Exception('Upload directory is not writable');
    }

    // Generate secure filename
    $file_ext = $allowed_types[$mime_type];
    $file_name = 'avatar_' . $user_id . '_' . bin2hex(random_bytes(8)) . '.' . $file_ext;
    $file_path = $upload_dir . $file_name;

    // Validate the image (additional security check)
    if (!getimagesize($file['tmp_name'])) {
        throw new Exception('Invalid image file');
    }

    // Move uploaded file with additional checks
    if (!move_uploaded_file($file['tmp_name'], $file_path)) {
        throw new Exception('Failed to save uploaded file');
    }

    // Update database
    $avatar_url = '/WebManwa/assets/avatars/' . $file_name;
    $stmt = $conn->prepare("UPDATE tblperson SET avatar = ? WHERE USER_ID = ?");
    
    if (!$stmt) {
        unlink($file_path);
        throw new Exception('Database error: ' . $conn->error);
    }
    
    $stmt->bind_param("si", $avatar_url, $user_id);
    
    if (!$stmt->execute()) {
        unlink($file_path);
        throw new Exception('Database error: ' . $stmt->error);
    }

    // Delete old avatar if it exists and isn't default
    $sql = "SELECT avatar FROM tblperson WHERE USER_ID = ?";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $result = $stmt2->get_result();
    $old_avatar = $result->fetch_assoc()['avatar'];
    $stmt2->close();
    
    if ($old_avatar && !str_contains($old_avatar, 'via.placeholder.com')) {
        $old_path = __DIR__ . parse_url($old_avatar, PHP_URL_PATH);
        if (file_exists($old_path)) {
            unlink($old_path);
        }
    }
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Avatar updated successfully!',
        'avatar_url' => $avatar_url
    ]);

} catch (Exception $e) {
    // Return clean error response
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    // Close database connection if it exists
    if (isset($conn)) {
        $conn->close();
    }
}
?>