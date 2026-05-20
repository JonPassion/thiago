<?php
session_start();
include "db.php";

function hasPermission($permission_name) {
    if (!isset($_SESSION['user_role']) || !isset($_SESSION['username'])) {
        return false;
    }

    $role = $_SESSION['user_role'];

    $valid_roles = ['admin', 'teacher', 'student'];
    if (!in_array($role, $valid_roles)) {
        return false;
    }

    if ($role === 'admin') {
        return true;
    }

    global $conn;

    $row = db_fetch_one(
        $conn,
        "SELECT can_view FROM permissions WHERE role = ? AND permission_name = ?",
        'ss',
        [$role, $permission_name]
    );

    return $row && (bool)$row['can_view'];
}

function requirePermission($permission_name) {
    if (!hasPermission($permission_name)) {
        header("HTTP/1.1 403 Forbidden");
        echo "<h1>Access Denied</h1><p>You don't have permission to access this page.</p>";
        session_destroy();
        exit();
    }
}

function getUserPermissions() {
    if (!isset($_SESSION['user_role']) || !isset($_SESSION['username'])) {
        return [];
    }

    $role = $_SESSION['user_role'];

    $valid_roles = ['admin', 'teacher', 'student'];
    if (!in_array($role, $valid_roles)) {
        return [];
    }

    global $conn;
    $permissions = [];

    $rows = db_fetch_all(
        $conn,
        "SELECT permission_name, can_view FROM permissions WHERE role = ?",
        's',
        [$role]
    );

    foreach ($rows as $row) {
        $permissions[$row['permission_name']] = (bool)$row['can_view'];
    }

    return $permissions;
}

?>
