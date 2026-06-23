<?php
session_start();
require '../db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: product_list.php'); exit; }

// Fetch product
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) { header('Location: product_list.php'); exit; }

$msg = $err = '';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (empty($_SESSION['user_id'])) {
        $err = 'You must be logged in to leave a review.';
    } else {
        $rating = intval($_POST['rating'] ?? 0);
        $review = trim($_POST['review']  ?? '');
        $uname  = $_SESSION['username'];

        if ($rating < 1 || $rating > 5) {
            $err = 'Please select a rating between 1 and 5.';
        } elseif (strlen($review) < 5) {
            $err = 'Review must be at least 5 characters.';
        } else {
            // One review per user per product
            $check = $pdo->prepare('SELECT id FROM product_feedback WHERE product_id=? AND username=?');
            $check->execute([$id, $uname]);
            if ($check->fetch()) {
                $err = 'You have already reviewed this product.';
            } else {
                $pdo->prepare('INSERT INTO product_feedback (product_id, username, rating, review) VALUES (?,?,?,?)')
                    ->execute([$id, $uname, $rating, $review]);
                $msg = 'Thank you for your review!';
            }
        }
    }
}

// Fetch reviews
$reviews = $pdo->prepare('SELECT * FROM product_feedback WHERE product_id = ? ORDER BY created_at DESC');
$reviews->execute([$id]);
$reviews = $reviews->fetchAll(PDO::FETCH_ASSOC);

// Average rating
$avgStmt = $pdo->prepare('SELECT AVG(rating) as avg, COUNT(*) as total FROM product_feedback WHERE product_id = ?');
$avgStmt->execute([$id]);
$ratingData = $avgStmt->fetch(PDO::FETCH_ASSOC);
$avgRating  = round((float)$ratingData['avg'], 1);
$totalReviews = (int)$ratingData['total'];

// Cart count
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'qty'));

function stars($rating, $max = 5) {
    $out = '';
    for ($i = 1; $i <= $max; $i++) {
        $out .= $i <= $rating ? '★' : '☆';
    }
    return $out;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($product['name']) ?> – Heaven</title>
  <link rel="stylesheet" href="../css/nav.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    .product-detail-page { background: #f5f0eb; min-height: calc(100vh - 72px); padding: 3rem 2rem; }
    .product-detail-wrap { max-width: 1000px; margin: 0 auto; }

    /* Product Section */
    .product-detail {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      background: #fff;
      padding: 2.5rem;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      margin-bottom: 2.5rem;
    }
    .product-detail-img {
      width: 100%;
      aspect-ratio: 3/4;
      object-fit: cover;
      border-radius: 2px;
    }
    .product-detail-info { display: flex; flex-direction: column; gap: 1rem; }
    .product-detail-info .category {
      font-size: 0.75rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #888;
    }
    .product-detail-info h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 400;
    }
    .product-detail-info .price {
      font-size: 1.4rem;
      color: #1a1a1a;
    }
    .product-detail-info .desc {
      font-size: 0.9rem;
      color: #666;
      line-height: 1.7;
    }
    .rating-summary {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.88rem;
      color: #555;
    }
    .stars { color: #c8a96e; font-size: 1.1rem; letter-spacing: 2px; }
    .avg-num { font-size: 1rem; font-weight: 500; color: #1a1a1a; }
    .btn-add-detail {
      padding: 0.9rem;
      background: #1a1a1a;
      color: #fff;
      border: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: auto;
    }
    .btn-add-detail:hover { background: #333; }
    .btn-add-detail.added { background: #2e7d32; }

    /* Reviews Section */
    .reviews-section {
      background: #fff;
      padding: 2rem 2.5rem;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }
    .reviews-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 400;
      margin-bottom: 0.25rem;
    }
    .reviews-meta {
      font-size: 0.85rem;
      color: #888;
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    /* Review Form */
    .review-form { border-top: 1px solid #f0f0f0; padding-top: 1.75rem; margin-bottom: 2rem; }
    .review-form h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      font-weight: 400;
      margin-bottom: 1.25rem;
    }
    .star-picker { display: flex; gap: 0.25rem; margin-bottom: 1rem; }
    .star-picker input[type="radio"] { display: none; }
    .star-picker label {
      font-size: 1.8rem;
      color: #ddd;
      cursor: pointer;
      transition: color 0.15s;
    }
    .star-picker input[type="radio"]:checked ~ label,
    .star-picker label:hover,
    .star-picker label:hover ~ label { color: #ddd; }
    .star-picker { direction: rtl; display: inline-flex; }
    .star-picker label:hover,
    .star-picker label:hover ~ label,
    .star-picker input[type="radio"]:checked ~ label { color: #c8a96e; }
    .review-form textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #ddd;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      resize: vertical;
      min-height: 100px;
      margin-bottom: 1rem;
    }
    .review-form textarea:focus { outline: none; border-color: #1a1a1a; }
    .btn-review {
      padding: 0.7rem 2rem;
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
    .btn-review:hover { background: #333; }
    .login-prompt {
      background: #f5f0eb;
      padding: 1rem 1.25rem;
      font-size: 0.88rem;
      color: #7a6a5a;
      margin-bottom: 1.5rem;
    }
    .login-prompt a { color: #1a1a1a; text-decoration: underline; }

    /* Review Cards */
    .review-list { display: flex; flex-direction: column; gap: 1.25rem; }
    .review-card {
      border-bottom: 1px solid #f5f5f5;
      padding-bottom: 1.25rem;
    }
    .review-card:last-child { border-bottom: none; }
    .review-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.4rem;
    }
    .review-header .reviewer {
      font-size: 0.88rem;
      font-weight: 500;
    }
    .review-header .date {
      font-size: 0.78rem;
      color: #aaa;
    }
    .review-stars { color: #c8a96e; font-size: 1rem; margin-bottom: 0.4rem; }
    .review-text { font-size: 0.88rem; color: #555; line-height: 1.6; }
    .no-reviews { text-align: center; padding: 2rem; color: #aaa; font-size: 0.9rem; }

    .alert { padding: 0.75rem 1rem; font-size: 0.85rem; margin-bottom: 1rem; border-radius: 2px; }
    .alert-success { background: #eafaf1; color: #1e8449; }
    .alert-error   { background: #fdecea; color: #c0392b; }

    @media (max-width: 768px) {
      .product-detail { grid-template-columns: 1fr; gap: 1.5rem; }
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
        <span class="cart-count" id="cartCount"><?= $cartCount ?></span>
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

  <div class="product-detail-page">
    <div class="product-detail-wrap">

      <!-- Product Info -->
      <div class="product-detail">
        <img class="product-detail-img"
             src="<?= htmlspecialchars($product['image']) ?>"
             alt="<?= htmlspecialchars($product['name']) ?>" />
        <div class="product-detail-info">
          <span class="category"><?= htmlspecialchars($product['category']) ?></span>
          <h1><?= htmlspecialchars($product['name']) ?></h1>

          <?php if ($totalReviews > 0): ?>
          <div class="rating-summary">
            <span class="stars"><?= stars(round($avgRating)) ?></span>
            <span class="avg-num"><?= $avgRating ?></span>
            <span>(<?= $totalReviews ?> review<?= $totalReviews !== 1 ? 's' : '' ?>)</span>
          </div>
          <?php endif; ?>

          <p class="price">Rs <?= number_format($product['price'], 0) ?></p>
          <p class="desc"><?= htmlspecialchars($product['description']) ?></p>

          <form method="POST" action="cart_action.php" id="addCartForm">
            <input type="hidden" name="action" value="add" />
            <input type="hidden" name="id" value="<?= $product['id'] ?>" />
            <input type="hidden" name="ajax" value="1" />
            <button type="submit" class="btn-add-detail" id="addCartBtn">Add to Cart</button>
          </form>
        </div>
      </div>

      <!-- Reviews -->
      <div class="reviews-section">
        <h2>Customer Reviews</h2>
        <div class="reviews-meta">
          <?php if ($totalReviews > 0): ?>
            <span class="stars"><?= stars(round($avgRating)) ?></span>
            <strong><?= $avgRating ?> / 5</strong>
            <span>based on <?= $totalReviews ?> review<?= $totalReviews !== 1 ? 's' : '' ?></span>
          <?php else: ?>
            <span>No reviews yet — be the first!</span>
          <?php endif; ?>
        </div>

        <!-- Review Form -->
        <div class="review-form">
          <h3>Write a Review</h3>

          <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
          <?php if ($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

          <?php if (empty($_SESSION['user_id'])): ?>
            <div class="login-prompt">
              <a href="login.html">Sign in</a> to leave a review.
            </div>
          <?php else: ?>
            <form method="POST">
              <input type="hidden" name="submit_review" value="1" />

              <!-- Star Rating Picker (RTL trick for CSS-only hover) -->
              <div class="star-picker">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                  <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>"
                    <?= (isset($_POST['rating']) && $_POST['rating'] == $i) ? 'checked' : '' ?> />
                  <label for="star<?= $i ?>">★</label>
                <?php endfor; ?>
              </div>

              <textarea name="review" placeholder="Share your thoughts about this product..."><?= htmlspecialchars($_POST['review'] ?? '') ?></textarea>
              <button type="submit" class="btn-review">Submit Review</button>
            </form>
          <?php endif; ?>
        </div>

        <!-- Review List -->
        <?php if (empty($reviews)): ?>
          <div class="no-reviews">No reviews yet for this product.</div>
        <?php else: ?>
          <div class="review-list">
            <?php foreach ($reviews as $r): ?>
            <div class="review-card">
              <div class="review-header">
                <span class="reviewer"><?= htmlspecialchars($r['username']) ?></span>
                <span class="date"><?= date('M d, Y', strtotime($r['created_at'])) ?></span>
              </div>
              <div class="review-stars"><?= stars($r['rating']) ?></div>
              <p class="review-text"><?= htmlspecialchars($r['review']) ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-brand"><h3>Heaven</h3><p>Luxury bags and accessories crafted for the modern woman.</p></div>
      <div class="footer-links"><h4>Shop</h4><a href="product_list.php">All Products</a></div>
      <div class="footer-links"><h4>Help</h4><a href="contact.html">Contact Us</a></div>
      <div class="footer-links"><h4>Follow Us</h4><a href="#">Instagram</a><a href="#">Pinterest</a></div>
    </div>
    <div class="footer-bottom"><p>&copy; 2025 Heaven. All rights reserved.</p></div>
  </footer>

  <script src="../js/main.js"></script>
  <script>
    initMobileMenu();

    document.getElementById('addCartForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = document.getElementById('addCartBtn');
      fetch('cart_action.php', { method: 'POST', body: new URLSearchParams(new FormData(this)) })
        .then(r => r.json())
        .then(d => {
          document.getElementById('cartCount').textContent = d.count;
          btn.textContent = 'Added ✓';
          btn.classList.add('added');
          setTimeout(() => { btn.textContent = 'Add to Cart'; btn.classList.remove('added'); }, 1500);
        });
    });
  </script>
</body>
</html>
