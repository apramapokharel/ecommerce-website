<?php
require '_auth.php';
require '../db.php';

$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $pdo->prepare('SELECT password FROM admins WHERE id=?');
        $stmt->execute([$_SESSION['admin_id']]);
        $row = $stmt->fetch();

        if (!password_verify($current, $row['password'])) {
            $err = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $err = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $err = 'Passwords do not match.';
        } else {
            $pdo->prepare('UPDATE admins SET password=? WHERE id=?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            $msg = 'Password updated successfully.';
        }
    }
}

$admin = $pdo->prepare('SELECT username, email, is_main, created_at FROM admins WHERE id=?');
$admin->execute([$_SESSION['admin_id']]);
$admin = $admin->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Settings – Heaven Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body>
<?php include '_sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h1>Settings</h1>
  </div>
  <div class="content">

    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <!-- Account Info -->
    <div class="form-card" style="margin-bottom:1.5rem;">
      <h2 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:400;margin-bottom:1.25rem;">Account Info</h2>
      <table style="width:100%;font-size:0.88rem;">
        <tr><td style="color:#888;padding:0.4rem 0;width:140px;">Username</td><td><?= htmlspecialchars($admin['username']) ?></td></tr>
        <tr><td style="color:#888;padding:0.4rem 0;">Email</td><td><?= htmlspecialchars($admin['email']) ?></td></tr>
        <tr><td style="color:#888;padding:0.4rem 0;">Role</td><td><?= $admin['is_main'] ? 'Main Admin' : 'Admin' ?></td></tr>
        <tr><td style="color:#888;padding:0.4rem 0;">Member since</td><td><?= date('M d, Y', strtotime($admin['created_at'])) ?></td></tr>
      </table>
    </div>

    <!-- Change Password -->
    <div class="form-card">
      <h2 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:400;margin-bottom:1.25rem;">Change Password</h2>
      <form method="POST">
        <input type="hidden" name="action" value="change_password" />
        <div class="form-group">
          <label>Current Password</label>
          <input type="password" name="current_password" required />
        </div>
        <div class="form-group">
          <label>New Password</label>
          <input type="password" name="new_password" placeholder="Min. 6 characters" required />
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" required />
        </div>
        <button type="submit" class="btn btn-dark">Update Password</button>
      </form>
    </div>

  </div>
</div>
</body>
</html>
