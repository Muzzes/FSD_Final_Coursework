<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireUser();

$table_id = $_GET['table_id'] ?? null;
$user_id = $_SESSION['user']['id'];

if (!$table_id) {
    header("Location: orders.php");
    exit;
}

try {
    // Fetch orders for this specific table and user
    $stmt = $pdo->prepare(
        "SELECT app_orders.*, app_menu.name AS item, app_menu.price 
        FROM app_orders 
        JOIN app_menu ON app_menu.id = app_orders.menu_id 
        WHERE app_orders.user_id = ? AND app_orders.table_id = ? AND app_orders.status != 'completed'
        ORDER BY created_at ASC"
    );
    $stmt->execute([$user_id, $table_id]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

if (empty($orders)) {
    header("Location: orders.php");
    exit;
}

// Check if any order is not PAID
$unpaid = false;
foreach ($orders as $o) {
    if ($o['status'] !== 'paid') {
        $unpaid = true;
        break;
    }
}

if ($unpaid) {
    // Should not reach here due to orders.php check, but for security:
    die("Error: All items must be marked as PAID by admin before checking out.");
}

$total = 0;
foreach ($orders as $o) {
    $total += $o['price'] * $o['quantity'];
}

// Handle final checkout confirmation via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_checkout'])) {
    if (!csrf_validate($_POST['csrf_token'] ?? '')) {
        die("CSRF invalid");
    }

    // Set to completed (clears from active view)
    try {
        $stmt = $pdo->prepare("UPDATE app_orders SET status = 'completed' WHERE user_id = ? AND table_id = ? AND status = 'paid'");
        $stmt->execute([$user_id, $table_id]);
    } catch (PDOException $e) {
        die("Update Error: " . $e->getMessage());
    }

    header("Location: orders.php?success=checked_out");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?= htmlspecialchars($table_id) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">

</head>
<body>
    <div class="container">
        <header class="flex-between p-20">
            <h3 style="margin:0; color:var(--primary)">MnMStop Checkout</h3>
            <a href="orders.php" class="btn btn-secondary">Cancel</a>
        </header>

        <div class="checkout-card">
            <div class="checkout-icon"></div>
            <h1>Final Bill</h1>
            <p class="text-center">Table: <strong><?= htmlspecialchars($table_id) ?></strong></p>

            <div class="bill-details">
                <?php foreach ($orders as $o): ?>
                    <div class="bill-row">
                        <span><?= htmlspecialchars($o['item']) ?> x<?= $o['quantity'] ?></span>
                        <span>Rs <?= number_format((float)$o['price'] * (int)$o['quantity'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="bill-total">
                    <span>Total</span>
                    <span>Rs <?= number_format((float)$total, 2) ?></span>
                </div>
            </div>

            <form method="POST" class="form-card" style="margin: 2rem 0; padding: 1.5rem; max-width: 100%;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <button type="submit" name="confirm_checkout" class="btn" style="width: 100%; padding: 1.2rem; font-size: 1.1rem;">
                    Confirm & Complete Order
                </button>
            </form>
            
            <p style="margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-light);">
                By confirming, you agree that you have received all items.
            </p>
        </div>
    </div>
</body>
</html>
