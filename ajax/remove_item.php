<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || !isset($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

if (!csrf_validate($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'CSRF validation failed']);
    exit;
}

$order_id = $input['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM app_orders WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$order_id, $_SESSION['user']['id']]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Order not found or already processed (not pending)']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
