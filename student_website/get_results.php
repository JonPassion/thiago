<?php
session_start();
header('Content-Type: application/json');
include 'auth.php';
requireRole(['admin', 'teacher']);
include 'db.php';
require_once 'teacher_marking_helpers.php';

$role = $_SESSION['user_role'] ?? '';

if ($role === 'teacher') {
    $teacherId = get_session_teacher_id();
    $allowedSubjects = teacher_allowed_subject_names($conn, $teacherId);
    $allowedStudents = teacher_allowed_students($conn, $teacherId);

    if ($allowedSubjects === [] || $allowedStudents === []) {
        echo json_encode(['results' => []]);
        exit();
    }

    $studentIds = array_column($allowedStudents, 'student_id');
    $subjectPlaceholders = implode(',', array_fill(0, count($allowedSubjects), '?'));
    $studentPlaceholders = implode(',', array_fill(0, count($studentIds), '?'));

    $types = str_repeat('s', count($allowedSubjects) + count($studentIds));
    $params = array_merge($allowedSubjects, $studentIds);

    $results = db_fetch_all(
        $conn,
        "SELECT r.id, r.student_id, r.subject, r.term, r.marks, r.grade, r.comments, s.student_name
         FROM results r
         LEFT JOIN students s ON r.student_id = s.student_id
         WHERE r.subject IN ($subjectPlaceholders) AND r.student_id IN ($studentPlaceholders)
         ORDER BY r.id DESC",
        $types,
        $params
    );
} else {
    $results = db_fetch_all(
        $conn,
        "SELECT r.id, r.student_id, r.subject, r.term, r.marks, r.grade, r.comments, s.student_name
         FROM results r
         LEFT JOIN students s ON r.student_id = s.student_id
         ORDER BY r.id DESC"
    );
}

echo json_encode(['results' => $results]);
