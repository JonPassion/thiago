<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['student_id']) || !isset($data['amount'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$student_id = $data['student_id'];
$amount = floatval($data['amount']);
$payment_method = $data['payment_method'] ?? 'cash';
$term = $data['term'] ?? 'Term 1';

if (!db_execute(
    $conn,
    "INSERT INTO fee_payments (student_id, amount, payment_method, term) VALUES (?, ?, ?, ?)",
    'sdss',
    [$student_id, $amount, $payment_method, $term]
)) {
    echo json_encode(['success' => false, 'message' => 'Error recording payment']);
    exit();
}

if (!db_execute(
    $conn,
    "UPDATE students SET fees_paid = fees_paid + ? WHERE student_id = ?",
    'ds',
    [$amount, $student_id]
)) {
    echo json_encode(['success' => false, 'message' => 'Error updating student fees']);
    exit();
}

$statusOk = db_execute(
    $conn,
    "UPDATE students SET fee_status = CASE
        WHEN fees_paid >= total_fees THEN 'paid'
        WHEN fees_paid > 0 THEN 'partial'
        ELSE 'unpaid'
     END WHERE student_id = ?",
    's',
    [$student_id]
);

echo json_encode([
    'success' => $statusOk,
    'message' => $statusOk ? 'Payment recorded successfully' : 'Error updating fee status',
]);

?>
