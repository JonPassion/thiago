<?php
session_start();
include "auth.php";
requireRole('admin');
include "db.php";

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo "error";
    exit();
}

if (db_execute($conn, "DELETE FROM teachers WHERE id = ?", 'i', [$id])) {
    echo "Teacher Deleted Successfully";
} else {
    echo "Error deleting teacher";
}

?>
