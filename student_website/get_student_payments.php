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

if (db_is_mysqli($conn)) {
    $dateCol = 'payment_date';
    $check = mysqli_query($conn, "SHOW COLUMNS FROM fee_payments LIKE 'payment_date'");
    if (!$check || mysqli_num_rows($check) === 0) {
        $dateCol = 'created_at';
    }
    $payments = db_fetch_all(
        $conn,
        "SELECT $dateCol AS payment_date, amount, payment_method, term
         FROM fee_payments WHERE student_id = ? ORDER BY $dateCol DESC",
        's',
        [$student_id]
    );
} else {
    $payments = db_fetch_all(
        $conn,
        "SELECT COALESCE(payment_date, created_at) AS payment_date, amount, payment_method, term
         FROM fee_payments WHERE student_id = ? ORDER BY payment_date DESC",
        's',
        [$student_id]
    );
}

echo json_encode(['payments' => $payments]);

?>
