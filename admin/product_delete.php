<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: login.php"); 
    exit; 
}

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$conn->query("DELETE FROM products WHERE product_id=$id");
header("Location: products.php");
exit;
