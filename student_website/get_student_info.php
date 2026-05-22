<?php
session_start();
header("Content-Type: application/json");
include "db.php";

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo json_encode(['error' => 'Not a student']);
    exit();
}

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['error' => 'Student ID not set']);
    exit();
}

$student_id = $_SESSION['student_id'];
$student = db_fetch_one(
    $conn,
    "SELECT student_name FROM students WHERE student_id = ?",
    's',
    [$student_id]
);

if ($student) {
    echo json_encode([
        'student_id' => $student_id,
        'student_name' => $student['student_name'],
    ]);
} else {
    echo json_encode(['error' => 'Student not found']);
}

?>
