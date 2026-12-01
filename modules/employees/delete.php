<?php
require_once '../../config/database.php';
header('Content-Type: application/json');

$id = $_POST['id'] ?? 0;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Employee deleted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Delete failed.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
}
?>