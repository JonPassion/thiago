<?php
session_start();
header('Content-Type: application/json');
include 'auth.php';
requireRole('admin');
require_once 'backup_helpers.php';

$result = backup_create();
echo json_encode($result);

?>
