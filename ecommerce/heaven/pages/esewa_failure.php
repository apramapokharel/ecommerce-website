<?php
session_start();
unset($_SESSION['pending_txn']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Payment Failed – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .navbar { position: sticky; top: 0; }
    .result-page {
      min-height: calc(100vh - 72px);
      background: #f5f0eb;
      display: flex; align-items: center; justify-content: center;
      padding: 3rem 1rem;
    }
    .result-card {
      background: #fff;
      max-width: 480px; width: 100%;
      padding: 3rem 2.5rem;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      text-align: center;
    }
    .icon { font-size: 3rem; margin-bottom: 1rem; }
    .result-card h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; font-weight: 400; margin-bottom: 0.75rem;
    }
    .result-card p { color: #7a6a5a; font-size: 0.9rem; margin-bottom: 2rem; }
    .actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .btn {
      padding: 0.8rem 1.8rem;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      transition: background 0.2s, color 0.2s;
    }
    .btn-dark { background: #1a1a1a; color: #fff; }
    .btn-dark:hover { background: #333; }
    .btn-outline { border: 1px solid #1a1a1a; color: #1a1a1a; }
    .btn-outline:hover { background: #1a1a1a; color: #fff; }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="nav-left"><a href="product_list.php">Shop</a></div>
    <div class="nav-logo"><a href="../index.html">Heaven</a></div>
    <div class="nav-right"><a href="cart.php" class="nav-icon">&#128722;</a></div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="result-page">
    <div class="result-card">
      <div class="icon">❌</div>
      <h1>Payment Failed</h1>
      <p>Your payment was not completed. Your cart is still saved — you can try again.</p>
      <div class="actions">
        <a href="checkout.php" class="btn btn-dark">Try Again</a>
        <a href="cart.php" class="btn btn-outline">Back to Cart</a>
      </div>
    </div>
  </div>
</body>
</html>
