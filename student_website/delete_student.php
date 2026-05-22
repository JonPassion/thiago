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
    echo json_encode(['success' => false, 'message' => 'Invalid student id']);
    exit();
}

$student = db_fetch_one($conn, 'SELECT student_id FROM students WHERE id = ?', 'i', [$id]);
if (!$student) {
    echo json_encode(['success' => false, 'message' => 'Student not found']);
    exit();
}

$sid = $student['student_id'];
db_execute($conn, 'DELETE FROM fee_payments WHERE student_id = ?', 's', [$sid]);
db_execute($conn, 'DELETE FROM results WHERE student_id = ?', 's', [$sid]);
db_execute($conn, 'DELETE FROM attendance WHERE student_id = ?', 's', [$sid]);

$ok = db_execute($conn, 'DELETE FROM students WHERE id = ?', 'i', [$id]);

echo json_encode([
    'success' => (bool)$ok,
    'message' => $ok ? 'Student deleted successfully' : 'Failed to delete student',
]);
