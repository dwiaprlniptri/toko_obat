<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Proses simpan produk
if (isset($_POST['save'])) {
    $product      = $conn->real_escape_string($_POST['product']);
    $product_price     = (float)$_POST['product_price'];
    $stock      = (int)$_POST['stock'];
    $description = $conn->real_escape_string($_POST['description']);
    
    // Handle image upload
    $image = 'default.png'; // default image
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $target_dir = "../assets/img/";
        $target_file = $target_dir . basename($image);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = basename($image);
            } else {
                echo "<script>alert('Gagal mengupload gambar!');</script>";
            }
        } else {
            echo "<script>alert('Hanya gambar JPG, JPEG, PNG, dan GIF yang diperbolehkan!');</script>";
        }
    } 

    $conn->query("
        INSERT INTO products (product, description, product_price, stock, image)
        VALUES ('$product', '$description', $product_price, $stock, '$image')
    ");

    header("Location: products.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Produk - Admin Toko Obat</title>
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
            <h2>Tambah Produk</h2>

            <form method="post" enctype="multipart/form-data">
                <label>Nama Produk</label>
                <input type="text" name="product" required>

                <label>Harga</label>
                <input type="number" name="product_price" required>

                <label>Stok</label>
                <input type="number" name="stock" required>

                <label>Upload Gambar</label>
                <input type="file" name="image" accept="image/*">

                <label>Deskripsi</label>
                <textarea name="description"></textarea>

                <div class="admin-actions">
                    <button class="btn" name="save">Simpan</button>
                    <a class="btn secondary" href="products.php">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

