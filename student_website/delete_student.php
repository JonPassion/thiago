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

echo db_execute($conn, "DELETE FROM students WHERE id = ?", 'i', [$id]) ? "success" : "error";

?>
