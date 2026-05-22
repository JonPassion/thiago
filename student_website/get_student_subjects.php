<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo json_encode(['error' => 'Not a student']);
    exit();
}

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['error' => 'Student ID not set']);
    exit();
}

$student = db_fetch_one(
    $conn,
    'SELECT student_id, class_name FROM students WHERE student_id = ?',
    's',
    [$_SESSION['student_id']]
);

if (!$student || trim($student['class_name'] ?? '') === '') {
    echo json_encode([
        'subjects' => [],
        'class_name' => null,
        'message' => 'No class assigned to your profile yet',
    ]);
    exit();
}

$className = trim($student['class_name']);

$subjects = db_fetch_all(
    $conn,
    "SELECT s.id AS subject_id, s.subject_name, s.subject_code, s.description, s.credits,
            t.teacher_name AS teacher
     FROM subjects s
     LEFT JOIN teachers t ON s.teacher_id = t.id
     WHERE s.class_name = ?
     ORDER BY s.subject_name ASC",
    's',
    [$className]
);

echo json_encode([
    'subjects' => $subjects,
    'class_name' => $className,
]);
