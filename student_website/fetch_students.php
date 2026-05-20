<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole('admin');
include "db.php";

$students = db_fetch_all($conn, "SELECT * FROM students");
echo json_encode($students);

?>
