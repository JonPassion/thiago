<?php
session_start();
header("Content-Type: application/json");
include "db.php";

if (!isset($_SESSION['user_role'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$role = $_SESSION['user_role'];
$rows = db_fetch_all(
    $conn,
    "SELECT permission_name, can_view FROM permissions WHERE role = ?",
    's',
    [$role]
);

$permissions = [];
foreach ($rows as $row) {
    $permissions[$row['permission_name']] = (bool)$row['can_view'];
}

echo json_encode($permissions);

?>
