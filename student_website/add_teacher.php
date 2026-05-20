<?php
session_start();
include "auth.php";
requireRole('admin');
include "db.php";

$name = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$gender = trim($_POST['gender'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($name === '' || $username === '' || $password === '') {
    echo "Error Adding Teacher";
    exit();
}

$hashed = db_hash_password($password);
$ok = db_execute(
    $conn,
    "INSERT INTO teachers (teacher_name, username, password, gender, subject, phone) VALUES (?, ?, ?, ?, ?, ?)",
    'ssssss',
    [$name, $username, $hashed, $gender, $subject, $phone]
);

if ($ok) {
    echo "Teacher Added Successfully";
} else {
    echo "Error Adding Teacher";
}

?>
