<?php
session_start();
require '../db.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cart = $_SESSION['cart'];

$TAX_RATE = 0.13; // 13% tax

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$tax   = $subtotal * $TAX_RATE;
$total = $subtotal + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cart – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .cart-page {
      background: #f5f0eb;
      min-height: calc(100vh - 72px);
      padding: 3rem 2rem;
    }
    .cart-wrap {
      max-width: 960px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 2rem;
      align-items: start;
    }
    .cart-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 400;
      margin-bottom: 1.5rem;
    }
    /* Cart Items */
    .cart-items {
      background: #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }
    .cart-item {
      display: grid;
      grid-template-columns: 80px 1fr auto;
      gap: 1rem;
      align-items: center;
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid #f0f0f0;
    }
    .cart-item:last-child { border-bottom: none; }
    .cart-item img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 2px;
      background: #f5f0eb;
    }
    .cart-item-info h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1rem;
      font-weight: 400;
      margin-bottom: 0.25rem;
    }
    .cart-item-info .unit-price {
      font-size: 0.82rem;
      color: #888;
    }
    .cart-item-controls {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 0.5rem;
    }
    .cart-item-controls .subtotal {
      font-size: 0.95rem;
      font-weight: 500;
    }
    .qty-row {
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }
    .qty-btn {
      width: 28px;
      height: 28px;
      border: 1px solid #ddd;
      background: #fff;
      font-size: 1rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.15s;
    }
    .qty-btn:hover { background: #f5f0eb; }
    .qty-input {
      width: 40px;
      text-align: center;
      border: 1px solid #ddd;
      padding: 0.25rem;
      font-family: 'Inter', sans-serif;
      font-size: 0.88rem;
    }
    .qty-input:focus { outline: none; border-color: #1a1a1a; }
    .remove-btn {
      font-size: 0.75rem;
      color: #c0392b;
      background: none;
      border: none;
      cursor: pointer;
      text-decoration: underline;
      padding: 0;
    }
    .remove-btn:hover { color: #922b21; }
    .cart-empty {
      background: #fff;
      padding: 4rem 2rem;
      text-align: center;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }
    .cart-empty h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      font-weight: 400;
      margin-bottom: 0.75rem;
    }
    .cart-empty p { color: #888; margin-bottom: 1.5rem; }
    /* Summary */
    .cart-summary {
      background: #fff;
      padding: 1.75rem;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      position: sticky;
      top: 90px;
    }
    .cart-summary h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem;
      font-weight: 400;
      margin-bottom: 1.25rem;
    }
    .summary-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.88rem;
      margin-bottom: 0.75rem;
      color: #555;
    }
    .summary-row.total {
      font-size: 1rem;
      font-weight: 600;
      color: #1a1a1a;
      border-top: 1px solid #ebebeb;
      padding-top: 0.75rem;
      margin-top: 0.5rem;
    }
    .summary-row .tax-note {
      font-size: 0.75rem;
      color: #aaa;
    }
    .btn-checkout {
      display: block;
      width: 100%;
      padding: 0.9rem;
      background: #1a1a1a;
      color: #fff;
      border: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      cursor: pointer;
      margin-top: 1.25rem;
      transition: background 0.2s;
      text-align: center;
      text-decoration: none;
    }
    .btn-checkout:hover { background: #333; }
    .btn-continue {
      display: block;
      text-align: center;
      margin-top: 0.75rem;
      font-size: 0.82rem;
      color: #888;
      text-decoration: underline;
    }
    .btn-continue:hover { color: #1a1a1a; }
    .clear-cart {
      display: block;
      text-align: right;
      font-size: 0.78rem;
      color: #c0392b;
      text-decoration: underline;
      margin-bottom: 0.75rem;
      background: none;
      border: none;
      cursor: pointer;
    }
    @media (max-width: 768px) {
      .cart-wrap { grid-template-columns: 1fr; }
      .cart-item { grid-template-columns: 64px 1fr; }
      .cart-item-controls { flex-direction: row; align-items: center; grid-column: 1/-1; }
    }
  </style>
</head>
<body>

  <div class="announcement-bar">Carry Your Bags in Style</div>

  <nav class="navbar">
    <div class="nav-left">
      <a href="product_list.php">Shop</a>
      <a href="about.html">About</a>
    </div>
    <div class="nav-logo"><a href="../index.html">Heaven</a></div>
    <div class="nav-right">
      <a href="contact.html">Contact</a>
      <a href="login.html" class="nav-icon" aria-label="Login">&#128100;</a>
      <a href="cart.php" class="nav-icon" aria-label="Cart">&#128722;
        <span class="cart-count" id="cartCount">
          <?= array_sum(array_column($cart, 'qty')) ?>
        </span>
      </a>
    </div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">&times;</button>
    <a href="product_list.php">Shop</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
    <a href="cart.php">Cart</a>
  </div>

  <div class="cart-page">
    <div class="cart-wrap">

      <!-- Left: Items -->
      <div>
        <h1 class="cart-title">Your Cart</h1>

        <?php if (empty($cart)): ?>
          <div class="cart-empty">
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added anything yet.</p>
            <a href="product_list.php" class="btn-primary">Start Shopping</a>
          </div>
        <?php else: ?>

          <form method="POST" action="cart_action.php" id="cartForm">
            <input type="hidden" name="action" value="clear" />
            <button type="submit" class="clear-cart"
              onclick="return confirm('Clear entire cart?')">Clear cart</button>
          </form>

          <div class="cart-items">
            <?php foreach ($cart as $id => $item):
              $sub = $item['price'] * $item['qty'];
            ?>
            <div class="cart-item" id="item-<?= $id ?>">
              <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" />
              <div class="cart-item-info">
                <h3><?= htmlspecialchars($item['name']) ?></h3>
                <p class="unit-price">Rs <?= number_format($item['price'], 0) ?> each</p>
              </div>
              <div class="cart-item-controls">
                <span class="subtotal" id="sub-<?= $id ?>">Rs <?= number_format($sub, 0) ?></span>
                <div class="qty-row">
                  <button type="button" class="qty-btn" onclick="changeQty(<?= $id ?>, -1)">−</button>
                  <input type="number" class="qty-input" id="qty-<?= $id ?>"
                    value="<?= $item['qty'] ?>" min="1" max="99"
                    onchange="updateQty(<?= $id ?>)" />
                  <button type="button" class="qty-btn" onclick="changeQty(<?= $id ?>, 1)">+</button>
                </div>
                <button class="remove-btn" onclick="removeItem(<?= $id ?>)">Remove</button>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

        <?php endif; ?>
      </div>

      <!-- Right: Summary -->
      <?php if (!empty($cart)): ?>
      <div class="cart-summary">
        <h2>Order Summary</h2>
        <div class="summary-row">
          <span>Subtotal</span>
          <span id="summarySubtotal">Rs <?= number_format($subtotal, 0) ?></span>
        </div>
        <div class="summary-row">
          <span>Tax <span class="tax-note">(13%)</span></span>
          <span id="summaryTax">Rs <?= number_format($tax, 0) ?></span>
        </div>
        <div class="summary-row total">
          <span>Grand Total</span>
          <span id="summaryTotal">Rs <?= number_format($total, 0) ?></span>
        </div>
        <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
        <a href="product_list.php" class="btn-continue">Continue Shopping</a>
      </div>
      <?php endif; ?>

    </div>
  </div>

  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-brand"><h3>Heaven</h3><p>Luxury bags and accessories.</p></div>
      <div class="footer-links"><h4>Shop</h4><a href="product_list.php">All Products</a></div>
      <div class="footer-links"><h4>Help</h4><a href="contact.html">Contact Us</a></div>
      <div class="footer-links"><h4>Follow Us</h4><a href="#">Instagram</a></div>
    </div>
    <div class="footer-bottom"><p>&copy; 2025 Heaven. All rights reserved.</p></div>
  </footer>

  <script src="../js/main.js"></script>
  <script>
    initMobileMenu();

    const TAX = 0.13;
    const prices = <?= json_encode(array_map(fn($i) => ['price' => (float)$i['price'], 'qty' => (int)$i['qty']], $cart)) ?>;
    const cartPrices = {};
    <?php foreach ($cart as $id => $item): ?>
    cartPrices[<?= $id ?>] = <?= (float)$item['price'] ?>;
    <?php endforeach; ?>

    function changeQty(id, delta) {
      const input = document.getElementById('qty-' + id);
      let val = parseInt(input.value) + delta;
      if (val < 1) val = 1;
      if (val > 99) val = 99;
      input.value = val;
      updateQty(id);
    }

    function updateQty(id) {
      const qty = parseInt(document.getElementById('qty-' + id).value) || 1;
      const price = cartPrices[id];
      const sub = price * qty;

      // Update subtotal display
      document.getElementById('sub-' + id).textContent = 'Rs ' + sub.toLocaleString('en-IN', {maximumFractionDigits:0});

      // Recalculate totals
      recalculate();

      // Persist to session
      fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update&id=${id}&qty=${qty}&ajax=1`
      });
    }

    function removeItem(id) {
      const row = document.getElementById('item-' + id);
      if (row) row.remove();
      delete cartPrices[id];
      recalculate();

      fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=remove&id=${id}&ajax=1`
      }).then(r => r.json()).then(d => {
        document.getElementById('cartCount').textContent = d.count;
        if (d.count === 0) location.reload();
      });
    }

    function recalculate() {
      let subtotal = 0;
      Object.keys(cartPrices).forEach(id => {
        const qty = parseInt(document.getElementById('qty-' + id)?.value || 0);
        subtotal += cartPrices[id] * qty;
      });
      const tax   = subtotal * TAX;
      const total = subtotal + tax;

      const fmt = v => 'Rs ' + Math.round(v).toLocaleString('en-IN');
      document.getElementById('summarySubtotal').textContent = fmt(subtotal);
      document.getElementById('summaryTax').textContent      = fmt(tax);
      document.getElementById('summaryTotal').textContent    = fmt(total);
    }
  </script>
</body>
</html>
