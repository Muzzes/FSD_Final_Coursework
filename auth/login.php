<?php
require '../config/session.php';
require '../config/db.php';
require '../config/csrf.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 if (!csrf_validate($_POST['csrf_token'] ?? '')) die("CSRF failed");

 $stmt = $pdo->prepare("SELECT * FROM app_users WHERE email=?");
 $stmt->execute([$_POST['email']]);
 $user = $stmt->fetch();

  if ($user && password_verify($_POST['password'], $user['password'])) {
   $_SESSION['user'] = $user;
   header("Location: ../".$user['role']."/dashboard.php");
   exit;
  }

 $error = "Invalid credentials";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Restaurant Ordering System</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.2">
</head>
<body class="auth-page">
    <div class="container">
        <h1>Restaurant Ordering System</h1>
        <h2>Login</h2>
        
        <div class="auth-card">
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="form-card">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            
            <button type="submit">Login</button>
        </form>

        <p class="text-center mt-20">
            <a href="forgot_password.php">Forgot password?</a> | 
            <a href="register.php">Create an account</a>
        </p>
    </div>
</body>
</html>
