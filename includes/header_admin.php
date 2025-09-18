<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - Toko Obat</title>
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<header class="nav admin">
  <div class="container">
    <a href="index.php" class="brand">Admin Panel</a>
    <nav>
      <a href="products.php">Produk</a>
      <a href="orders.php">Pesanan</a>
      <a href="../auth/logout.php">Logout</a>
    </nav>
  </div>
</header>
<main class="container">
