<?php 
session_start(); 
if(isset($_SESSION['user'])) {
    header("Location: " . $_SESSION['user']['role'] . "/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Restaurant</title>
    <link rel="stylesheet" href="assets/css/style.css?v=17.7">

</head>
<body>
    <div class="container">
        <nav class="flex-center p-20" style="flex-direction: column; position: relative;">
            <h3 style="margin:0; color: var(--primary);">MnMStop</h3>
            <div style="display:flex; gap: 1rem; align-items: center; margin-top: 1rem;">
                <?php if(isset($_SESSION['user'])): ?>
                    <a href="<?= $_SESSION['user']['role'] ?>/dashboard.php" class="btn btn-secondary btn-small">Go to Dashboard</a>
                    <div class="logout-top-right">
                        <a href="auth/logout.php" class="logout-link">Logout</a>
                    </div>
                <?php else: ?>
                    <a href="auth/login.php" style="padding: 0.75rem;">Login</a>
                    <a href="auth/register.php" class="btn btn-small">Sign Up</a>
                <?php endif; ?>
            </div>
        </nav>

        <section class="dashboard-hero">
            <?php if(isset($_SESSION['user'])): ?>
                <h1>Welcome Back</h1>
                <p>Ready to start a new order?</p>
                <div class="flex-center gap-20">
                    <a href="user/tables.php" class="btn">View Tables</a>
                    <a href="user/orders.php" class="btn btn-secondary">My Order History</a>
                    <?php if($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="admin/dashboard.php" class="btn btn-dark">Admin Panel</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <h1>MnMStop Restaurant</h1>
                <p>The simplest way to order from your table.</p>
                <div class="flex-center gap-20">
                    <a href="auth/login.php" class="btn">Get Started</a>
                </div>
            <?php endif; ?>
        </section>

        <footer class="footer">
            <p>&copy; <?= date('Y') ?> MnMStop Ordering System</p>
        </footer>
    </div>
</body>
</html>
