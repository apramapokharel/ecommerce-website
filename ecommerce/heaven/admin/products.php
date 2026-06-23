<?php
require '_auth.php';
require '../db.php';

$msg = $err = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name  = trim($_POST['name']  ?? '');
        $cat   = trim($_POST['category'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $desc  = trim($_POST['description'] ?? '');
        $image = trim($_POST['image'] ?? '');

        if (!$name || !$cat || $price <= 0) {
            $err = 'Name, category and a valid price are required.';
        } else {
            if ($action === 'add') {
                $pdo->prepare('INSERT INTO products (name,category,price,description,image) VALUES (?,?,?,?,?)')
                    ->execute([$name, $cat, $price, $desc, $image]);
                $msg = 'Product added successfully.';
            } else {
                $id = intval($_POST['id']);
                $pdo->prepare('UPDATE products SET name=?,category=?,price=?,description=?,image=? WHERE id=?')
                    ->execute([$name, $cat, $price, $desc, $image, $id]);
                $msg = 'Product updated.';
            }
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
        $msg = 'Product deleted.';
    }
}

$search = trim($_GET['search'] ?? '');
$cat    = trim($_GET['cat']    ?? '');
$cats   = ['Tote Bags','Shoulder Bags','Crossbody','Accessories'];

$where = []; $params = [];
if ($search) { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($cat && in_array($cat, $cats)) { $where[] = 'category=?'; $params[] = $cat; }
$sql = 'SELECT * FROM products' . ($where ? ' WHERE '.implode(' AND ',$where) : '') . ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Products – Heaven Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body>
<?php include '_sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h1>Products</h1>
    <button class="btn btn-dark" onclick="openAdd()">+ Add Product</button>
  </div>
  <div class="content">

    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <!-- Filter -->
    <form method="GET" class="filter-bar">
      <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>" />
      <select name="cat">
        <option value="">All Categories</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= $c ?>" <?= $cat===$c?'selected':'' ?>><?= $c ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-dark btn-sm">Filter</button>
      <?php if ($search||$cat): ?><a href="products.php" class="btn btn-outline btn-sm">Clear</a><?php endif; ?>
    </form>

    <div class="table-card">
      <table>
        <thead>
          <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
          <tr>
            <td><img class="img-preview" src="<?= htmlspecialchars($p['image']) ?>" alt="" /></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td>Rs <?= number_format($p['price'], 0) ?></td>
            <td style="display:flex;gap:0.5rem;">
              <button class="btn btn-outline btn-sm"
                onclick='openEdit(<?= json_encode($p) ?>)'>Edit</button>
              <form method="POST" onsubmit="return confirm('Delete this product?')">
                <input type="hidden" name="action" value="delete" />
                <input type="hidden" name="id" value="<?= $p['id'] ?>" />
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (!$products): ?>
          <tr><td colspan="5" style="text-align:center;color:#aaa;padding:2rem;">No products found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay" id="productModal">
  <div class="modal">
    <h3 id="modalTitle">Add Product</h3>
    <form method="POST">
      <input type="hidden" name="action" id="formAction" value="add" />
      <input type="hidden" name="id"     id="formId"     value="" />
      <div class="form-row">
        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name" id="fName" required />
        </div>
        <div class="form-group">
          <label>Category</label>
          <select name="category" id="fCat">
            <?php foreach ($cats as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Price (Rs)</label>
        <input type="number" name="price" id="fPrice" min="0" step="0.01" required />
      </div>
      <div class="form-group">
        <label>Image URL</label>
        <input type="text" name="image" id="fImage" placeholder="https://..." />
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" id="fDesc"></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn btn-dark">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const modal = document.getElementById('productModal');
function openAdd() {
  document.getElementById('modalTitle').textContent = 'Add Product';
  document.getElementById('formAction').value = 'add';
  document.getElementById('formId').value = '';
  ['fName','fPrice','fImage','fDesc'].forEach(id => document.getElementById(id).value = '');
  modal.classList.add('open');
}
function openEdit(p) {
  document.getElementById('modalTitle').textContent = 'Edit Product';
  document.getElementById('formAction').value = 'edit';
  document.getElementById('formId').value   = p.id;
  document.getElementById('fName').value    = p.name;
  document.getElementById('fPrice').value   = p.price;
  document.getElementById('fImage').value   = p.image;
  document.getElementById('fDesc').value    = p.description;
  document.getElementById('fCat').value     = p.category;
  modal.classList.add('open');
}
function closeModal() { modal.classList.remove('open'); }
modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
</script>
</body>
</html>
