<?php
session_start();
header('Content-Type: application/json');
include 'auth.php';
requireRole('admin');
include 'db.php';

$teachers = db_fetch_all($conn, 'SELECT * FROM teachers ORDER BY id DESC');
$out = [];
foreach ($teachers as $row) {
    $row['password_display'] = db_format_password_hash($row['password'] ?? '');
    $out[] = $row;
}
echo json_encode($out);
