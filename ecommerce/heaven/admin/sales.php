<?php
require '_auth.php';
require '../db.php';

// Filters
$status    = $_GET['status']    ?? '';
$dateFrom  = $_GET['date_from'] ?? '';
$dateTo    = $_GET['date_to']   ?? '';
$search    = trim($_GET['search'] ?? '');

$where = []; $params = [];
if ($status && in_array($status, ['pending','completed','cancelled'])) {
    $where[] = 'o.status = ?'; $params[] = $status;
}
if ($dateFrom) { $where[] = 'DATE(o.created_at) >= ?'; $params[] = $dateFrom; }
if ($dateTo)   { $where[] = 'DATE(o.created_at) <= ?'; $params[] = $dateTo; }
if ($search)   { $where[] = 'o.customer LIKE ?'; $params[] = "%$search%"; }

$sql = "SELECT o.*, GROUP_CONCAT(oi.name ORDER BY oi.id SEPARATOR ', ') AS items
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id = o.id"
     . ($where ? ' WHERE '.implode(' AND ',$where) : '')
     . " GROUP BY o.id ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql); $stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Summary totals
$totalRevenue = array_sum(array_column(
    array_filter($orders, fn($o) => $o['status']==='completed'), 'total'));
$totalCount   = count($orders);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sales Report – Heaven Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body>
<?php include '_sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h1>Sales Report</h1>
    <span class="admin-info"><?= $totalCount ?> orders &nbsp;|&nbsp; Rs <?= number_format($totalRevenue, 0) ?> revenue</span>
  </div>
  <div class="content">

    <!-- Filters -->
    <form method="GET" class="filter-bar">
      <input type="text"   name="search"    placeholder="Customer name..." value="<?= htmlspecialchars($search) ?>" />
      <select name="status">
        <option value="">All Statuses</option>
        <option value="completed" <?= $status==='completed'?'selected':'' ?>>Completed</option>
        <option value="pending"   <?= $status==='pending'  ?'selected':'' ?>>Pending</option>
        <option value="cancelled" <?= $status==='cancelled'?'selected':'' ?>>Cancelled</option>
      </select>
      <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>" />
      <input type="date" name="date_to"   value="<?= htmlspecialchars($dateTo) ?>" />
      <button type="submit" class="btn btn-dark btn-sm">Filter</button>
      <a href="sales.php" class="btn btn-outline btn-sm">Clear</a>
    </form>

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Items</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
          <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer']) ?></td>
            <td style="max-width:220px;font-size:0.8rem;color:#666;"><?= htmlspecialchars($o['items'] ?? '—') ?></td>
            <td>Rs <?= number_format($o['total'], 0) ?></td>
            <td><span class="badge badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
            <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
            <td>
              <button class="btn btn-outline btn-sm" onclick="viewReceipt(<?= $o['id'] ?>)">Receipt</button>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (!$orders): ?>
          <tr><td colspan="7" style="text-align:center;color:#aaa;padding:2rem;">No orders found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Receipt Modal -->
<div class="modal-overlay" id="receiptModal">
  <div class="modal" style="max-width:520px;">
    <h3>Receipt</h3>
    <div id="receiptContent" style="font-size:0.88rem;line-height:1.8;"></div>
    <div class="modal-actions">
      <button class="btn btn-outline" onclick="closeReceipt()">Close</button>
      <button class="btn btn-dark" onclick="window.print()">Print</button>
    </div>
  </div>
</div>

<script>
const orders = <?= json_encode(array_values($orders)) ?>;

function viewReceipt(id) {
  const o = orders.find(x => x.id == id);
  if (!o) return;
  document.getElementById('receiptContent').innerHTML = `
    <table style="width:100%;border-collapse:collapse;">
      <tr><td style="color:#888;width:40%">Order #</td><td>${o.id}</td></tr>
      <tr><td style="color:#888">Customer</td><td>${o.customer}</td></tr>
      <tr><td style="color:#888">Items</td><td>${o.items || '—'}</td></tr>
      <tr><td style="color:#888">Total</td><td>Rs ${Number(o.total).toLocaleString()}</td></tr>
      <tr><td style="color:#888">Status</td><td>${o.status}</td></tr>
      <tr><td style="color:#888">Date</td><td>${new Date(o.created_at).toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})}</td></tr>
    </table>`;
  document.getElementById('receiptModal').classList.add('open');
}
function closeReceipt() {
  document.getElementById('receiptModal').classList.remove('open');
}
document.getElementById('receiptModal').addEventListener('click', e => {
  if (e.target === document.getElementById('receiptModal')) closeReceipt();
});
</script>
</body>
</html>
