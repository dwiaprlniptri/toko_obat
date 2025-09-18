<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Ambil ID order dari URL
$id = (int)($_GET['id'] ?? 0);

// Query detail order
$orderQuery = "
    SELECT o.*, u.username, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = $id
";
$order = $conn->query($orderQuery)->fetch_assoc();

if (!$order) {
    die("Order tidak ditemukan");
}

// Query item order
$itemsQuery = "
    SELECT oi.*, p.product
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = $id
";
$items = $conn->query($itemsQuery);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Pesanan - Admin Toko Obat</title>
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="products.php">Produk</a>
            <a href="orders.php" class="active">Pemesanan</a>
            <a href="logout.php" class="btn danger">Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-container">
            <h2>Detail Pesanan #<?= $order['order_id'] ?></h2>
            
            <div class="order-info">
                <p><strong>Pelanggan:</strong> <?= escape($order['username']) ?></p>
                <p><strong>Email:</strong> <?= escape($order['email']) ?></p>
                <p><strong>Status:</strong> <span class="status-badge <?= $order['status'] ?>"><?= escape($order['status']) ?></span></p>
                <p><strong>Tanggal:</strong> <?= $order['tanggal_pemesanan'] ?></p>
            </div>

            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th class="kanan">Harga</th>
                        <th class="kanan">Subtotal</th>
                    </tr>
                    <?php
                    $total = 0;
                    while ($it = $items->fetch_assoc()):
                        $sub = $it['amount'] * $it['price'];
                        $total += $sub;
                    ?>
                    <tr>
                        <td><?= escape($it['product']) ?></td>
                        <td><?= (int)$it['amount'] ?></td>
                        <td class="kanan"><?= rupiah($it['price']) ?></td>
                        <td class="kanan"><?= rupiah($sub) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <tr>
                        <th colspan="3" class="kanan">Total</th>
                        <th class="kanan"><?= rupiah($total) ?></th>
                    </tr>
                </table>
            </div>

            <div class="admin-actions">
                <a class="btn" href="orders.php">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>


