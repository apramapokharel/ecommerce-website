<?php
require '_auth.php';
require '../db.php';

// Stats
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='completed'")->fetchColumn();
$totalOrders  = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts= $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers   = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Monthly sales (last 6 months)
$monthly = $pdo->query("
    SELECT DATE_FORMAT(created_at,'%b %Y') AS month,
           YEAR(created_at) AS yr,
           MONTH(created_at) AS mo,
           SUM(total) AS revenue,
           COUNT(*) AS orders
    FROM orders
    WHERE status='completed'
      AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY yr, mo
    ORDER BY yr, mo
")->fetchAll(PDO::FETCH_ASSOC);

$months   = json_encode(array_column($monthly, 'month'));
$revenues = json_encode(array_column($monthly, 'revenue'));
$orderCts = json_encode(array_column($monthly, 'orders'));

// Recent orders
$recent = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard – Heaven Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<?php include '_sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h1>Dashboard</h1>
    <span class="admin-info">Welcome, <?= $adminUser ?></span>
  </div>
  <div class="content">

    <!-- Stat Cards -->
    <div class="stat-grid">
      <div class="stat-card">
        <div class="label">Total Revenue</div>
        <div class="value">Rs <?= number_format($totalRevenue, 0) ?></div>
        <div class="sub">Completed orders</div>
      </div>
      <div class="stat-card">
        <div class="label">Total Orders</div>
        <div class="value"><?= $totalOrders ?></div>
        <div class="sub">All time</div>
      </div>
      <div class="stat-card">
        <div class="label">Products</div>
        <div class="value"><?= $totalProducts ?></div>
        <div class="sub">In catalogue</div>
      </div>
      <div class="stat-card">
        <div class="label">Customers</div>
        <div class="value"><?= $totalUsers ?></div>
        <div class="sub">Registered users</div>
      </div>
    </div>

    <!-- Charts -->
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;margin-bottom:2rem;">
      <div class="chart-card">
        <h2>Monthly Revenue</h2>
        <canvas id="revenueChart" height="100"></canvas>
      </div>
      <div class="chart-card">
        <h2>Orders per Month</h2>
        <canvas id="ordersChart" height="100"></canvas>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="table-card">
      <div class="table-card-header">
        <h2>Recent Orders</h2>
        <a href="sales.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <table>
        <thead>
          <tr>
            <th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $o): ?>
          <tr>
            <td><?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer']) ?></td>
            <td>Rs <?= number_format($o['total'], 0) ?></td>
            <td><span class="badge badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
            <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<script>
const months   = <?= $months ?>;
const revenues = <?= $revenues ?>;
const orderCts = <?= $orderCts ?>;

new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels: months,
    datasets: [{
      label: 'Revenue (Rs)',
      data: revenues,
      backgroundColor: '#1a1a1a',
      borderRadius: 3
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rs ' + v.toLocaleString() } } }
  }
});

new Chart(document.getElementById('ordersChart'), {
  type: 'line',
  data: {
    labels: months,
    datasets: [{
      label: 'Orders',
      data: orderCts,
      borderColor: '#1a1a1a',
      backgroundColor: 'rgba(26,26,26,0.08)',
      tension: 0.3,
      fill: true,
      pointRadius: 4
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});
</script>
</body>
</html>
