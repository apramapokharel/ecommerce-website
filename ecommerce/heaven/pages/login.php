<?php
session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password']      ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['errors'] = ['Please fill in all fields.'];
    header('Location: login.html');
    exit;
}

// Check if logging in as admin
if (strtolower($username) === 'admin') {
    $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin || !password_verify($password, $admin['password'])) {
        $_SESSION['errors'] = ['Invalid username or password.'];
        header('Location: login.html');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id']       = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    header('Location: ../admin/dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['errors'] = ['Invalid username or password.'];
    header('Location: login.html');
    exit;
}

// Prevent session fixation
session_regenerate_id(true);

$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];

header('Location: dashboard.php');
exit;
