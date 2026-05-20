<?php
session_start();
include "db.php";

function hasFeeArrears() {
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
        "SELECT fee_status FROM students WHERE student_id = ?",
        's',
        [$student_id]
    );

    if ($row) {
        return ($row['fee_status'] === 'unpaid' || $row['fee_status'] === 'partial');
    }

    return false;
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
