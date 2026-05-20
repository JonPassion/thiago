<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$role = $_GET['role'] ?? '';

if ($role === '') {
    echo json_encode([]);
    exit();
}

$permissions = db_fetch_all(
    $conn,
    "SELECT permission_name, can_view FROM permissions WHERE role = ? ORDER BY permission_name",
    's',
    [$role]
);

echo json_encode($permissions);

?>
