<?php
session_start();
include "db.php";

function hasOutstandingBalance(): bool {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
        return false;
    }

    if (!isset($_SESSION['student_id'])) {
        return false;
    }

    global $conn;
    $student_id = $_SESSION['student_id'];

    $row = db_fetch_one(
        $conn,
        "SELECT fee_status, total_fees, fees_paid FROM students WHERE student_id = ?",
        's',
        [$student_id]
    );

    if (!$row) {
        return false;
    }

    $total_fees = (float)($row['total_fees'] ?? 0);
    $fees_paid = (float)($row['fees_paid'] ?? 0);
    $balance = max(0, $total_fees - $fees_paid);

    if ($balance > 0) {
        return true;
    }

    return in_array($row['fee_status'] ?? '', ['unpaid', 'partial'], true);
}

/** @deprecated Use hasOutstandingBalance() */
function hasFeeArrears(): bool {
    return hasOutstandingBalance();
}

function denyStudentResultsAccess(bool $asJson = false): void {
    if (!hasOutstandingBalance()) {
        return;
    }

    $fee = getStudentFeeStatus();
    $balance = 0.0;
    if ($fee) {
        $balance = max(0, (float)($fee['total_fees'] ?? 0) - (float)($fee['fees_paid'] ?? 0));
    }

    if ($asJson) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode([
            'error' => 'Results are locked until your outstanding balance is cleared.',
            'locked' => true,
            'balance' => $balance,
            'fee_status' => $fee['fee_status'] ?? 'unpaid',
        ]);
        exit();
    }

    header('Location: student_dashboard.php?results_locked=1');
    exit();
}

function getStudentFeeStatus() {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
        return null;
    }

    if (!isset($_SESSION['student_id'])) {
        return null;
    }

    global $conn;
    $student_id = $_SESSION['student_id'];

    return db_fetch_one(
        $conn,
        "SELECT fee_status, total_fees, fees_paid FROM students WHERE student_id = ?",
        's',
        [$student_id]
    );
}

?>
