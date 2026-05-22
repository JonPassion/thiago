<?php
session_start();

function requireLogin() {
    if (!isset($_SESSION['user_role']) || !isset($_SESSION['username'])) {
        header("HTTP/1.1 401 Unauthorized");
        echo json_encode(['error' => 'Not logged in']);
        exit();
    }

    $valid_roles = ['admin', 'teacher', 'student'];
    if (!in_array($_SESSION['user_role'], $valid_roles)) {
        session_destroy();
        header("HTTP/1.1 403 Forbidden");
        echo json_encode(['error' => 'Invalid session']);
        exit();
    }
}

function requireRole($allowed_roles) {
    requireLogin();

    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }

    $valid_roles = ['admin', 'teacher', 'student'];
    foreach ($allowed_roles as $role) {
        if (!in_array($role, $valid_roles)) {
            header("HTTP/1.1 403 Forbidden");
            echo json_encode(['error' => 'Invalid role request']);
            exit();
        }
    }

    if (!in_array($_SESSION['user_role'], $allowed_roles)) {
        header("HTTP/1.1 403 Forbidden");
        echo json_encode(['error' => 'Access denied: insufficient privileges']);
        exit();
    }
}

function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

function redirectBasedOnRole() {
    if (!isset($_SESSION['user_role'])) {
        header("Location: login.php");
        exit();
    }

    $role = $_SESSION['user_role'];
    $current_page = basename($_SERVER['PHP_SELF']);

    $admin_pages = [
        'admin.php', 'students.php', 'teachers.php', 'fee_management.php',
        'results_management.php', 'classes.php', 'subjects.php', 'permissions.php',
        'reports.php', 'settings.php', 'teacher_assignments.php', 'attendance.php',
        'get_class_subjects.php', 'assign_class_subjects.php',
        'add_class.php', 'delete_class.php', 'update_class.php',
        'get_settings.php', 'save_settings.php',
    ];

    $teacher_pages = [
        'teacher-dashboard.php', 'results_management.php', 'classes.php', 'subjects.php',
        'attendance.php', 'report_view.php',
        'get_teacher_marking_options.php', 'get_teacher_marking_students.php',
        'get_teacher_attendance_options.php',
        'add_result.php', 'get_results.php', 'delete_result.php',
    ];

    $student_pages = [
        'student_dashboard.php', 'student_results.php', 'student_subjects.php',
        'fee_statement.php', 'student_reports.php', 'report_view.php',
    ];

    $allowed = false;
    if ($role === 'admin' && in_array($current_page, $admin_pages)) {
        $allowed = true;
    } elseif ($role === 'teacher' && in_array($current_page, $teacher_pages)) {
        $allowed = true;
    } elseif ($role === 'student' && in_array($current_page, $student_pages)) {
        $allowed = true;
    }

    if (!$allowed) {
        if ($role === 'admin') {
            header("Location: admin.php");
        } elseif ($role === 'teacher') {
            header("Location: teacher-dashboard.php");
        } elseif ($role === 'student') {
            header("Location: student_dashboard.php");
        }
        exit();
    }
}

function getCurrentUser() {
    if (!isset($_SESSION['user_role'])) {
        return null;
    }

    return [
        'role' => $_SESSION['user_role'],
        'username' => $_SESSION['username'] ?? null,
        'id' => $_SESSION[$_SESSION['user_role'] . '_id'] ?? null,
        'name' => $_SESSION[$_SESSION['user_role'] . '_name'] ?? null,
    ];
}

?>
