<?php
session_start();
require '../db.php';

$categories = ['Tote Bags', 'Shoulder Bags', 'Crossbody', 'Accessories'];

$search   = trim($_GET['search']   ?? '');
$category = trim($_GET['category'] ?? '');

// Build query dynamically
$where  = [];
$params = [];

if ($search !== '') {
    $where[]  = '(name LIKE ? OR description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category !== '' && in_array($category, $categories)) {
    $where[]  = 'category = ?';
    $params[] = $category;
}

$sql = 'SELECT * FROM products';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .shop-hero {
      background: #f5f0eb;
      text-align: center;
      padding: 4rem 2rem 2.5rem;
    }
    .shop-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3rem;
      font-weight: 400;
    }

    /* Search & Filter Bar */
    .search-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      align-items: center;
      padding: 1.5rem 3rem;
      border-bottom: 1px solid #ebebeb;
      background: #fff;
    }
    .search-bar form {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      align-items: center;
      width: 100%;
    }
    .search-bar input[type="text"] {
      flex: 1;
      min-width: 200px;
      padding: 0.6rem 1rem;
      border: 1px solid #ccc;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
    }
    .search-bar input[type="text"]:focus { outline: none; border-color: #1a1a1a; }
    .search-bar select {
      padding: 0.6rem 1rem;
      border: 1px solid #ccc;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      background: #fff;
      cursor: pointer;
    }
    .search-bar button {
      padding: 0.6rem 1.6rem;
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
    .search-bar button:hover { background: #333; }
    .clear-link {
      font-size: 0.82rem;
      color: #888;
      text-decoration: underline;
      white-space: nowrap;
    }
    .clear-link:hover { color: #1a1a1a; }

    /* Result info */
    .result-info {
      padding: 1rem 3rem 0;
      font-size: 0.85rem;
      color: #888;
    }
    .result-info strong { color: #1a1a1a; }

    /* Category pills */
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
    .cat-pill:hover, .cat-pill.active {
      background: #1a1a1a;
      color: #fff;
      border-color: #1a1a1a;
    }

    .shop-grid-section { padding: 2rem 3rem 5rem; }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 5rem 2rem;
      color: #aaa;
    }
    .empty-state h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 400;
      margin-bottom: 0.5rem;
      color: #555;
    }

    @media (max-width: 768px) {
      .search-bar, .result-info, .cat-pills, .shop-grid-section { padding-left: 1.5rem; padding-right: 1.5rem; }
    }
    .add-to-cart-btn {
      width: 100%;
      padding: 0.55rem;
      background: #1a1a1a;
      color: #fff;
      border: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.78rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.2s;
    }
    .add-to-cart-btn:hover { background: #333; }
    .add-to-cart-btn.added { background: #2e7d32; }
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
      <a href="login.html" class="nav-icon" aria-label="Login / Register">&#128100;</a>
      <a href="cart.php" class="nav-icon" aria-label="Cart">&#128722; <span class="cart-count" id="cartCount"><?= array_sum(array_column($_SESSION['cart'] ?? [], 'qty')) ?></span></a>
    </div>
    <button class="hamburger" aria-label="Open menu">&#9776;</button>
  </nav>

  <div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">&times;</button>
    <a href="product_list.php">Shop</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
  </div>

  <div class="shop-hero">
    <h1>All Products</h1>
  </div>

  <!-- Search & Filter -->
  <div class="search-bar">
    <form method="GET" action="product_list.php">
      <input
        type="text"
        name="search"
        placeholder="Search by name or description..."
        value="<?= htmlspecialchars($search) ?>"
      />
      <select name="category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>>
            <?= $cat ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Search</button>
      <?php if ($search || $category): ?>
        <a href="product_list.php" class="clear-link">Clear filters</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Category Pills -->
  <div class="cat-pills">
    <a href="product_list.php" class="cat-pill <?= !$category ? 'active' : '' ?>">All</a>
    <?php foreach ($categories as $cat): ?>
      <a href="product_list.php?category=<?= urlencode($cat) ?><?= $search ? '&search='.urlencode($search) : '' ?>"
         class="cat-pill <?= $category === $cat ? 'active' : '' ?>">
        <?= $cat ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Result count -->
  <div class="result-info">
    <?php if ($search || $category): ?>
      <strong><?= count($products) ?></strong> result<?= count($products) !== 1 ? 's' : '' ?> found
      <?= $search ? ' for "<strong>'.htmlspecialchars($search).'</strong>"' : '' ?>
      <?= $category ? ' in <strong>'.htmlspecialchars($category).'</strong>' : '' ?>
    <?php else: ?>
      Showing all <strong><?= count($products) ?></strong> products
    <?php endif; ?>
  </div>

  <!-- Product Grid -->
  <div class="shop-grid-section">
    <?php if (empty($products)): ?>
      <div class="empty-state">
        <h3>No products found</h3>
        <p>Try a different search term or category.</p>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $p): ?>
          <div class="product-card">
            <a href="product.php?id=<?= $p['id'] ?>" style="text-decoration:none;color:inherit;">
            <div class="product-img">
              <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy" />
              <span class="product-badge"><?= htmlspecialchars($p['category']) ?></span>
            </div>
            <div class="product-info">
              <h3><?= htmlspecialchars($p['name']) ?></h3>
              <p style="font-size:0.8rem;color:#888;margin-bottom:0.3rem;"><?= htmlspecialchars($p['description']) ?></p>
              <p class="price">Rs <?= number_format($p['price'], 0) ?></p>
            </div>
            </a>
              <form method="POST" action="cart_action.php" style="margin-top:0.6rem;">
                <input type="hidden" name="action" value="add" />
                <input type="hidden" name="id" value="<?= $p['id'] ?>" />
                <input type="hidden" name="ajax" value="1" />
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
              </form>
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
  <script>
    initMobileMenu();

    // AJAX Add to Cart
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('form');
        const data = new URLSearchParams(new FormData(form));
        fetch('cart_action.php', { method: 'POST', body: data })
          .then(r => r.json())
          .then(d => {
            document.getElementById('cartCount').textContent = d.count;
            btn.textContent = 'Added ✓';
            btn.classList.add('added');
            setTimeout(() => {
              btn.textContent = 'Add to Cart';
              btn.classList.remove('added');
            }, 1500);
          });
      });
    });
  </script>
</body>
</html>
