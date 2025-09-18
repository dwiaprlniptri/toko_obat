<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/header_user.php';

// Ambil data user
$uid = (int)$_SESSION['user_id'];
$userData = $conn->query("SELECT username, email FROM users WHERE user_id = $uid")->fetch_assoc();

// Ambil riwayat pesanan user
$orders = $conn->query("
    SELECT o.*, 
           COUNT(oi.item_id) as item_count,
           GROUP_CONCAT(p.product SEPARATOR ', ') as products
    FROM orders o 
    LEFT JOIN order_items oi ON o.order_id = oi.order_id 
    LEFT JOIN products p ON oi.product_id = p.product_id
    WHERE o.user_id = $uid 
    GROUP BY o.order_id 
    ORDER BY o.tanggal_pemesanan DESC
");
?>

<div class="purchase-history-container">
    <h1 class="page-title">Riwayat Pembelian</h1>
    
    <?php if ($orders->num_rows > 0): ?>
        <div class="table-container">
            <table class="purchase-table">
                <thead>
                    <tr>
                        <th>Kode Invoice</th>
                        <th>Tanggal</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr>
                            <td class="invoice-code">ID-<?= strtoupper(substr(md5($order['order_id']), 0, 12)) ?></td>
                            <td class="order-date"><?= date('l, d F Y', strtotime($order['tanggal_pemesanan'])) ?></td>
                            <td class="payment-method">
                                <?php
                                $paymentMethod = $order['payment_method'] ?? 'cod';
                                switch($paymentMethod) {
                                    case 'card': echo 'KARTU KREDIT/DEBIT'; break;
                                    case 'paypal': echo 'PAYPAL'; break;
                                    case 'cod': echo 'CASH ON DELIVERY'; break;
                                    default: echo strtoupper($paymentMethod);
                                }
                                ?>
                            </td>
                            <td class="total-amount"><?= rupiah($order['subtotal']) ?></td>
                            <td class="status">
                                <span class="status-badge status-<?= $order['status'] ?>">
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
                                </span>
                            </td>
                            <td class="actions">
                                <a href="view_invoice.php?id=<?= $order['order_id'] ?>" 
                                   class="action-btn view-btn" 
                                   title="Lihat Invoice">
                                    👁️
                                </a>
                                <a href="download_invoice.php?id=<?= $order['order_id'] ?>" 
                                   class="action-btn download-btn" 
                                   title="Download PDF">
                                    ⬇️
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="no-orders">
            <p>😔 Anda belum memiliki riwayat pembelian</p>
            <a href="index.php" class="btn">Mulai Belanja</a>
        </div>
    <?php endif; ?>
    
    <div class="back-button">
        <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
    </div>
</div>

<style>
.purchase-history-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    margin-top: 120px;
}

.page-title {
    text-align: center;
    color: #17b9c7;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 30px;
}

.table-container {
    overflow-x: auto;
    margin-bottom: 30px;
}

.purchase-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.purchase-table thead {
    background: #17b9c7;
    color: #fff;
}

.purchase-table th {
    padding: 15px 12px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.purchase-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.purchase-table tbody tr:hover {
    background: #f8f9fa;
}

.invoice-code {
    font-family: 'Courier New', monospace;
    font-weight: bold;
    color: #333;
}

.order-date {
    color: #666;
    font-size: 14px;
}

.payment-method {
    color: #555;
    font-size: 13px;
    font-weight: 500;
}

.total-amount {
    font-weight: bold;
    color: #17b9c7;
    font-size: 16px;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-paid {
    background: #d4edda;
    color: #155724;
}

.status-shipped {
    background: #cce5ff;
    color: #004085;
}

.status-selesai {
    background: #d1ecf1;
    color: #0c5460;
}

.status-batal {
    background: #f8d7da;
    color: #721c24;
}

.actions {
    text-align: center;
}

.action-btn {
    display: inline-block;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    text-decoration: none;
    margin: 0 3px;
    font-size: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.view-btn {
    background: #28a745;
    color: #fff;
}

.view-btn:hover {
    background: #218838;
    transform: scale(1.1);
}

.download-btn {
    background: #17b9c7;
    color: #fff;
}

.download-btn:hover {
    background: #149aa7;
    transform: scale(1.1);
}

.no-orders {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no-orders p {
    font-size: 18px;
    margin-bottom: 20px;
}

.back-button {
    text-align: center;
    margin-top: 30px;
}

.btn-back {
    display: inline-block;
    background: #17b9c7;
    color: #fff;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #149aa7;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .purchase-history-container {
        margin: 100px 10px 20px;
        padding: 15px;
    }
    
    .page-title {
        font-size: 24px;
    }
    
    .purchase-table th,
    .purchase-table td {
        padding: 10px 8px;
        font-size: 13px;
    }
    
    .action-btn {
        width: 30px;
        height: 30px;
        font-size: 14px;
    }
}
</style>
