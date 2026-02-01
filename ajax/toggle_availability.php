<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireAdmin();

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || !isset($input['available']) || !isset($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

if (!csrf_validate($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'CSRF validation failed']);
    exit;
}

$id = $input['id'];
$available = $input['available'] ? 1 : 0;

try {
    $stmt = $pdo->prepare("UPDATE app_menu SET available = ? WHERE id = ?");
    $stmt->execute([$available, $id]);
    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
