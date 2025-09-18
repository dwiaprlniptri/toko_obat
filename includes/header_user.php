<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Toko Obat - User</title>
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="stylesheet" href="../assets/css/user.css">
<link rel="stylesheet" href="../assets/css/products.css">
</head>
<body>
<header class="nav">
  <div class="container">
 
    <a href="index.php" class="brand">
      <img src="../assets/img/Logo_Apotekku.png" alt="Logo Apotekku">
    </a>

    <nav>
      <a href="index.php">Produk</a>
      <a href="cart.php">Keranjang</a>
      <a href="riwayat_pembelian.php">Riwayat Pembelian</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <span class="welcome">Halo, <?= escape($_SESSION['username'] ?? 'User'); ?></span>
        <a href="../auth/logout.php">Logout</a>
      <?php else: ?>
        <a href="../auth/login.php">Login</a>
        <a href="../auth/register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
