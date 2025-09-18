<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
include '../includes/header_user.php';

// Ambil ID produk dari URL
$id = (int)($_GET['id'] ?? 0);

// Query produk
$p = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();

if (!$p) {
    echo "<div class='error'>Produk tidak ditemukan</div>";
    include '../includes/footer_user.php';
    exit;
}
?>

<h2><?= escape($p['product']) ?></h2>

<div class="grid" style="grid-template-columns:300px 1fr">
    <div>
        <img class="product" style="height:300px" src="../assets/img/<?= escape($p['image']) ?>" alt="<?= escape($p['product']) ?>">
    </div>

    <div>
        <p><?= rupiah($p['product_price']) ?> • stock: <?= (int)$p['stock'] ?></p>
        <p><?= nl2br(escape($p['description'])) ?></p>

        <form method="post" action="cart.php">
            <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">

            <label>Jumlah</label>
            <input type="number" name="amount" min="1" max="<?= (int)$p['stock'] ?>" value="1" required>

            <button class="btn" name="add_to_cart">Tambah ke Keranjang</button>
        </form>
    </div>
</div>