<?php
require '_auth.php';
require '../db.php';

$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $uname = trim($_POST['username'] ?? '');
        $email = trim($_POST['email']    ?? '');
        $pass  = $_POST['password']      ?? '';

        if (!$uname || !$email || !$pass) {
            $err = 'All fields are required.';
        } elseif (strlen($pass) < 6) {
            $err = 'Password must be at least 6 characters.';
        } else {
            try {
                $pdo->prepare('INSERT INTO admins (username,email,password) VALUES (?,?,?)')
                    ->execute([$uname, $email, password_hash($pass, PASSWORD_DEFAULT)]);
                $msg = "Admin \"$uname\" added.";
            } catch (PDOException $e) {
                $err = 'Username or email already exists.';
            }
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        // Check not main admin
        $isMain = $pdo->prepare('SELECT is_main FROM admins WHERE id=?');
        $isMain->execute([$id]);
        $row = $isMain->fetch();
        if ($row && $row['is_main']) {
            $err = 'The main admin account cannot be deleted.';
        } else {
            $pdo->prepare('DELETE FROM admins WHERE id=?')->execute([$id]);
            $msg = 'Admin removed.';
        }
    }
}

$admins = $pdo->query('SELECT id,username,email,is_main,created_at FROM admins ORDER BY is_main DESC, created_at ASC')
              ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Users – Heaven Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body>
<?php include '_sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h1>Admin Users</h1>
    <button class="btn btn-dark" onclick="document.getElementById('addModal').classList.add('open')">+ Add Admin</button>
  </div>
  <div class="content">

    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <div class="table-card">
      <table>
        <thead>
          <tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($admins as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['username']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td>
              <?php if ($a['is_main']): ?>
                <span class="badge badge-completed">Main Admin</span>
              <?php else: ?>
                <span class="badge badge-pending">Admin</span>
              <?php endif; ?>
            </td>
            <td><?= date('M d, Y', strtotime($a['created_at'])) ?></td>
            <td>
              <?php if (!$a['is_main']): ?>
              <form method="POST" onsubmit="return confirm('Remove this admin?')">
                <input type="hidden" name="action" value="delete" />
                <input type="hidden" name="id" value="<?= $a['id'] ?>" />
                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
              </form>
              <?php else: ?>
                <span style="font-size:0.78rem;color:#aaa;">Protected</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Admin Modal -->
<div class="modal-overlay" id="addModal">
  <div class="modal">
    <h3>Add Admin</h3>
    <form method="POST">
      <input type="hidden" name="action" value="add" />
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required />
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Min. 6 characters" required />
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('addModal').classList.remove('open')">Cancel</button>
        <button type="submit" class="btn btn-dark">Add Admin</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('addModal').addEventListener('click', function(e) {
  if (e.target === this) this.classList.remove('open');
});
</script>
</body>
</html>
