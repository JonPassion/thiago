<?php
session_start();
include "auth.php";
requireRole('admin');
include "db.php";

$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['student_name'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$class = trim($_POST['class_name'] ?? '');
$contact = trim($_POST['parent_contact'] ?? '');
$password = $_POST['password'] ?? '';

if ($id <= 0 || $name === '') {
    echo "error";
    exit();
}

if ($password !== '') {
    $hashed = db_hash_password($password);
    $ok = db_execute(
        $conn,
        "UPDATE students SET student_name = ?, gender = ?, class_name = ?, parent_contact = ?, password = ? WHERE id = ?",
        'sssssi',
        [$name, $gender, $class, $contact, $hashed, $id]
    );
} else {
    $ok = db_execute(
        $conn,
        "UPDATE students SET student_name = ?, gender = ?, class_name = ?, parent_contact = ? WHERE id = ?",
        'ssssi',
        [$name, $gender, $class, $contact, $id]
    );
}

echo $ok ? "success" : "error";

?>
