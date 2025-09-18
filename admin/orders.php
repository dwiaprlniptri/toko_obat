<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }
require_once '../config/database.php';
require_once '../includes/functions.php';

if(isset($_GET['action']) && isset($_GET['id'])){
  $id=(int)$_GET['id'];
  $action = $_GET['action'];
  if($action==='acc') {
    $conn->query("UPDATE orders SET status='paid' WHERE order_id=$id");
  } elseif($action==='ship') {
    $conn->query("UPDATE orders SET status='shipped' WHERE order_id=$id");
  } elseif($action==='complete') {
    $conn->query("UPDATE orders SET status='selesai' WHERE order_id=$id");
  } elseif($action==='cancel') {
    // restore stock when cancelling
    $items = $conn->query("SELECT * FROM order_items WHERE order_id=$id");
    while($it=$items->fetch_assoc()){
      $conn->query("UPDATE products SET stock=stock+".$it['amount']." WHERE product_id=".$it['product_id']);
    }
    $conn->query("UPDATE orders SET status='batal' WHERE order_id=$id");
  }
  header("Location: orders.php"); exit;
}

$orders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id=u.user_id ORDER BY o.order_id DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Pesanan - Admin Toko Obat</title>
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
            <h2>Kelola Pesanan</h2>
            
            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th class="kanan">Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                    <?php while($o=$orders->fetch_assoc()): ?>
                    <tr>
                        <td><?= $o['order_id'] ?></td>
                        <td><?= escape($o['username']) ?></td>
                        <td class="kanan"><?= rupiah($o['subtotal']) ?></td>
                        <td>
                            <span class="status-badge <?= $o['status'] ?>"><?= $o['status'] ?></span>
                        </td>
                        <td><?= $o['tanggal_pemesanan'] ?></td>
                        <td>
                            <?php if($o['status']=='pending'): ?>
                                <a class="btn" href="orders.php?action=acc&id=<?= $o['order_id'] ?>">ACC Bayar</a>
                                <a class="btn secondary" href="orders.php?action=cancel&id=<?= $o['order_id'] ?>" onclick="return confirm('Batalkan pesanan?')">Batal</a>
                            <?php elseif($o['status']=='paid'): ?>
                                <a class="btn" href="orders.php?action=ship&id=<?= $o['order_id'] ?>">Kirim</a>
                            <?php elseif($o['status']=='shipped'): ?>
                                <a class="btn" href="orders.php?action=complete&id=<?= $o['order_id'] ?>">Selesai</a>
                            <?php endif; ?>
                            <a class="btn secondary" href="orders_detail.php?id=<?= $o['order_id'] ?>">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

