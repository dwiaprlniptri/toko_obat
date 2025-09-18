<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

// Redirect to purchase history page
header("Location: riwayat_pembelian.php");
exit;
?>

