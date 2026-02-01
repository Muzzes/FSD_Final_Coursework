<?php 
require '../config/auth.php'; 
requireAdmin(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.2">

</head>
<body class="auth-page">
    <div class="admin-container" style="position: relative;">
        <div class="logout-top-right">
            <a href="../auth/logout.php" class="logout-link">Sign Out</a>
        </div>
        <h2 class="admin-title">Admin Dashboard</h2>
        <div class="admin-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['user']['name']) ?></div>

        <div class="action-list">
            <a href="menu.php" class="action-btn">Manage Menu Items</a>
            <a href="tables.php" class="action-btn">Manage Tables</a>
            <a href="users.php" class="action-btn">Manage Users</a>
            <a href="orders.php" class="action-btn">View Active Orders</a>
            <a href="search_orders.php" class="action-btn">Search Order History</a>
        </div>
    </div>
</body>
</html>
