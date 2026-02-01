<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireUser();

$user_id = $_SESSION['user']['id'];

$stmt = $pdo->prepare(
    "SELECT app_orders.*, app_menu.name AS item, app_menu.price
    FROM app_orders
    JOIN app_menu ON app_menu.id = app_orders.menu_id
    WHERE app_orders.user_id = ? AND app_orders.status != 'completed'
    ORDER BY table_id, created_at DESC"
);
$stmt->execute([$user_id]);
$all_orders = $stmt->fetchAll();

// Group orders by table_id and check for unpaid items
$grouped_orders = [];
$unpaid_counts = []; // Cache if table has unpaid items

foreach ($all_orders as $o) {
    if (!isset($grouped_orders[$o['table_id']])) {
        $grouped_orders[$o['table_id']] = [];
        $unpaid_counts[$o['table_id']] = 0;
    }
    $grouped_orders[$o['table_id']][] = $o;
    if ($o['status'] !== 'paid') {
        $unpaid_counts[$o['table_id']]++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Restaurant</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">
</head>
<body>
    <div class="container">
        <header class="flex-between p-20">
            <h1>My Order Summary</h1>
            <div class="nav-links">
                <a href="dashboard.php" class="btn btn-secondary btn-small">Dashboard</a>
                <a href="tables.php" class="btn btn-secondary btn-small">Add More Items</a>
            </div>
        </header>

        <div class="orders-container">
            <?php if (isset($_GET['success']) && $_GET['success'] === 'checked_out'): ?>
                <div class="alert alert-success text-center">
                    Table successfully checked out! Thank you for dining with us.
                </div>
            <?php endif; ?>

            <?php if (empty($grouped_orders)): ?>
                <div class="text-center p-20">
                    <h3>No active orders!</h3>
                    <p>Start ordering by selecting a table or view your history.</p>
                    <a href="tables.php" class="btn">Go to Ordering</a>
                </div>
            <?php else: ?>
                <?php foreach ($grouped_orders as $table_id => $orders): 
                    $is_paid = $unpaid_counts[$table_id] === 0;
                ?>
                    <div class="table-group">
                        <div class="table-header">
                            <div>
                                <h3 class="kitchen-header">Table <span style="color:var(--primary)"><?= htmlspecialchars($table_id) ?></span></h3>
                                <?php if (!$is_paid): ?>
                                    <p style="margin:0; font-size: 0.8rem; color: var(--danger); font-weight: 700;">PAYMENT REQUIRED AT COUNTER</p>
                                <?php endif; ?>
                            </div>
                            <div class="flex-center" style="gap: 1.5rem;">
                                <?php if ($is_paid): ?>
                                    <a href="checkout.php?table_id=<?= urlencode($table_id) ?>" class="btn btn-success btn-small">Finalize Checkout</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-small" disabled title="Pay at counter first" style="opacity: 0.5; cursor: not-allowed;">Waiting for Payment</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="order-list-header user-order-header">
                            <span>Item</span>
                            <span>Status</span>
                            <span>Price</span>
                            <span>Qty</span>
                            <span>Total</span>
                        </div>

                        <?php 
                        $table_total = 0;
                        foreach ($orders as $o): 
                            $item_total = $o['price'] * $o['quantity'];
                            $table_total += $item_total;
                        ?>
                            <div class="order-item" id="order-<?= $o['id'] ?>">
                                <div class="order-item-title">
                                    <?= htmlspecialchars($o['item']) ?>
                                </div>
                                <div>
                                    <select onchange="updateStatus(<?= $o['id'] ?>, this.value)" class="status-pill status-<?= $o['status'] ?>" style="border:none; cursor:pointer;" onmouseenter="this.style.opacity=0.8" onmouseleave="this.style.opacity=1">
                                        <option value="pending" <?= $o['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="preparing" <?= $o['status'] == 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                        <option value="delivered" <?= $o['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="paid" <?= $o['status'] == 'paid' ? 'selected' : '' ?>>Paid</option>
                                    </select>
                                </div>
                                <div style="color: var(--text-muted);">Rs <?= number_format($o['price'], 2) ?></div>
                                <div class="qty-control">
                                    <?php if($o['status'] == 'pending'): ?>
                                        <input type="number" value="<?= $o['quantity'] ?>" min="1" onchange="updateQty(<?= $o['id'] ?>, this.value)" id="qty-<?= $o['id'] ?>">
                                    <?php else: ?>
                                        <span>x<?= $o['quantity'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="order-item-total" id="total-<?= $o['id'] ?>">Rs <?= number_format($item_total, 2) ?></div>
                            </div>
                        <?php endforeach; ?>

                        <div class="table-grand-total">
                            Total Due: <span id="table-total-<?= htmlspecialchars($table_id) ?>">Rs <?= number_format($table_total, 2) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        const CSRF = '<?= csrf_token() ?>';

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.innerText = msg;
            t.style.display = 'block';
            setTimeout(() => t.style.display = 'none', 3000);
        }

        function updateStatus(orderId, newStatus) {
            fetch('../ajax/update_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: orderId,
                    status: newStatus,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast("Status updated!");
                    location.reload();
                } else {
                    showToast(data.message || "Error updating status");
                }
            });
        }

        function updateQty(orderId, newQty) {
            if (newQty < 1) return;

            fetch('../ajax/update_qty.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: orderId,
                    quantity: newQty,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast("Quantity updated!");
                    location.reload(); // Simplest way to recalculate totals
                } else {
                    showToast(data.message || "Error updating quantity");
                }
            });
        }

        function removeOrder(orderId) {
            if (!confirm("Remove this item from your order?")) return;

            fetch('../ajax/remove_item.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: orderId,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast("Item removed!");
                    location.reload();
                } else {
                    showToast(data.message || "Error removing item");
                }
            });
        }
    </script>
</body>
</html>
