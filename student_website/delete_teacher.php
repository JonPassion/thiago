<?php
session_start();
header('Content-Type: application/json');
include 'auth.php';
requireRole('admin');
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    $data = $_POST;
}

$id = (int)($data['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid teacher id']);
    exit();
}

db_execute(
    $conn,
    'UPDATE classes SET teacher_id = NULL, class_teacher = NULL WHERE teacher_id = ?',
    'i',
    [$id]
);
db_execute($conn, 'UPDATE subjects SET teacher_id = NULL WHERE teacher_id = ?', 'i', [$id]);

$ok = db_execute($conn, 'DELETE FROM teachers WHERE id = ?', 'i', [$id]);

echo json_encode([
    'success' => (bool)$ok,
    'message' => $ok ? 'Teacher deleted successfully' : 'Failed to delete teacher',
]);
