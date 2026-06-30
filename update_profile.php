<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Ensure we only return JSON
header('Content-Type: application/json');
ini_set('display_errors', 0); // Disable HTML error output
error_reporting(E_ALL); // But still log errors

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['userid'];

try {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and sanitize input
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Get current user data
    $stmt = $conn->prepare("SELECT pword, EMAIL FROM tblperson WHERE USER_ID = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Validate inputs
    $errors = [];
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    // Password change validation
    if (!empty($new_password)) {
        if (empty($current_password)) {
            $errors[] = "Current password is required";
        } elseif ($current_password !== $user['pword']) {
            $errors[] = "Current password is incorrect";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "Passwords don't match";
        } elseif (strlen($new_password) < 8) {
            $errors[] = "Password must be at least 8 characters";
        }
    }

    // If validation errors, return them
    if (!empty($errors)) {
        throw new Exception(implode(", ", $errors));
    }

    // Build update query
    $updates = [];
    $params = [];
    $types = "";
    
    // Only update email if changed
    if ($email !== $user['EMAIL']) {
        $updates[] = "EMAIL = ?";
        $params[] = $email;
        $types .= "s";
    }
    
    // Only update password if provided
    if (!empty($new_password)) {
        $updates[] = "pword = ?";
        $params[] = $new_password; // Note: In production, you should hash passwords
        $types .= "s";
    }
    
    // If nothing to update
    if (empty($updates)) {
        echo json_encode(['success' => true, 'message' => 'No changes made']);
        exit();
    }
    
    // Add user ID to params
    $params[] = $user_id;
    $types .= "i";
    
    // Execute update
    $sql = "UPDATE tblperson SET " . implode(", ", $updates) . " WHERE USER_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if (!$stmt->execute()) {
        throw new Exception("Database update failed");
    }
    
    // Prepare response
    $response = [
        'success' => true,
        'message' => 'Profile updated successfully'
    ];
    
    // If password changed, add redirect
    if (!empty($new_password)) {
        $response['redirect'] = 'Login.php';
        session_destroy();
    }
    
    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>