<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || !isset($input['quantity']) || !isset($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

if (!csrf_validate($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'CSRF validation failed']);
    exit;
}

$order_id = $input['id'];
$quantity = (int)$input['quantity'];

if ($quantity < 1) {
    echo json_encode(['status' => 'error', 'message' => 'Quantity must be at least 1']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE app_orders SET quantity = ? WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$quantity, $order_id, $_SESSION['user']['id']]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Order not found or already processed (not pending)']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
