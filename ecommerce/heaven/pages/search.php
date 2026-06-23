<?php
session_start();
require '../db.php';

$categories = ['Tote Bags', 'Shoulder Bags', 'Crossbody', 'Accessories'];

// Support both GET and POST
$input    = array_merge($_GET, $_POST);
$search   = trim($input['search']   ?? '');
$category = trim($input['category'] ?? '');
$method   = $_SERVER['REQUEST_METHOD'];

$where  = [];
$params = [];

if ($search !== '') {
    $where[]  = '(name LIKE ? OR description LIKE ? OR category LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category !== '' && in_array($category, $categories)) {
    $where[]  = 'category = ?';
    $params[] = $category;
}

$sql = 'SELECT * FROM products';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY name ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count    = count($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Search – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .search-hero {
      background: #f5f0eb;
      padding: 3.5rem 2rem 2rem;
      text-align: center;
    }
    .search-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      font-weight: 400;
      margin-bottom: 1.5rem;
    }
    .search-form {
      display: flex;
      gap: 0.6rem;
      justify-content: center;
      flex-wrap: wrap;
      max-width: 680px;
      margin: 0 auto;
    }
    .search-form input[type="text"] {
      flex: 1;
      min-width: 220px;
      padding: 0.75rem 1rem;
      border: 1px solid #ccc;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
    }
    .search-form input[type="text"]:focus { outline: none; border-color: #1a1a1a; }
    .search-form select {
      padding: 0.75rem 1rem;
      border: 1px solid #ccc;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      background: #fff;
      cursor: pointer;
    }
    .search-form button {
      padding: 0.75rem 1.8rem;
      background: #1a1a1a;
      color: #fff;
      border: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.2s;
    }
    .search-form button:hover { background: #333; }

    .results-bar {
      padding: 1.25rem 3rem 0;
      font-size: 0.85rem;
      color: #888;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    .results-bar strong { color: #1a1a1a; }
    .results-bar a { font-size: 0.82rem; color: #888; text-decoration: underline; }
    .results-bar a:hover { color: #1a1a1a; }

    .cat-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      padding: 1rem 3rem 0;
    }
    .cat-pill {
      padding: 0.35rem 1rem;
      border: 1px solid #ccc;
      font-size: 0.78rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #555;
      text-decoration: none;
      transition: all 0.2s;
    }
    .cat-pill:hover, .cat-pill.active { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }

    .results-grid { padding: 2rem 3rem 5rem; }

    .empty-state {
      text-align: center;
      padding: 5rem 2rem;
      color: #aaa;
    }
    .empty-state h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 400;
      color: #555;
      margin-bottom: 0.5rem;
    }
    .empty-state a { color: #1a1a1a; text-decoration: underline; }

    @media (max-width: 768px) {
      .results-bar, .cat-pills, .results-grid { padding-left: 1.5rem; padding-right: 1.5rem; }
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
      <a href="#" class="nav-icon">&#128722; <span class="cart-count">0</span></a>
    </div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">&times;</button>
    <a href="product_list.php">Shop</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
    <a href="login.html">Login</a>
  </div>

  <!-- Search Hero -->
  <div class="search-hero">
    <h1>Search Products</h1>
    <!-- Supports both GET and POST via method toggle -->
    <form class="search-form" method="GET" action="search.php" id="searchForm">
      <input
        type="text"
        name="search"
        placeholder="Search by name or category..."
        value="<?= htmlspecialchars($search) ?>"
        autofocus
      />
      <select name="category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>><?= $cat ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Search</button>
    </form>
  </div>

  <!-- Category Pills -->
  <div class="cat-pills">
    <a href="search.php" class="cat-pill <?= (!$category && !$search) ? 'active' : '' ?>">All</a>
    <?php foreach ($categories as $cat): ?>
      <a href="search.php?category=<?= urlencode($cat) ?>"
         class="cat-pill <?= $category === $cat && !$search ? 'active' : '' ?>">
        <?= $cat ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Results Info -->
  <div class="results-bar">
    <span>
      <?php if ($search || $category): ?>
        <strong><?= $count ?></strong> result<?= $count !== 1 ? 's' : '' ?>
        <?= $search   ? ' for "<strong>' . htmlspecialchars($search) . '</strong>"' : '' ?>
        <?= $category ? ' in <strong>' . htmlspecialchars($category) . '</strong>' : '' ?>
      <?php else: ?>
        Showing all <strong><?= $count ?></strong> products
      <?php endif; ?>
    </span>
    <?php if ($search || $category): ?>
      <a href="search.php">Clear search</a>
    <?php endif; ?>
  </div>

  <!-- Results -->
  <div class="results-grid">
    <?php if (empty($products)): ?>
      <div class="empty-state">
        <h3>No products found</h3>
        <p>Try a different keyword or <a href="search.php">browse all products</a>.</p>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $p): ?>
          <div class="product-card">
            <div class="product-img">
              <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy" />
              <span class="product-badge"><?= htmlspecialchars($p['category']) ?></span>
            </div>
            <div class="product-info">
              <h3><?= htmlspecialchars($p['name']) ?></h3>
              <p style="font-size:0.8rem;color:#888;margin-bottom:0.3rem;"><?= htmlspecialchars($p['description']) ?></p>
              <p class="price">Rs <?= number_format($p['price'], 0) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <h3>Heaven</h3>
        <p>Luxury bags and accessories crafted for the modern woman.</p>
      </div>
      <div class="footer-links">
        <h4>Shop</h4>
        <a href="product_list.php">All Products</a>
        <a href="search.php">Search</a>
      </div>
      <div class="footer-links">
        <h4>Help</h4>
        <a href="contact.html">Contact Us</a>
      </div>
      <div class="footer-links">
        <h4>Follow Us</h4>
        <a href="#">Instagram</a>
        <a href="#">Pinterest</a>
      </div>
    </div>
    <div class="footer-bottom"><p>&copy; 2025 Heaven. All rights reserved.</p></div>
  </footer>

  <script src="../js/main.js"></script>
  <script>initMobileMenu();</script>
</body>
</html>
