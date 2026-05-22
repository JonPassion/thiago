<?php
session_start();
include 'auth.php';
requireRole('admin');
require_once 'backup_helpers.php';

$file = basename($_GET['file'] ?? '');

if ($file === '' || !backup_safe_filename($file)) {
    http_response_code(400);
    die('Invalid backup file.');
}

$path = backup_directory() . '/' . $file;

if (!is_file($path)) {
    http_response_code(404);
    die('Backup file not found.');
}

$mime = str_ends_with($file, '.sqlite') ? 'application/x-sqlite3' : 'application/sql';

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;

?>
