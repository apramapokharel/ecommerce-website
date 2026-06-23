<?php
session_start();
require '../db.php';

// eSewa v2 returns base64-encoded JSON in ?data=
$data = $_GET['data'] ?? '';
if (!$data) { header('Location: cart.php'); exit; }

$decoded  = json_decode(base64_decode($data), true);
$status   = $decoded['status']           ?? '';
$txnUuid  = $decoded['transaction_uuid'] ?? '';
$refId    = $decoded['transaction_code'] ?? '';
$total    = $decoded['total_amount']     ?? 0;

$SECRET_KEY    = '8gBm/:&EnhH.1/q';
$MERCHANT_CODE = 'EPAYTEST';

// Verify signature — message must match "total_amount=X,transaction_uuid=X,product_code=X"
$sigMsg  = "total_amount={$decoded['total_amount']},transaction_uuid={$decoded['transaction_uuid']},product_code={$decoded['product_code']}";
$sigCalc = base64_encode(hash_hmac('sha256', $sigMsg, $SECRET_KEY, true));
$sigRecv = $decoded['signature'] ?? '';

$pending = $_SESSION['pending_txn'] ?? null;
$verified = ($status === 'COMPLETE' && $sigCalc === $sigRecv && $pending && $pending['txn_id'] === $txnUuid);

if ($verified) {
    // Save order to DB
    $customer = $_SESSION['username'] ?? 'Guest';
    $pdo->prepare('INSERT INTO orders (user_id, customer, total, status) VALUES (?,?,?,?)')
        ->execute([$_SESSION['user_id'] ?? null, $customer, $pending['total'], 'completed']);
    $orderId = $pdo->lastInsertId();

    foreach ($pending['cart'] as $item) {
        $pdo->prepare('INSERT INTO order_items (order_id, product_id, name, price, qty) VALUES (?,?,?,?,?)')
            ->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['qty']]);
    }

    // Clear cart
    $_SESSION['cart'] = [];
    unset($_SESSION['pending_txn']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Payment <?= $verified ? 'Successful' : 'Verification Failed' ?> – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .navbar { position: sticky; top: 0; }
    .result-page {
      min-height: calc(100vh - 72px);
      background: #f5f0eb;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1rem;
    }
    .result-card {
      background: #fff;
      max-width: 480px;
      width: 100%;
      padding: 3rem 2.5rem;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      text-align: center;
    }
    .icon { font-size: 3rem; margin-bottom: 1rem; }
    .result-card h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      font-weight: 400;
      margin-bottom: 0.75rem;
    }
    .result-card p { color: #7a6a5a; font-size: 0.9rem; margin-bottom: 0.5rem; }
    .ref { font-size: 0.8rem; color: #aaa; margin-bottom: 2rem; }
    .btn-home {
      display: inline-block;
      padding: 0.8rem 2rem;
      background: #1a1a1a;
      color: #fff;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      transition: background 0.2s;
    }
    .btn-home:hover { background: #333; }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="nav-left"><a href="product_list.php">Shop</a></div>
    <div class="nav-logo"><a href="../index.html">Heaven</a></div>
    <div class="nav-right"><a href="cart.php" class="nav-icon">&#128722; <span class="cart-count">0</span></a></div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="result-page">
    <div class="result-card">
      <?php if ($verified): ?>
        <div class="icon">✅</div>
        <h1>Payment Successful</h1>
        <p>Thank you for your order! Your payment has been confirmed.</p>
        <p class="ref">Transaction Ref: <?= htmlspecialchars($refId) ?></p>
        <a href="product_list.php" class="btn-home">Continue Shopping</a>
      <?php else: ?>
        <div class="icon">⚠️</div>
        <h1>Verification Failed</h1>
        <p>We received your payment but could not verify it. Please contact support.</p>
        <p class="ref">UUID: <?= htmlspecialchars($txnUuid) ?></p>
        <a href="product_list.php" class="btn-home">Go to Shop</a>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
