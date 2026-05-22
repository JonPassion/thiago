<?php
session_start();
header('Content-Type: application/json');
include 'auth.php';
requireRole('admin');
include 'db.php';

$students = db_fetch_all($conn, 'SELECT * FROM students ORDER BY student_name');
$out = [];
foreach ($students as $row) {
    $row['password_display'] = db_format_password_hash($row['password'] ?? '');
    $out[] = $row;
}
echo json_encode($out);
