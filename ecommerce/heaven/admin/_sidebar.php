<?php
$current = basename($_SERVER['PHP_SELF']);
function navLink($file, $icon, $label, $current) {
    $active = ($current === $file) ? ' class="active"' : '';
    echo "<a href=\"$file\"$active><span class=\"icon\">$icon</span> $label</a>";
}
?>
<aside class="sidebar">
  <div class="sidebar-logo">
    Heaven
    <span>Admin Panel</span>
  </div>
  <nav>
    <?php navLink('dashboard.php', '📊', 'Dashboard',    $current); ?>
    <?php navLink('products.php',  '👜', 'Products',     $current); ?>
    <?php navLink('sales.php',     '🧾', 'Sales Report', $current); ?>
    <?php navLink('users.php',     '👥', 'Admin Users',  $current); ?>
    <?php navLink('settings.php',  '⚙️', 'Settings',     $current); ?>
  </nav>
  <div class="sidebar-footer">
    <a href="logout.php">🚪 Logout (<?= htmlspecialchars($_SESSION['admin_username']) ?>)</a>
  </div>
</aside>
