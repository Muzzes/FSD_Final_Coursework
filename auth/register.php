<?php
require '../config/db.php';
require '../config/csrf.php';

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 if (!csrf_validate($_POST['csrf_token'])) die("CSRF failed");

 $stmt = $pdo->prepare(
  "INSERT INTO app_users(name,email,password) VALUES (?,?,?)"
 );
 $stmt->execute([
  $_POST['name'],
  $_POST['email'],
  password_hash($_POST['password'], PASSWORD_DEFAULT)
 ]);

 $success = "Registration successful! You can now login.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Restaurant Ordering System</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.2">
</head>
<body class="auth-page">
    <div class="container">
        <h1>Restaurant Ordering System</h1>
        <h2>Create Account</h2>

        <?php if ($success): ?>
            <div class="success">
                <?= htmlspecialchars($success) ?>
                <br><a href="login.php">Click here to login</a>
            </div>
        <?php endif; ?>
        <div class="auth-card">
        <form method="POST" class="form-card">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Choose a strong password" required minlength="6">
            
            <button type="submit">Register</button>
        </form>

        <p class="text-center mt-20">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</body>
</html>
