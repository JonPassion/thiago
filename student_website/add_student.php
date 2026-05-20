<?php
session_start();
include "auth.php";
requireRole('admin');
include "db.php";

$student_name = trim($_POST['student_name'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$student_id = trim($_POST['student_id'] ?? '');
$password = $_POST['password'] ?? '';
$class_name = trim($_POST['class_name'] ?? '');
$parent_contact = trim($_POST['parent_contact'] ?? '');

if ($student_name === '' || $student_id === '' || $password === '') {
    echo "error";
    exit();
}

$hashed = db_hash_password($password);
$ok = db_execute(
    $conn,
    "INSERT INTO students (student_name, gender, student_id, password, class_name, parent_contact)
     VALUES (?, ?, ?, ?, ?, ?)",
    'ssssss',
    [$student_name, $gender, $student_id, $hashed, $class_name, $parent_contact]
);

echo $ok ? "success" : "error";

?>
