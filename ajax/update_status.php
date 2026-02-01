<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireLogin();

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || !isset($input['status']) || !isset($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

if (!csrf_validate($input['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'CSRF validation failed']);
    exit;
}

$order_id = $input['id'];
$status = $input['status'];

// Validate allowed statuses
$allowed_statuses = ['pending', 'preparing', 'delivered', 'paid', 'completed'];
if (!in_array($status, $allowed_statuses)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid status']);
    exit;
}

try {
    // Admins can update any order, users only their own
    $user = $_SESSION['user'];
    if ($user['role'] === 'admin') {
        $stmt = $pdo->prepare("UPDATE app_orders SET status = ? WHERE id = ?");
        $params = [$status, $order_id];
    } else {
        $stmt = $pdo->prepare("UPDATE app_orders SET status = ? WHERE id = ? AND user_id = ?");
        $params = [$status, $order_id, $user['id']];
    }
    
    $stmt->execute($params);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Order not found, no change made, or unauthorized']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
