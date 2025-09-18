<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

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
        'p' => ['product' => $item['product']],
        'price' => (float)$item['price'],
        'qty' => (int)$item['amount'],
        'subtotal' => $subtotal
    ];
    $total += $subtotal;
}

// Generate invoice data
$orderData = $order;
$orderData['payment_method'] = $order['payment_method'] ?? 'cod';
$orderData['payment_status'] = $order['payment_status'] ?? 'pending';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= $orderId ?> - Apotekku</title>
    <link rel="stylesheet" href="../assets/css/invoice.css">
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="logo">APOTEKKU</div>
            <h1 class="invoice-title">INVOICE</h1>
        </div>
        
        <div class="invoice-content">
            <div class="invoice-info">
                <div class="info-section">
                    <h3>Informasi Invoice</h3>
                    <div class="info-item">
                        <span class="info-label">Nomor Invoice:</span> #<?= $orderId ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal:</span> <?= date('d/m/Y H:i', strtotime($order['tanggal_pemesanan'])) ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span> 
                        <?php
                        switch($order['status']) {
                            case 'pending': echo 'Menunggu'; break;
                            case 'paid': echo 'Dibayar'; break;
                            case 'shipped': echo 'Dikirim'; break;
                            case 'selesai': echo 'Selesai'; break;
                            case 'batal': echo 'Dibatalkan'; break;
                            default: echo ucfirst($order['status']);
                        }
                        ?>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>Informasi Pelanggan</h3>
                    <div class="info-item">
                        <span class="info-label">Username:</span> <?= escape($userData['username']) ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span> <?= escape($userData['email']) ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Metode Pembayaran:</span> 
                        <?php
                        $paymentMethod = $order['payment_method'] ?? 'cod';
                        switch($paymentMethod) {
                            case 'card': echo 'Kartu Kredit/Debit'; break;
                            case 'paypal': echo 'PayPal'; break;
                            case 'cod': echo 'Cash on Delivery'; break;
                            default: echo ucfirst($paymentMethod);
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= escape($item['p']['product']) ?></td>
                            <td><?= rupiah($item['price'] ?? 0) ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= rupiah($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total-section">
                <div class="total-line">
                    <span>Subtotal:</span>
                    <span><?= rupiah($total) ?></span>
                </div>
                <div class="total-line">
                    <span>Ongkos Kirim:</span>
                    <span>Gratis</span>
                </div>
                <div class="total-line total-final">
                    <span>TOTAL:</span>
                    <span><?= rupiah($total) ?></span>
                </div>
            </div>
        </div>
        
        <div class="invoice-footer">
            <p>Terima kasih telah berbelanja di Apotekku!</p>
            <p>Jika ada pertanyaan, silakan hubungi customer service kami.</p>
            <p>Email: info@apotekku.com | Telp: (021) 1234-5678</p>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="download_invoice.php?id=<?= $orderId ?>" class="btn">⬇️ Download PDF</a>
        <a href="riwayat_pembelian.php" class="btn btn-secondary">← Kembali ke Riwayat</a>
    </div>
</body>
</html>
