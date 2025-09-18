<?php

class SimplePDFGenerator {
    
    public static function generateInvoice($orderData, $items, $userData) {
        $orderId = $orderData['order_id'];
        $total = $orderData['total_harga'] ?? ($orderData['subtotal'] ?? 0);
        $date = date('d/m/Y H:i', strtotime($orderData['tanggal_pemesanan']));
        $paymentMethod = $orderData['payment_method'] ?? 'Cash on Delivery';
        
        // Start PDF content
        $pdf = self::getPDFHeader();
        $pdf .= self::getInvoiceHeader();
        $pdf .= '<div class="invoice-content">';
        $pdf .= self::getInvoiceInfo($orderId, $date, $userData, $paymentMethod);
        $pdf .= self::getInvoiceItems($items);
        $pdf .= self::getInvoiceTotal($total, $paymentMethod);
        $pdf .= self::getInvoiceFooter();
        $pdf .= '</div>';
        $pdf .= self::getPDFFooter();
        
        return $pdf;
    }
    
    private static function getPDFHeader() {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - Apotekku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .invoice-header {
            background: linear-gradient(135deg, #17b9c7, #149aa7);
            color: #fff;
            padding: 30px;
            text-align: center;
        }
        .logo {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .invoice-title {
            font-size: 24px;
            margin: 0;
        }
        .invoice-content {
            padding: 30px;
        }
        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .info-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .info-item { margin-bottom: 8px; color: #666; }
        .info-label { font-weight: bold; color: #333; }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        .items-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #17b9c7;
            color: #333;
            font-weight: 600;
        }
        .items-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .items-table tbody tr:hover { background: #f8f9fa; }
        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .total-final {
            font-size: 20px;
            font-weight: bold;
            color: #17b9c7;
            border-top: 2px solid #17b9c7;
            padding-top: 15px;
            margin-top: 15px;
        }
        .invoice-footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666;
        }
        @media (max-width: 768px) {
            .invoice-info { grid-template-columns: 1fr; gap: 20px; }
            .invoice-content { padding: 20px; }
        }
    </style>
</head>
<body>
<div class="invoice-container">';
    }
    
    private static function getInvoiceHeader() {
        return '<div class="invoice-header">
            <div class="logo">APOTEKKU</div>
            <h1 class="invoice-title">INVOICE</h1>
        </div>';
    }

    private static function getInvoiceInfo($orderId, $date, $userData, $paymentMethod) {
        // Normalize payment method to human-readable labels similar to the page view
        $paymentText = $paymentMethod;
        switch (strtolower((string)$paymentMethod)) {
            case 'card': $paymentText = 'Kartu Kredit/Debit'; break;
            case 'paypal': $paymentText = 'PayPal'; break;
            case 'cod':
            case 'cash on delivery': $paymentText = 'Cash on Delivery'; break;
            default: $paymentText = ucfirst((string)$paymentMethod);
        }
        
        $username = htmlspecialchars($userData['username'] ?? '', ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($userData['email'] ?? '', ENT_QUOTES, 'UTF-8');
        
        return '<div class="invoice-info">
            <div class="info-section">
                <h3>Informasi Invoice</h3>
                <div class="info-item"><span class="info-label">Nomor Invoice:</span> #' . $orderId . '</div>
                <div class="info-item"><span class="info-label">Tanggal:</span> ' . $date . '</div>
            </div>
            <div class="info-section">
                <h3>Informasi Pelanggan</h3>
                <div class="info-item"><span class="info-label">Username:</span> ' . $username . '</div>
                <div class="info-item"><span class="info-label">Email:</span> ' . $email . '</div>
                <div class="info-item"><span class="info-label">Metode Pembayaran:</span> ' . htmlspecialchars($paymentText, ENT_QUOTES, 'UTF-8') . '</div>
            </div>
        </div>';
    }
    
    private static function getInvoiceItems($items) {
        $html = '<table class="items-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>';
        
        foreach ($items as $item) {
            $productName = htmlspecialchars($item['p']['product'] ?? '', ENT_QUOTES, 'UTF-8');
            $unitPrice = isset($item['p']['product_price']) ? (float)$item['p']['product_price'] : (isset($item['price']) ? (float)$item['price'] : 0);
            $qty = (int)($item['qty'] ?? 0);
            $subtotal = isset($item['subtotal']) ? (float)$item['subtotal'] : ($qty * $unitPrice);
            $html .= '<tr>
                <td>' . $productName . '</td>
                <td>Rp ' . number_format($unitPrice, 0, ',', '.') . '</td>
                <td>' . $qty . '</td>
                <td>Rp ' . number_format($subtotal, 0, ',', '.') . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table>';
        return $html;
    }
    
    private static function getInvoiceTotal($total, $paymentMethod) {
        return '<div class="total-section">
            <div class="total-line"><span>Subtotal:</span><span>Rp ' . number_format((float)$total, 0, ',', '.') . '</span></div>
            <div class="total-line"><span>Ongkos Kirim:</span><span>Gratis</span></div>
            <div class="total-line total-final"><span>TOTAL:</span><span>Rp ' . number_format((float)$total, 0, ',', '.') . '</span></div>
        </div>';
    }
    
    private static function getInvoiceFooter() {
        return '<div class="invoice-footer">
            <p>Terima kasih telah berbelanja di Apotekku!</p>
            <p>Jika ada pertanyaan, silakan hubungi customer service kami.</p>
            <p>Email: info@apotekku.com | Telp: (021) 1234-5678</p>
        </div>';
    }
    
    private static function getPDFFooter() {
        return '</div></body></html>';
    }
    
    public static function savePDF($content, $filename) {
        $filepath = '../invoices/' . $filename;
        
        // Create invoices directory if it doesn't exist
        if (!file_exists('../invoices')) {
            mkdir('../invoices', 0777, true);
        }
        
        file_put_contents($filepath, $content);
        return $filepath;
    }
    
    public static function generatePDFFile($orderData, $items, $userData) {
        $content = self::generateInvoice($orderData, $items, $userData);
        $filename = 'invoice_' . $orderData['order_id'] . '_' . date('YmdHis') . '.html';
        return self::savePDF($content, $filename);
    }
}
?>
