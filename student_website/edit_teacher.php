<?php
session_start();
include "auth.php";
requireRole('admin');
include "db.php";

$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$gender = trim($_POST['gender'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($id <= 0 || $name === '' || $username === '') {
    echo "Error updating teacher";
    exit();
}

if ($password !== '') {
    $hashed = db_hash_password($password);
    $ok = db_execute(
        $conn,
        "UPDATE teachers SET teacher_name = ?, username = ?, password = ?, gender = ?, subject = ?, phone = ? WHERE id = ?",
        'ssssssi',
        [$name, $username, $hashed, $gender, $subject, $phone, $id]
    );
} else {
    $ok = db_execute(
        $conn,
        "UPDATE teachers SET teacher_name = ?, username = ?, gender = ?, subject = ?, phone = ? WHERE id = ?",
        'sssssi',
        [$name, $username, $gender, $subject, $phone, $id]
    );
}

if ($ok) {
    echo "Teacher Updated Successfully";
} else {
    echo "Error updating teacher";
}

?>
