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

$subjects = db_fetch_all(
    $conn,
    "SELECT id AS subject_id, subject_name, description, credits FROM subjects ORDER BY subject_name ASC"
);

echo json_encode(['subjects' => $subjects]);

?>
