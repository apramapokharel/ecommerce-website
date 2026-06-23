<?php
/**
 * Run this file ONCE in the browser to create the main admin account.
 * Then DELETE this file for security.
 * URL: http://localhost/ecommerce/heaven/admin/generate_admin.php
 */
require '../db.php';

$hash = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT IGNORE INTO admins (username, email, password, is_main) VALUES (?,?,?,1)');
$stmt->execute(['admin', 'admin@heaven.com', $hash]);

echo '<pre>';
echo "Done! Main admin created.\n";
echo "Username: admin\n";
echo "Password: admin123\n\n";
echo "DELETE this file after setup!\n";
echo '</pre>';
