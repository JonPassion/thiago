<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole(['admin', 'teacher']);
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['student_id']) || !isset($data['subject']) || !isset($data['marks'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

$student_id = $data['student_id'];
$subject = $data['subject'];
$term = $data['term'] ?? '';
$marks = floatval($data['marks']);
$comments = $data['comments'] ?? '';

$grade = 'F';
if ($marks >= 90) {
    $grade = 'A';
} elseif ($marks >= 80) {
    $grade = 'B';
} elseif ($marks >= 70) {
    $grade = 'C';
} elseif ($marks >= 60) {
    $grade = 'D';
}

$ok = db_execute(
    $conn,
    "INSERT INTO results (student_id, subject, term, marks, grade, comments) VALUES (?, ?, ?, ?, ?, ?)",
    'sssdss',
    [$student_id, $subject, $term, $marks, $grade, $comments]
);

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'Result added successfully' : 'Error adding result',
]);

?>
