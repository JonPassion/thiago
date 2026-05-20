<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['role']) || !isset($data['permissions'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$role = $data['role'];
$permissions = $data['permissions'];

foreach ($permissions as $permission) {
    $permission_name = $permission['permission_name'];
    $can_view = $permission['can_view'] ? 1 : 0;

    if (!db_upsert_permission($conn, $role, $permission_name, $can_view)) {
        echo json_encode(['success' => false, 'message' => 'Error updating permissions']);
        exit();
    }
}

echo json_encode(['success' => true, 'message' => 'Permissions updated successfully']);

?>
