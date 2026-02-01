<?php
require_once __DIR__ . '/session.php';

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['user']['role'] !== 'admin') {
        die("Admin access only");
    }
}

function requireUser() {
    requireLogin();
    if ($_SESSION['user']['role'] !== 'user') {
        die("User access only");
    }
}
