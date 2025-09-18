<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/header_user.php';

// Ambil item keranjang dan hitung total
$items = [];
$total = 0;

foreach ($_SESSION['cart'] ?? [] as $pid => $qty) {
    $p = $conn->query("SELECT * FROM products WHERE product_id = $pid")->fetch_assoc();
    if (!$p) continue;

    $qty = min($qty, (int)$p['stock']);
    $subtotal = $qty * $p['product_price'];

    $items[] = ['p' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
    $total += $subtotal;
}

// Proses konfirmasi pesanan
if (isset($_POST['confirm']) && $items) {
    $uid = (int)$_SESSION['user_id'];

    // Insert order
    $conn->query("INSERT INTO orders(user_id, total_harga, status) VALUES($uid, $total, 'pending')");
    $order_id = $conn->insert_id;

    // Insert item order dan update stok
    foreach ($items as $it) {
        $pid   = (int)$it['p']['product_id'];
        $qty   = (int)$it['qty'];
        $product_price = (float)$it['p']['product_price'];

        $conn->query("INSERT INTO order_items(order_id, product_id, amount, price) VALUES($order_id, $pid, $qty, $product_price)");
        $conn->query("UPDATE products SET stock = stock - $qty WHERE product_id = $pid");
    }

    // Kosongkan keranjang
    $_SESSION['cart'] = [];

    header("Location: orders.php?ok=1");
    exit;
}
?>

<h2>Checkout</h2>

<?php if (!$items): ?>
    <p>Keranjang kosong.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th class="kanan">Subtotal</th>
        </tr>

        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= escape($it['p']['product']) ?></td>
                <td><?= (int)$it['qty'] ?></td>
                <td class="kanan"><?= rupiah($it['subtotal']) ?></td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <th colspan="2" class="kanan">Total</th>
            <th class="kanan"><?= rupiah($total) ?></th>
        </tr>
    </table>

    <form method="post" style="margin-top:12px">
        <button class="btn" name="confirm">Konfirmasi Pesanan</button>
        <a class="btn secondary" href="cart.php">Kembali</a>
    </form>
<?php endif; ?>

