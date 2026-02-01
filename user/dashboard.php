<?php
require '../config/auth.php';
require '../config/db.php';
requireUser();

$user_name = $_SESSION['user']['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Restaurant</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">
</head>
<body>
    <div class="container">
        <header class="flex-center p-20" style="flex-direction: column; position: relative;">
            <h3 style="margin:0; color:var(--primary); font-size: 1.8rem;">MnMStop</h3>
            <div class="logout-top-right">
                <a href="../auth/logout.php" class="logout-link">Logout</a>
            </div>
        </header>

        <div class="dashboard-container">
            <div class="hero-card">
                <h1>Welcome Back</h1>
                <p>Ready to start a new order?</p>
                <div class="flex-center gap-20" style="flex-wrap: wrap;">
                    <a href="tables.php" class="btn dash-btn" style="min-width: 200px;">View Tables</a>
                    <a href="orders.php" class="btn btn-secondary dash-btn" style="min-width: 200px;">My Order History</a>
                </div>
            </div>
        </div>

        <footer class="text-center p-20" style="color: var(--text-light); font-size: 0.8rem; margin-top: auto;">
            <p>&copy; <?= date('Y') ?> MnMStop Ordering System</p>
        </footer>
    </div>
</body>
</html>
