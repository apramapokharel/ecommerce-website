<?php
session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';
$confirm  = $_POST['confirm']       ?? '';

$errors = [];

if (strlen($username) < 3)                          $errors[] = 'Username must be at least 3 characters.';
if (strtolower($username) === 'admin')              $errors[] = 'That username is not available.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'Invalid email address.';
if (strlen($password) < 6)                          $errors[] = 'Password must be at least 6 characters.';
if ($password !== $confirm)                         $errors[] = 'Passwords do not match.';

if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        $errors[] = 'Username or email is already taken.';
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: register.html');
    exit;
}

$hashed = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
$stmt->execute([$username, $email, $hashed]);

$_SESSION['success'] = 'Account created! Please sign in.';
header('Location: login_page.php');
exit;
