<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/pdf_generator.php';

// Require login
if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

$orderId = (int)($_GET['id'] ?? 0);
$uid = (int)$_SESSION['user_id'];

// Ambil data order
$order = $conn->query("SELECT * FROM orders WHERE order_id = $orderId AND user_id = $uid")->fetch_assoc();

if (!$order) {
    header("Location: riwayat_pembelian.php");
    exit;
}

// Ambil data user
$userData = $conn->query("SELECT username, email FROM users WHERE user_id = $uid")->fetch_assoc();

// Ambil item order
$items = [];
$total = 0;
$orderItems = $conn->query("
    SELECT oi.*, p.product, p.product_price 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.product_id 
    WHERE oi.order_id = $orderId
");

while ($item = $orderItems->fetch_assoc()) {
    $subtotal = $item['amount'] * $item['price'];
    $items[] = [
        'p' => ['product' => $item['product'], 'product_price' => $item['product_price']],
        'qty' => $item['amount'],
        'subtotal' => $subtotal
    ];
    $total += $subtotal;
}

// Generate invoice data
$orderData = $order;
$orderData['payment_method'] = $order['payment_method'] ?? 'cod';
$orderData['payment_status'] = $order['payment_status'] ?? 'pending';

// Generate PDF content
$pdfContent = SimplePDFGenerator::generateInvoice($orderData, $items, $userData);

// Set headers for PDF download
$filename = 'Invoice_' . $orderId . '_' . date('YmdHis') . '.html';
header('Content-Type: text/html; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

// Output PDF content
echo $pdfContent;
?>
