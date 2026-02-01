<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireAdmin();

// Fetch all customers (role = 'user')
$query = "SELECT app_users.*, 
          (SELECT COUNT(*) FROM app_orders WHERE app_orders.user_id = app_users.id) as order_count 
          FROM app_users 
          WHERE role = 'user' 
          ORDER BY created_at DESC";
$customers = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">

</head>
<body>
    <div class="container">
        <header class="flex-center p-20" style="flex-direction: column; position: relative;">
            <div class="logout-top-right">
                <a href="../auth/logout.php" class="logout-link">Logout</a>
            </div>
            <div class="text-center">
                <h1>User Management</h1>
                <p style="margin:0; opacity: 0.6;">View and manage registered users.</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary btn-small" style="margin-top: 1rem;">Dashboard</a>
        </header>

        <div class="customer-card">
            <div class="search-container">
                <input type="text" id="customer-search" class="search-input" placeholder="Search by name or email..." onkeyup="filterCustomers()">
            </div>

            <table class="customer-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered On</th>
                        <th>Total Orders</th>
                    </tr>
                </thead>
                <tbody id="customer-table-body">
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="4" class="text-center">No users found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                            <tr class="customer-row" data-search="<?= strtolower(htmlspecialchars($c['name'] . ' ' . $c['email'])) ?>">
                                <td style="font-weight: bold;"><?= htmlspecialchars($c['name']) ?></td>
                                <td><?= htmlspecialchars($c['email']) ?></td>
                                <td style="color: var(--text-light);"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                                <td><span class="order-badge"><?= $c['order_count'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filterCustomers() {
            const query = document.getElementById('customer-search').value.toLowerCase();
            document.querySelectorAll('.customer-row').forEach(row => {
                const text = row.dataset.search;
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }
    </script>
</body>
</html>
