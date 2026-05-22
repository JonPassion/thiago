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
$status = db_fetch_one(
    $conn,
    "SELECT fee_status, total_fees, fees_paid FROM students WHERE student_id = ?",
    's',
    [$student_id]
);

if (!$status) {
    echo json_encode(['error' => 'Student not found']);
    exit();
}

$total_fees = (float)($status['total_fees'] ?? 0);
$fees_paid = (float)($status['fees_paid'] ?? 0);
$balance = max(0, $total_fees - $fees_paid);
$fee_status = $status['fee_status'] ?? 'unpaid';

echo json_encode([
    'fee_status' => $fee_status,
    'total_fees' => $total_fees,
    'fees_paid' => $fees_paid,
    'balance' => $balance,
    'has_arrears' => $balance > 0 || in_array($fee_status, ['unpaid', 'partial'], true),
]);

?>
