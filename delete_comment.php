session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['userid']) && $_SESSION['usertype'] === 'admin') {
    $data = json_decode(file_get_contents('php://input'), true);
    $commentId = intval($data['id']);

    // Prepare SQL to delete the comment
    $stmt = $conn->prepare("DELETE FROM TBLRATING WHERE id = ?");
    $stmt->bind_param("i", $commentId);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete comment.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized action.']);
}