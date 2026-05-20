<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$counts = [];

$student_row = db_fetch_one($conn, "SELECT COUNT(*) AS count FROM students");
$counts['students'] = (int)($student_row['count'] ?? 0);

$teacher_row = db_fetch_one($conn, "SELECT COUNT(*) AS count FROM teachers");
$counts['teachers'] = (int)($teacher_row['count'] ?? 0);

$class_row = db_fetch_one($conn, "SELECT COUNT(*) AS count FROM classes");
$counts['classes'] = (int)($class_row['count'] ?? 0);

$subject_row = db_fetch_one($conn, "SELECT COUNT(*) AS count FROM subjects");
$counts['subjects'] = (int)($subject_row['count'] ?? 0);

echo json_encode($counts);

?>
