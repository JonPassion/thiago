<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['student_id']) || !isset($data['total_fees'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$student_id = $data['student_id'];
$total_fees = floatval($data['total_fees']);

if (!db_execute(
    $conn,
    "UPDATE students SET total_fees = ? WHERE student_id = ?",
    'ds',
    [$total_fees, $student_id]
)) {
    echo json_encode(['success' => false, 'message' => 'Error setting fee amount']);
    exit();
}

$ok = db_execute(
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
    'success' => $ok,
    'message' => $ok ? 'Fee amount set successfully' : 'Error updating fee status',
]);

?>
