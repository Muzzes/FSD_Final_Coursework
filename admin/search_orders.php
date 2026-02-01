<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireAdmin();

$search_user = $_GET['user'] ?? '';
$search_status = $_GET['status'] ?? '';
$search_date_start = $_GET['date_start'] ?? '';
$search_date_end = $_GET['date_end'] ?? '';
$search_table = $_GET['table'] ?? '';

// Build dynamic query
$conditions = [];
$params = [];

if (!empty($search_user)) {
    $conditions[] = "app_users.name LIKE ?";
    $params[] = "%{$search_user}%";
}

if (!empty($search_status)) {
    $conditions[] = "app_orders.status = ?";
    $params[] = $search_status;
}

if (!empty($search_date_start)) {
    $conditions[] = "DATE(app_orders.created_at) >= ?";
    $params[] = $search_date_start;
}

if (!empty($search_date_end)) {
    $conditions[] = "DATE(app_orders.created_at) <= ?";
    $params[] = $search_date_end;
}

if (!empty($search_table)) {
    $conditions[] = "app_orders.table_id = ?";
    $params[] = $search_table;
}

$where_clause = '';
if (count($conditions) > 0) {
    $where_clause = "WHERE " . implode(" AND ", $conditions);
}

$sql = "SELECT app_orders.*, app_users.name as customer_name, app_menu.name AS item_name, app_menu.price
        FROM app_orders
        JOIN app_users ON app_users.id = app_orders.user_id
        JOIN app_menu ON app_menu.id = app_orders.menu_id
        $where_clause
        ORDER BY app_orders.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

// Calculate Totals
$total_revenue = 0;
foreach($results as $r) {
    $total_revenue += $r['price'] * $r['quantity'];
}

// Handle Clear History
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_history'])) {
    if (!csrf_validate($_POST['csrf_token'] ?? '')) die("CSRF validation failed");
    
    // Delete only COMPLETED or PAID orders (Safe history)
    $stmt = $pdo->prepare("DELETE FROM app_orders WHERE status IN ('completed', 'paid')");
    $stmt->execute();
    $deleted_count = $stmt->rowCount();
    
    header("Location: search_orders.php?cleared=$deleted_count");
    exit;
}

// Fetch all unique tables for the dropdown
$tables = $pdo->query("SELECT DISTINCT table_id FROM app_orders ORDER BY table_id")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History Search - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">

</head>
<body>
    <div class="container">
        <header class="flex-center p-20" style="flex-direction: column; position: relative;">
            <div class="logout-top-right">
                <a href="../auth/logout.php" class="logout-link">Logout</a>
            </div>
            <div>
                <h1 style="margin:0;">Order History & Analytics</h1>
                <p style="margin:0; opacity: 0.6;">Search through past orders and track revenue.</p>
            </div>
            <div style="display:flex; gap: 10px;">
                <form method="POST" onsubmit="return confirm('CRITICAL: This will PERMANENTLY delete all Completed and Paid orders. This action cannot be undone. Proceed?');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" name="clear_history" class="btn btn-danger btn-small">Clear Completed History</button>
                </form>
                <a href="orders.php" class="btn btn-secondary btn-small">Active Orders</a>
                <a href="dashboard.php" class="btn btn-secondary btn-small">Dashboard</a>
            </div>
        </header>

        <?php if (isset($_GET['cleared'])): ?>
            <div class="alert alert-success text-center">
                Successfully wiped <?= intval($_GET['cleared']) ?> historical records.
            </div>
        <?php endif; ?>

        <!-- Search Filters -->
        <div class="search-card">
            <form method="GET" class="filter-grid form-card" style="max-width: 100%; margin: 0 0 2rem;">
                <div>
                    <label>Customer Name</label>
                    <input type="text" name="user" value="<?= htmlspecialchars($search_user) ?>" placeholder="Search name..." list="customer-list">
                    <datalist id="customer-list">
                        <?php 
                        $all_cust = $pdo->query("SELECT name FROM app_users WHERE role='user'")->fetchAll(PDO::FETCH_COLUMN);
                        foreach($all_cust as $name): ?>
                            <option value="<?= htmlspecialchars($name) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>

                <div>
                    <label>Table</label>
                    <select name="table">
                        <option value="">All Tables</option>
                        <?php foreach($tables as $t): ?>
                            <option value="<?= $t ?>" <?= $search_table == $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" <?= $search_status == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="preparing" <?= $search_status == 'preparing' ? 'selected' : '' ?>>Preparing</option>
                        <option value="delivered" <?= $search_status == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                        <option value="paid" <?= $search_status == 'paid' ? 'selected' : '' ?>>Paid</option>
                        <option value="completed" <?= $search_status == 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>

                <div>
                    <label>Start Date</label>
                    <input type="date" name="date_start" value="<?= htmlspecialchars($search_date_start) ?>">
                </div>

                <div>
                    <label>End Date</label>
                    <input type="date" name="date_end" value="<?= htmlspecialchars($search_date_end) ?>">
                </div>

                <div style="display:flex; gap: 10px;">
                    <button type="submit" class="btn" style="flex:2;">Search</button>
                    <a href="search_orders.php" class="btn btn-secondary" style="flex:1; text-align:center; padding: 0.8rem 0;">Reset</a>
                </div>
            </form>
        </div>

        <?php if (!empty($results) || !empty($conditions)): ?>
            <!-- Results Stats -->
            <div class="stats-banner">
                <div class="stat-item">
                    <span class="stat-label">Orders Found</span>
                    <span class="stat-value"><?= count($results) ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Total Revenue</span>
                    <span class="stat-value" style="color: #38a169;">Rs <?= number_format($total_revenue, 2) ?></span>
                </div>
            </div>

            <!-- Results Table -->
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Customer</th>
                        <th>Table</th>
                        <th>Items</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $res): ?>
                        <tr>
                            <td style="color: var(--text-light); font-size: 0.85rem;">
                                <?= date('M d, Y', strtotime($res['created_at'])) ?><br>
                                <strong><?= date('h:i A', strtotime($res['created_at'])) ?></strong>
                            </td>
                            <td style="font-weight: 600;"><?= htmlspecialchars($res['customer_name']) ?></td>
                            <td><span class="table-tag"><?= htmlspecialchars($res['table_id']) ?></span></td>
                            <td>
                                <strong><?= htmlspecialchars($res['item_name']) ?></strong> 
                                <span style="color: var(--text-light);">x<?= $res['quantity'] ?></span>
                            </td>
                            <td style="font-weight: 700;">Rs <?= number_format($res['price'] * $res['quantity'], 2) ?></td>
                            <td>
                                <span class="status-badge status-<?= $res['status'] ?>">
                                    <?= htmlspecialchars($res['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (empty($results)): ?>
                <div class="text-center p-20" style="margin-top: 2rem;">
                    <h3>No results found</h3>
                    <p>Try adjusting your filters or dates.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
