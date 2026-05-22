<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole(['admin', 'teacher']);
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing result ID']);
    exit();
}

$result_id = (int)$data['id'];

if (($_SESSION['user_role'] ?? '') === 'teacher') {
    $teacherId = get_session_teacher_id();
    require_once 'teacher_marking_helpers.php';
    if (!teacher_owns_result($conn, $teacherId, $result_id)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'You can only delete marks for your assigned students and subjects',
        ]);
        exit();
    }
}

$ok = db_execute($conn, 'DELETE FROM results WHERE id = ?', 'i', [$result_id]);

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'Result deleted successfully' : 'Error deleting result',
]);

?>
