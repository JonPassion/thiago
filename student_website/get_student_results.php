<?php
session_start();
header("Content-Type: application/json");
include "db.php";
include "check_fee_status.php";

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied: Not a student']);
    exit();
}

if (!isset($_SESSION['student_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied: Student ID not set']);
    exit();
}

denyStudentResultsAccess(true);

$student_id = $_SESSION['student_id'];

if (db_is_mysqli($conn)) {
    $dateCol = 'created_at';
    $check = mysqli_query($conn, "SHOW COLUMNS FROM results LIKE 'created_at'");
    if (!$check || mysqli_num_rows($check) === 0) {
        $rows = db_fetch_all(
            $conn,
            "SELECT subject, term, marks, grade, comments FROM results WHERE student_id = ? ORDER BY id DESC",
            's',
            [$student_id]
        );
        echo json_encode(['results' => $rows]);
        exit();
    }
}

$results = db_fetch_all(
    $conn,
    "SELECT subject, term, marks, grade, comments, created_at
     FROM results WHERE student_id = ? ORDER BY created_at DESC",
    's',
    [$student_id]
);

echo json_encode(['results' => $results]);

?>
