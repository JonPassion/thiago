<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$teachers = db_fetch_all($conn, "SELECT * FROM teachers ORDER BY id DESC");
echo json_encode($teachers);

?>
