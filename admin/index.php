<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Ambil data statistik
$totProduk = $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'] ?? 0;
$totOrder  = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'] ?? 0;
$totUser   = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'] ?? 0;
$totRevenue = $conn->query("SELECT SUM(subtotal) AS total FROM orders WHERE status='paid'")->fetch_assoc()['total'] ?? 0;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard - Toko Obat</title>
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="products.php">Produk</a>
            <a href="orders.php">Pemesanan</a>
            <a href="logout.php" class="btn danger">Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-container">
            <h2>Dashboard Admin</h2>
            <div class="grid">
                <div class="card">
                    <div class="pad">
                        <h3>Total Produk</h3>
                        <p><?= number_format($totProduk) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="pad">
                        <h3>Total Pesanan</h3>
                        <p><?= number_format($totOrder) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="pad">
                        <h3>Total Pelanggan</h3>
                        <p><?= number_format($totUser) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="pad">
                        <h3>Pendapatan</h3>
                        <p>Rp <?= number_format($totRevenue, 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

