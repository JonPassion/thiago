<?php
session_start();
header("Content-Type: application/json");
include "auth.php";
requireRole(['admin', 'teacher']);
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing result ID']);
    exit();
}

$result_id = (int)$data['id'];
$ok = db_execute($conn, "DELETE FROM results WHERE id = ?", 'i', [$result_id]);

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'Result deleted successfully' : 'Error deleting result',
]);

?>
