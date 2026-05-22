<?php
session_start();
header('Content-Type: application/json');
include 'auth.php';
requireRole('admin');
require_once 'backup_helpers.php';

$files = backup_list_files();
foreach ($files as &$file) {
    $file['size_human'] = number_format($file['size'] / 1024, 1) . ' KB';
    $file['created_human'] = date('Y-m-d H:i:s', $file['created']);
}
unset($file);

echo json_encode(['success' => true, 'backups' => $files]);

?>
