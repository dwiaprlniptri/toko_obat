<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login for cart access
if (!isLoggedIn()) {
    header("Location: ../auth/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

include '../includes/header_user.php';

// Inisialisasi keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah produk ke keranjang
if (isset($_POST['add_to_cart'])) {
    $pid = (int)$_POST['product_id'];
    $qty = max(1, (int)$_POST['amount']);
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + $qty;
    echo "<div class='notice'>Produk ditambahkan ke keranjang</div>";
}

// Beli langsung (dari halaman produk)
if (isset($_GET['buy'])) {
    $pid = (int)$_GET['buy'];
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
    echo "<div class='notice'>Produk ditambahkan ke keranjang</div>";
}

// Hapus produk dari keranjang
if (isset($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    unset($_SESSION['cart'][$pid]);
}

// Update jumlah produk
if (isset($_POST['update_qty'])) {
    $pid = (int)$_POST['product_id'];
    $qty = max(0, (int)$_POST['qty']);
    
    if ($qty == 0) {
        unset($_SESSION['cart'][$pid]);
    } else {
        $_SESSION['cart'][$pid] = $qty;
    }
    header("Location: cart.php");
    exit;
}

// Ambil detail produk dari database
$items = [];
$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    $p = $conn->query("SELECT * FROM products WHERE product_id = $pid")->fetch_assoc();
    if (!$p) continue;

    $p['amount']   = $qty;
    $p['subtotal'] = $qty * $p['product_price'];
    $items[]       = $p;
    $total        += $p['subtotal'];
}
?>

<h2>Keranjang</h2>

<?php if (!$items): ?>
    <p>Keranjang kosong. <a class="btn" href="index.php">Belanja</a></p>
<?php else: ?>
    <table>
        <tr>
            <th>Produk</th>
            <th class="kanan">Harga</th>
            <th>Jumlah</th>
            <th class="kanan">Subtotal</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= escape($it['product']) ?></td>
                <td class="kanan"><?= rupiah($it['product_price']) ?></td>
                <td>
                    <form method="post" style="display: inline-flex; align-items: center; gap: 5px;">
                        <input type="hidden" name="product_id" value="<?= $it['product_id'] ?>">
                        <button type="submit" name="update_qty" value="decrease" class="qty-btn" 
                                onclick="this.form.qty.value = Math.max(0, parseInt(this.form.qty.value) - 1); return true;">-</button>
                        <input type="number" name="qty" value="<?= (int)$it['amount'] ?>" min="0" max="<?= (int)$it['stock'] ?>" 
                               style="width: 60px; text-align: center; padding: 5px; border: 1px solid #ddd; border-radius: 4px;">
                        <button type="submit" name="update_qty" value="increase" class="qty-btn"
                                onclick="this.form.qty.value = Math.min(<?= (int)$it['stock'] ?>, parseInt(this.form.qty.value) + 1); return true;">+</button>
                    </form>
                </td>
                <td class="kanan"><?= rupiah($it['subtotal']) ?></td>
                <td>
                    <a class="btn danger" href="cart.php?remove=<?= $it['product_id'] ?>">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <th colspan="3" class="kanan">Total</th>
            <th class="kanan"><?= rupiah($total) ?></th>
            <th></th>
        </tr>
    </table>

    <div class="cart-actions">
        <a class="btn secondary" href="index.php">Lanjut Belanja</a>
        <a class="btn" href="payment.php">Bayar</a>
    </div>
<?php endif; ?>


