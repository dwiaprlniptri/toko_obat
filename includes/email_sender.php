<?php
/**
 * Email Sender for Invoice Delivery
 */

class EmailSender {
    
    public static function sendInvoiceEmail($to, $orderData, $items, $userData, $pdfPath) {
        $orderId = $orderData['order_id'];
        $total = $orderData['total_harga'];
        $date = date('d/m/Y H:i', strtotime($orderData['tanggal_pemesanan']));
        
        $subject = "Invoice #$orderId - Apotekku";
        
        $message = self::getEmailTemplate($orderData, $items, $userData, $pdfPath);
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: Apotekku <noreply@apotekku.com>',
            'Reply-To: info@apotekku.com',
            'X-Mailer: PHP/' . phpversion()
        ];
        
   
        $success = mail($to, $subject, $message, implode("\r\n", $headers));
        
        return $success;
    }
    
    private static function getEmailTemplate($orderData, $items, $userData, $pdfPath) {
        $orderId = $orderData['order_id'];
        $total = $orderData['total_harga'];
        $date = date('d/m/Y H:i', strtotime($orderData['tanggal_pemesanan']));
        $paymentMethod = $orderData['payment_method'] ?? 'Cash on Delivery';
        
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= '<tr>
                <td style="padding: 8px; border-bottom: 1px solid #eee;">' . htmlspecialchars($item['p']['product']) . '</td>
                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">Rp ' . number_format($item['p']['product_price'], 0, ',', '.') . '</td>
                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: center;">' . $item['qty'] . '</td>
                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">Rp ' . number_format($item['subtotal'], 0, ',', '.') . '</td>
            </tr>';
        }
        
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #' . $orderId . '</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #17b9c7; }
        .invoice-title { font-size: 20px; margin: 10px 0; }
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { padding: 5px 0; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th { background-color: #f5f5f5; padding: 10px; text-align: left; border: 1px solid #ddd; }
        .items-table td { padding: 8px; border: 1px solid #ddd; }
        .total-section { margin-top: 20px; text-align: right; }
        .total-line { margin: 5px 0; }
        .total-final { font-size: 18px; font-weight: bold; border-top: 2px solid #333; padding-top: 10px; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; padding: 10px 20px; background: #17b9c7; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">APOTEKKU</div>
            <div class="invoice-title">INVOICE</div>
        </div>
        
        <p>Halo ' . htmlspecialchars($userData['nama']) . ',</p>
        <p>Terima kasih telah melakukan pembelian di Apotekku! Berikut adalah detail pesanan Anda:</p>
        
        <table class="info-table">
            <tr>
                <td><strong>Nomor Invoice:</strong></td>
                <td>#' . $orderId . '</td>
            </tr>
            <tr>
                <td><strong>Tanggal Pesanan:</strong></td>
                <td>' . $date . '</td>
            </tr>
            <tr>
                <td><strong>Metode Pembayaran:</strong></td>
                <td>' . htmlspecialchars($paymentMethod) . '</td>
            </tr>
        </table>
        
        <h3>Detail Pesanan:</h3>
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
                ' . $itemsHtml . '
            </tbody>
        </table>
        
        <div class="total-section">
            <div class="total-line">
                <strong>Subtotal: Rp ' . number_format($total, 0, ',', '.') . '</strong>
            </div>
            <div class="total-line">
                Ongkos Kirim: <strong>Gratis</strong>
            </div>
            <div class="total-line total-final">
                <strong>TOTAL: Rp ' . number_format($total, 0, ',', '.') . '</strong>
            </div>
        </div>
        
        <p>Invoice lengkap telah dilampirkan dalam email ini. Silakan simpan sebagai bukti pembelian.</p>
        
        <div class="footer">
            <p>Terima kasih telah berbelanja di Apotekku!</p>
            <p>Jika ada pertanyaan, silakan hubungi customer service kami.</p>
            <p>Email: info@apotekku.com | Telp: (021) 1234-5678</p>
        </div>
    </div>
</body>
</html>';
    }
    
    public static function sendTestEmail($to, $subject, $message) {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: Apotekku <noreply@apotekku.com>',
            'Reply-To: info@apotekku.com',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        return mail($to, $subject, $message, implode("\r\n", $headers));
    }
}
?>
