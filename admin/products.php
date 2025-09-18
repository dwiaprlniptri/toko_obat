<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Ambil semua produk
$rows = $conn->query("SELECT * FROM products ORDER BY product_id DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Produk - Admin Toko Obat</title>
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="products.php" class="active">Produk</a>
            <a href="orders.php">Pemesanan</a>
            <a href="logout.php" class="btn danger">Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-container">
            <h2>Kelola Produk</h2>

            <a class="btn" href="product_add.php">+ Tambah Produk</a>

            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th class="kanan">Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>

                    <?php while ($r = $rows->fetch_assoc()): ?>
                        <tr>
                            <td><?= $r['product_id'] ?></td>
                            <td><?= escape($r['product']) ?></td>
                            <td class="kanan"><?= rupiah($r['product_price']) ?></td>
                            <td><?= (int)$r['stock'] ?></td>
                            <td>
                                <a class="btn secondary" href="product_edit.php?id=<?= $r['product_id'] ?>">Edit</a>
                                <a class="btn danger" href="product_delete.php?id=<?= $r['product_id'] ?>" onclick="return confirm('Hapus produk?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

