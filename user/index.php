<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login for purchasing
if (!isLoggedIn()) {
    header("Location: ../auth/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

include '../includes/header_user.php';

// Handle search functionality
$search = $_GET['search'] ?? '';
$whereClause = '';
$searchParams = [];

if (!empty($search)) {
    $whereClause = "WHERE product LIKE ? OR description LIKE ?";
    $searchParams = ["%$search%", "%$search%"];
}

// Build query
$query = "SELECT * FROM products $whereClause ORDER BY product_id DESC";
$stmt = $conn->prepare($query);

if (!empty($searchParams)) {
    $stmt->bind_param("ss", $searchParams[0], $searchParams[1]);
}

$stmt->execute();
$rows = $stmt->get_result();
?>

<?php if(isset($_SESSION['user_id'])): ?>
  <h2>Selamat berbelanja, <?= escape($_SESSION['username'] ?? 'Customer') ?>!</h2>
<?php else: ?>
  <h2>Selamat berbelanja!</h2>
<?php endif; ?>

<!-- Search Form -->
<div class="search-container">
  <form method="GET" class="search-form">
    <div class="search-input-group">
      <input type="text" name="search" placeholder="Cari produk..." value="<?= escape($search) ?>" class="search-input">
      <button type="submit" class="search-btn">🔍</button>
    </div>
    <?php if (!empty($search)): ?>
      <a href="index.php" class="clear-search">Hapus Pencarian</a>
    <?php endif; ?>
  </form>
</div>

<?php if (!empty($search)): ?>
  <div class="search-results">
    <p>Hasil pencarian untuk: <strong>"<?= escape($search) ?>"</strong></p>
  </div>
<?php endif; ?>

<div class="grid">
<?php 
$hasResults = false;
while($r=$rows->fetch_assoc()): 
  $hasResults = true;
?>
  <div class="card">
    <img class="product" src="../assets/img/<?= escape($r['image']) ?>" alt="<?= escape($r['product']) ?>">
    <div class="pad">
      <h3><?= escape($r['product']) ?></h3>
      <p><?= rupiah($r['product_price']) ?> • stock: <?= (int)$r['stock'] ?></p>
      <div class="card-actions">
        <a class="btn" href="product-detail.php?id=<?= $r['product_id'] ?>">Detail</a>
        <a class="btn secondary" href="cart.php?buy=<?= $r['product_id'] ?>">Beli</a>
      </div>
    </div>
  </div>
<?php endwhile; ?>

<?php if (!$hasResults && !empty($search)): ?>
  <div class="no-results">
    <p> "Tidak ada produk yang ditemukan"<strong><?= escape($search) ?></strong>"</p>
    <a href="index.php" class="btn">Lihat Semua Produk</a>
  </div>
<?php endif; ?>
</div>

