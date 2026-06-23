<?php
session_start();
require '../db.php';

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$cart     = $_SESSION['cart'];
$TAX_RATE = 0.13;
$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
$tax      = round($subtotal * $TAX_RATE, 2);
$total    = round($subtotal + $tax, 2);

// eSewa requires amounts as plain decimals e.g. "1130.0" not "1130.00"
// Use number_format to ensure consistent decimal format
$fmtSubtotal = number_format($subtotal, 2, '.', '');
$fmtTax      = number_format($tax,      2, '.', '');
$fmtTotal    = number_format($total,    2, '.', '');

// eSewa test config
$ESEWA_URL     = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';
$MERCHANT_CODE = 'EPAYTEST';
$SECRET_KEY    = '8gBm/:&EnhH.1/q';

// Generate unique transaction UUID
$txnId = 'HVN-' . strtoupper(uniqid());

// HMAC-SHA256 signature: message must be "total_amount=X,transaction_uuid=X,product_code=X"
$message   = "total_amount=$fmtTotal,transaction_uuid=$txnId,product_code=$MERCHANT_CODE";
$signature = base64_encode(hash_hmac('sha256', $message, $SECRET_KEY, true));

$successUrl = 'http://localhost/ecommerce/heaven/pages/esewa_success.php';
$failureUrl = 'http://localhost/ecommerce/heaven/pages/esewa_failure.php';

// Store txn in session for verification
$_SESSION['pending_txn'] = [
    'txn_id'   => $txnId,
    'total'    => $fmtTotal,
    'subtotal' => $fmtSubtotal,
    'tax'      => $fmtTax,
    'cart'     => $cart,
];

$cartCount = array_sum(array_column($cart, 'qty'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .navbar { position: sticky; top: 0; }
    .checkout-page {
      background: #f5f0eb;
      min-height: calc(100vh - 72px);
      padding: 3rem 2rem;
    }
    .checkout-wrap {
      max-width: 860px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 2rem;
      align-items: start;
    }
    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 400;
      margin-bottom: 1.5rem;
    }
    .order-card {
      background: #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      padding: 1.75rem;
    }
    .order-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      font-weight: 400;
      margin-bottom: 1.25rem;
      border-bottom: 1px solid #f0f0f0;
      padding-bottom: 0.75rem;
    }
    .order-item {
      display: flex;
      justify-content: space-between;
      font-size: 0.88rem;
      padding: 0.5rem 0;
      border-bottom: 1px solid #f9f9f9;
      color: #555;
    }
    .order-item:last-child { border-bottom: none; }
    .order-item .name { flex: 1; }
    .order-item .qty  { color: #aaa; margin: 0 1rem; }
    .summary-card {
      background: #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      padding: 1.75rem;
      position: sticky;
      top: 90px;
    }
    .summary-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      font-weight: 400;
      margin-bottom: 1.25rem;
    }
    .sum-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.88rem;
      color: #555;
      margin-bottom: 0.65rem;
    }
    .sum-row.total {
      font-size: 1rem;
      font-weight: 600;
      color: #1a1a1a;
      border-top: 1px solid #ebebeb;
      padding-top: 0.75rem;
      margin-top: 0.5rem;
    }
    .esewa-btn {
      display: block;
      width: 100%;
      margin-top: 1.5rem;
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
    }
    .esewa-btn img { width: 100%; border-radius: 4px; }
    .esewa-pay-btn {
      width: 100%;
      padding: 0.9rem;
      background: #60bb46;
      color: #fff;
      border: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      font-weight: 500;
      letter-spacing: 0.06em;
      cursor: pointer;
      margin-top: 1.25rem;
      transition: background 0.2s;
      border-radius: 2px;
    }
    .esewa-pay-btn:hover { background: #4da336; }
    .esewa-logo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 0.82rem;
      color: #888;
      margin-top: 0.75rem;
    }
    .esewa-logo span { color: #60bb46; font-weight: 600; font-size: 1rem; }
    .back-link {
      display: inline-block;
      margin-bottom: 1.5rem;
      font-size: 0.85rem;
      color: #888;
      text-decoration: underline;
    }
    .back-link:hover { color: #1a1a1a; }
    @media (max-width: 768px) {
      .checkout-wrap { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="nav-left">
      <a href="product_list.php">Shop</a>
      <a href="about.html">About</a>
    </div>
    <div class="nav-logo"><a href="../index.html">Heaven</a></div>
    <div class="nav-right">
      <a href="contact.html">Contact</a>
      <a href="login.html" class="nav-icon">&#128100;</a>
      <a href="cart.php" class="nav-icon">&#128722; <span class="cart-count"><?= $cartCount ?></span></a>
    </div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">&times;</button>
    <a href="product_list.php">Shop</a>
    <a href="cart.php">Cart</a>
  </div>

  <div class="checkout-page">
    <div class="checkout-wrap">

      <div>
        <a href="cart.php" class="back-link">← Back to Cart</a>
        <h1>Checkout</h1>
        <div class="order-card">
          <h2>Order Items</h2>
          <?php foreach ($cart as $item): ?>
          <div class="order-item">
            <span class="name"><?= htmlspecialchars($item['name']) ?></span>
            <span class="qty">× <?= $item['qty'] ?></span>
            <span>Rs <?= number_format($item['price'] * $item['qty'], 0) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="summary-card">
        <h2>Order Summary</h2>
        <div class="sum-row"><span>Subtotal</span><span>Rs <?= number_format($subtotal, 0) ?></span></div>
        <div class="sum-row"><span>Tax (13%)</span><span>Rs <?= number_format($tax, 0) ?></span></div>
        <div class="sum-row total"><span>Grand Total</span><span>Rs <?= number_format($total, 0) ?></span></div>

        <!-- eSewa Payment Form -->
        <form action="<?= $ESEWA_URL ?>" method="POST" id="esewaForm">
          <input type="hidden" name="amount"           value="<?= $fmtSubtotal ?>" />
          <input type="hidden" name="tax_amount"       value="<?= $fmtTax ?>" />
          <input type="hidden" name="total_amount"     value="<?= $fmtTotal ?>" />
          <input type="hidden" name="transaction_uuid" value="<?= $txnId ?>" />
          <input type="hidden" name="product_code"     value="<?= $MERCHANT_CODE ?>" />
          <input type="hidden" name="product_service_charge" value="0" />
          <input type="hidden" name="product_delivery_charge" value="0" />
          <input type="hidden" name="success_url"      value="<?= $successUrl ?>" />
          <input type="hidden" name="failure_url"      value="<?= $failureUrl ?>" />
          <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code" />
          <input type="hidden" name="signature"        value="<?= $signature ?>" />

          <button type="submit" class="esewa-pay-btn">Pay with eSewa</button>
        </form>

        <div class="esewa-logo">Secured by <span>eSewa</span></div>
      </div>

    </div>
  </div>

  <script src="../js/main.js"></script>
  <script>initMobileMenu();</script>
</body>
</html>
