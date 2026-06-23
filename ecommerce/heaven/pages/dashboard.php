<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login_page.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Account – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .dashboard-page {
      min-height: calc(100vh - 72px);
      background: #f5f0eb;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1rem;
    }
    .dashboard-card {
      background: #fff;
      width: 100%;
      max-width: 520px;
      padding: 3rem 2.5rem;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      text-align: center;
    }
    .dashboard-card h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      font-weight: 400;
      margin-bottom: 0.5rem;
    }
    .dashboard-card p { color: #7a6a5a; font-size: 0.95rem; margin-bottom: 2rem; }
    .dashboard-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .dashboard-actions a {
      padding: 0.75rem 1.8rem;
      font-size: 0.82rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      border: 1px solid #1a1a1a;
      color: #1a1a1a;
      transition: background 0.2s, color 0.2s;
    }
    .dashboard-actions a:hover { background: #1a1a1a; color: #fff; }
    .dashboard-actions a.logout { background: #1a1a1a; color: #fff; }
    .dashboard-actions a.logout:hover { background: #333; }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="nav-left">
      <a href="shop.html">Shop</a>
      <a href="about.html">About</a>
    </div>
    <div class="nav-logo"><a href="../index.html">Heaven</a></div>
    <div class="nav-right">
      <a href="contact.html">Contact</a>
      <span style="font-size:0.82rem; letter-spacing:0.06em;">Hi, <?= $username ?></span>
      <a href="logout.php" class="nav-auth">Logout</a>
      <a href="#" class="nav-icon">&#128722; <span class="cart-count">0</span></a>
    </div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">&times;</button>
    <a href="shop.html">Shop</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="dashboard-page">
    <div class="dashboard-card">
      <h1>Welcome, <?= $username ?></h1>
      <p>You're signed in to your Heaven account.</p>
      <div class="dashboard-actions">
        <a href="shop.html">Continue Shopping</a>
        <a href="logout.php" class="logout">Logout</a>
      </div>
    </div>
  </div>

  <script src="../js/main.js"></script>
  <script>initMobileMenu();</script>
</body>
</html>
