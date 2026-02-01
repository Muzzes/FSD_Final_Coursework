<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireAdmin();

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    if (!csrf_validate($_POST['csrf_token'] ?? '')) die("CSRF failed");
    
    $pdo->prepare("UPDATE app_orders SET status=? WHERE id=?")
        ->execute([$_POST['status'], $_POST['order_id']]);

    header("Location: orders.php");
    exit;
}

// Fetch all active (unpaid) orders
$all_orders = $pdo->query(
    "SELECT app_orders.*, app_users.name as customer, app_menu.name AS item, app_menu.price 
    FROM app_orders
    JOIN app_users ON app_users.id = app_orders.user_id
    JOIN app_menu ON app_menu.id = app_orders.menu_id
    WHERE app_orders.status NOT IN ('paid', 'completed')
    ORDER BY table_id, created_at DESC"
)->fetchAll();

// Group by table
$grouped_orders = [];
foreach ($all_orders as $o) {
    if (!isset($grouped_orders[$o['table_id']])) {
        $grouped_orders[$o['table_id']] = [];
    }
    $grouped_orders[$o['table_id']][] = $o;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Orders - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">
</head>
<body>
    <div class="container">
        <header class="flex-center p-20" style="flex-direction: column; position: relative;">
            <div class="logout-top-right">
                <a href="../auth/logout.php" class="logout-link">Logout</a>
            </div>
            <div class="text-center">
                <h1 class="kitchen-header">Live Kitchen Display</h1>
                <p class="kitchen-subtitle">Monitor and update active orders across all tables.</p>
            </div>
            <div style="display:flex; gap: 10px; margin-top: 1rem;">
                <a href="dashboard.php" class="btn btn-secondary btn-small">Dashboard</a>
                <a href="search_orders.php" class="btn btn-secondary btn-small">Search History</a>
            </div>
        </header>

        <div class="orders-container">
            <?php if (empty($grouped_orders)): ?>
                <div class="text-center p-20" style="margin-top: 3rem;">
                    <h3>Kitchen is quiet...</h3>
                    <p>No active orders at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($grouped_orders as $table_id => $orders): ?>
                    <div class="table-group">
                        <div class="table-header">
                            <h3 class="kitchen-header">Table: <span style="color:var(--primary)"><?= htmlspecialchars($table_id) ?></span></h3>
                            <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-light); text-transform: uppercase;">Active Orders</span>
                        </div>
                        
                        <div class="order-list-header">
                            <span>Item / Customer</span>
                            <span>Status</span>
                            <span>Qty</span>
                            <span>Time</span>
                            <span>Action</span>
                        </div>

                        <?php foreach ($orders as $o): ?>
                            <form method="POST" class="order-item">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                
                                <div class="order-item-title">
                                    <?= htmlspecialchars($o['item']) ?><br>
                                    <span class="customer-tag">User: <?= htmlspecialchars($o['customer']) ?></span>
                                </div>

                                <div>
                                    <select name="status" class="status-pill status-<?= $o['status'] ?>" onchange="this.className='status-pill status-'+this.value">
                                        <option value="pending" <?= $o['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="preparing" <?= $o['status'] == 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                        <option value="delivered" <?= $o['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="paid" <?= $o['status'] == 'paid' ? 'selected' : '' ?>>Mark Paid</option>
                                    </select>
                                </div>

                                <div class="qty-badge">x<?= $o['quantity'] ?></div>
                                <div class="order-time"><?= date('h:i A', strtotime($o['created_at'])) ?></div>
                                
                                <div>
                                    <button type="submit" class="btn btn-small">Update</button>
                                </div>
                            </form>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
