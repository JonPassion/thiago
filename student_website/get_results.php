<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole(['admin', 'teacher']);
include "db.php";

$results = db_fetch_all(
    $conn,
    "SELECT r.id, r.student_id, r.subject, r.term, r.marks, r.grade, r.comments, s.student_name
     FROM results r
     LEFT JOIN students s ON r.student_id = s.student_id
     ORDER BY r.id DESC"
);

echo json_encode($results);

?>
