<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/pdf_generator.php';
require_once '../includes/email_sender.php';

if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

// NOTE: Do not include header before processing POST, so redirects work

// Ambil item keranjang dan hitung total
$items = [];
$total = 0;

foreach ($_SESSION['cart'] ?? [] as $pid => $qty) {
    $pid = (int)$pid;
    $p = $conn->query("SELECT * FROM products WHERE product_id = $pid")->fetch_assoc();
    if (!$p) continue;

    $qty = min($qty, (int)$p['stock']); // batasi jumlah sesuai stok
    $subtotal = $qty * $p['product_price'];

    $items[] = ['p' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
    $total += $subtotal;
}

// Proses pembayaran
if (isset($_POST['process_payment']) && $items) {
    $uid = (int)($_SESSION['user_id'] ?? 0);
    // Whitelist payment method
    $payment_method = in_array($_POST['payment_method'] ?? '', ['card','paypal','cod'], true)
        ? $_POST['payment_method']
        : 'cod';
    $payment_status = 'pending';
    
    // Set status berdasarkan metode pembayaran
    if ($payment_method === 'cod') {
        $payment_status = 'pending';
    } else {
        $payment_status = 'processing';
    }

    // Ensure numeric total
    $total = (float)$total;

    // Insert order with robust fallbacks across schema variants
    $order_id = 0;
    $sqlAttempts = [
        "INSERT INTO orders(user_id, subtotal, status, payment_method, payment_status) VALUES($uid, $total, 'pending', '$payment_method', '$payment_status')",
        "INSERT INTO orders(user_id, subtotal, status, payment_method, payment_status) VALUES($uid, $total, 'pending', '$payment_method', '$payment_status')",
        "INSERT INTO orders(user_id, subtotal, status) VALUES($uid, $total, 'pending')",
        "INSERT INTO orders(user_id, subtotal, status) VALUES($uid, $total, 'pending')",
    ];

    foreach ($sqlAttempts as $sql) {
        if ($conn->query($sql)) { $order_id = $conn->insert_id; break; }
    }
    if (!$order_id) { die('Gagal menyimpan pesanan: ' . escape($conn->error)); }

    // Insert item order dan update stok
    foreach ($items as $it) {
        $pid   = (int)$it['p']['product_id'];
        $qty   = (int)$it['qty'];
        $product_price = (float)$it['p']['product_price'];

        $conn->query("INSERT INTO order_items(order_id, product_id, amount, price) VALUES($order_id, $pid, $qty, $product_price)");
        $conn->query("UPDATE products SET stock = stock - $qty WHERE product_id = $pid");
    }

    // Ambil data user untuk invoice
    $userData = $conn->query("SELECT username, email FROM users WHERE user_id = $uid")->fetch_assoc();
    
    // Ambil data order lengkap
    $orderData = $conn->query("SELECT * FROM orders WHERE order_id = $order_id")->fetch_assoc();
    $orderData['payment_method'] = $payment_method;
    $orderData['payment_status'] = $payment_status;
    
    // Generate PDF Invoice
    try {
        $pdfPath = SimplePDFGenerator::generatePDFFile($orderData, $items, $userData);
        
        // Send email dengan invoice
        $emailSent = EmailSender::sendInvoiceEmail($userData['email'], $orderData, $items, $userData, $pdfPath);
        
        if ($emailSent) {
            $successMessage = "Pembayaran berhasil! Invoice telah dikirim ke email Anda.";
        } else {
            $successMessage = "Pembayaran berhasil! Invoice tersimpan di sistem.";
        }
    } catch (Exception $e) {
        $successMessage = "Pembayaran berhasil! Terjadi kesalahan saat mengirim email.";
    }

    // Kosongkan keranjang
    $_SESSION['cart'] = [];

    header("Location: orders.php?ok=1&order_id=$order_id&msg=" . urlencode($successMessage));
    exit;
}
?>

<?php include '../includes/header_user.php'; ?>
<h2>Pembayaran</h2>

<?php if (!$items): ?>
    <p>Keranjang kosong. <a class="btn" href="index.php">Belanja</a></p>
<?php else: ?>
    <div class="payment-container">
        <div class="payment-methods">
            <h3>Pilih Metode Pembayaran</h3>
            <form method="post" id="paymentForm">
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="card" required>
                        <div class="payment-card">
                            <div class="payment-icon">💳</div>
                            <div class="payment-info">
                                <h4>Kartu Debit/Kredit</h4>
                                <p>Visa, Mastercard, BCA, Mandiri</p>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="paypal" required>
                        <div class="payment-card">
                            <div class="payment-icon">🅿️</div>
                            <div class="payment-info">
                                <h4>PayPal</h4>
                                <p>Bayar dengan akun PayPal Anda</p>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" required>
                        <div class="payment-card">
                            <div class="payment-icon">💰</div>
                            <div class="payment-info">
                                <h4>Cash on Delivery (COD)</h4>
                                <p>Bayar saat barang diterima</p>
                            </div>
                        </div>
                    </label>
                </div>

                <div class="payment-actions">
                    <a class="btn secondary" href="cart.php">Kembali ke Keranjang</a>
                    <button type="submit" name="process_payment" class="btn">Proses Pembayaran</button>
                </div>
            </form>
        </div>

        <div class="order-summary">
            <h3>Ringkasan Pembelian</h3>
            <div class="summary-content">
                <div class="summary-items">
                    <?php foreach ($items as $it): ?>
                        <div class="summary-item">
                            <div class="item-info">
                                <h4><?= escape($it['p']['product']) ?></h4>
                                <p><?= rupiah($it['p']['product_price']) ?> × <?= (int)$it['qty'] ?></p>
                            </div>
                            <div class="item-total">
                                <?= rupiah($it['subtotal']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-total">
                    <div class="total-line">
                        <span>Subtotal:</span>
                        <span><?= rupiah($total) ?></span>
                    </div>
                    <div class="total-line">
                        <span>Ongkos Kirim:</span>
                        <span>Gratis</span>
                    </div>
                    <div class="total-line total-final">
                        <span>Total:</span>
                        <span><?= rupiah($total) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<link rel="stylesheet" href="../assets/css/payment.css">
