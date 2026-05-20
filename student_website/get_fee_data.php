<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$stats = db_fetch_one(
    $conn,
    "SELECT
        COUNT(*) AS total_students,
        SUM(CASE WHEN fee_status = 'paid' THEN 1 ELSE 0 END) AS fully_paid,
        SUM(CASE WHEN fee_status = 'partial' THEN 1 ELSE 0 END) AS partial_payment,
        SUM(CASE WHEN fee_status = 'unpaid' THEN 1 ELSE 0 END) AS unpaid
     FROM students"
);

$students = db_fetch_all(
    $conn,
    "SELECT student_id, student_name, total_fees, fees_paid, fee_status FROM students ORDER BY student_name"
);

echo json_encode([
    'total_students' => (int)($stats['total_students'] ?? 0),
    'fully_paid' => (int)($stats['fully_paid'] ?? 0),
    'partial_payment' => (int)($stats['partial_payment'] ?? 0),
    'unpaid' => (int)($stats['unpaid'] ?? 0),
    'students' => $students,
]);

?>
