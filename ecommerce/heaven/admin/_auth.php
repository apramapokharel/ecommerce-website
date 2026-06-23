<?php
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
$adminUser = htmlspecialchars($_SESSION['admin_username']);
