<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .auth-page {
      min-height: calc(100vh - 72px);
      background: #f5f0eb;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1rem;
    }
    .auth-card {
      background: #fff;
      width: 100%;
      max-width: 420px;
      padding: 2.5rem 2rem;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    }
    .auth-card h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 400;
      text-align: center;
      margin-bottom: 0.4rem;
    }
    .auth-card .subtitle {
      text-align: center;
      font-size: 0.85rem;
      color: #7a6a5a;
      margin-bottom: 2rem;
    }
    .auth-card label {
      display: block;
      font-size: 0.75rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #555;
      margin-bottom: 0.35rem;
    }
    .auth-card input {
      width: 100%;
      padding: 0.7rem 0.9rem;
      border: 1px solid #ddd;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      margin-bottom: 1.2rem;
      transition: border-color 0.2s;
    }
    .auth-card input:focus { outline: none; border-color: #1a1a1a; }
    .auth-card .btn-submit {
      width: 100%;
      padding: 0.85rem;
      background: #1a1a1a;
      color: #fff;
      border: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.2s;
    }
    .auth-card .btn-submit:hover { background: #333; }
    .auth-switch {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.85rem;
      color: #555;
    }
    .auth-switch a { color: #1a1a1a; text-decoration: underline; }
    .alert {
      padding: 0.75rem 1rem;
      border-radius: 2px;
      font-size: 0.85rem;
      margin-bottom: 1.2rem;
      text-align: center;
    }
    .alert-error { background: #fdecea; color: #c0392b; }
    .alert-success { background: #eafaf1; color: #1e8449; }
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
      <a href="login.php" class="nav-icon" aria-label="Login / Register">&#128100;</a>
      <a href="#" class="nav-icon">&#128722; <span class="cart-count">0</span></a>
    </div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">&times;</button>
    <a href="shop.html">Shop</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
    <a href="login.php">Login / Register</a>
  </div>

  <div class="auth-page">
    <div class="auth-card">
      <h1>Welcome Back</h1>
      <p class="subtitle">Sign in to your Heaven account</p>

      <?php if (!empty($_SESSION['errors'])): ?>
        <?php foreach ($_SESSION['errors'] as $err): ?>
          <div class="alert alert-error"><?= htmlspecialchars($err) ?></div>
        <?php endforeach; unset($_SESSION['errors']); ?>
      <?php endif; ?>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <form id="loginForm" action="login.php" method="POST" novalidate>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" />

        <button type="submit" class="btn-submit">Sign In</button>
      </form>

      <div class="auth-switch">
        Don't have an account? <a href="register.html">Create one</a>
      </div>
    </div>
  </div>

  <script src="../js/main.js"></script>
  <script>
    initMobileMenu();
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const u = document.getElementById('username').value.trim();
      const p = document.getElementById('password').value;
      if (!u || !p) { e.preventDefault(); alert('Please fill in all fields.'); }
    });
  </script>
</body>
</html>
