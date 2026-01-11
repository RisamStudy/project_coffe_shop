<?php
// Terima data dari POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['data'])) {
        // Data dari form
        $input = json_decode($_POST['data'], true);
    } else {
        // Data dari JSON body
        $input = json_decode(file_get_contents('php://input'), true);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!$input || !isset($input['cart']) || empty($input['cart'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Data keranjang tidak valid']);
    exit;
}

$cart = $input['cart'];
$customerName = $input['customerName'] ?? 'Customer';
$customerPhone = $input['customerPhone'] ?? '-';

// Generate HTML untuk konversi ke PDF menggunakan browser
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - Coffee Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #c49b3f;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #c49b3f;
            font-size: 32px;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .header h2 {
            color: #666;
            font-size: 18px;
            margin: 10px 0;
        }
        .invoice-info {
            margin: 30px 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }
        .invoice-info div {
            padding: 10px;
        }
        .invoice-info strong {
            color: #c49b3f;
            display: inline-block;
            width: 80px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        th {
            background: linear-gradient(135deg, #c49b3f 0%, #d4af4a 100%);
            color: white;
            padding: 15px 10px;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
        }
        td {
            padding: 12px 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        td:nth-child(2) {
            text-align: left;
            font-weight: 500;
        }
        td:nth-child(4), td:nth-child(5) {
            text-align: right;
            font-family: monospace;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #e9ecef;
        }
        .grand-total {
            background: linear-gradient(135deg, #c49b3f 0%, #d4af4a 100%);
            color: white;
            font-size: 16px;
            font-weight: bold;
        }
        .grand-total td {
            border-color: #c49b3f;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding: 30px 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            border: 2px solid #c49b3f;
        }
        .footer h3 {
            color: #c49b3f;
            margin: 0 0 10px 0;
            font-size: 20px;
        }
        .footer p {
            margin: 5px 0;
            color: #666;
        }
        .print-btn {
            background: #c49b3f;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            margin: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .print-btn:hover {
            background: #a78432;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center;">
        <button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>
        <button class="print-btn" onclick="window.close()" style="background: #6c757d;">❌ Close</button>
    </div>
    
    <div class="header">
        <h1>☕ COFFEE SHOP</h1>
        <h2>Invoice Pembelian</h2>
    </div>
    
    <div class="invoice-info">
        <div>
            <p><strong>Invoice #:</strong> INV-' . date('YmdHis') . '</p>
            <p><strong>Tanggal:</strong> ' . date('d/m/Y H:i:s') . '</p>
        </div>
        <div>
            <p><strong>Nama:</strong> ' . htmlspecialchars($customerName) . '</p>
            <p><strong>Telepon:</strong> ' . htmlspecialchars($customerPhone) . '</p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 8%">No</th>
                <th style="width: 45%">Nama Item</th>
                <th style="width: 12%">Qty</th>
                <th style="width: 17%">Harga Satuan</th>
                <th style="width: 18%">Subtotal</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$grandTotal = 0;

foreach ($cart as $item) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $grandTotal += $subtotal;
    
    $html .= '
            <tr>
                <td>' . $no . '</td>
                <td>☕ ' . htmlspecialchars($item['nama']) . '</td>
                <td>' . $item['jumlah'] . '</td>
                <td>Rp ' . number_format($item['harga'], 0, ',', '.') . '</td>
                <td>Rp ' . number_format($subtotal, 0, ',', '.') . '</td>
            </tr>';
    
    $no++;
}

$html .= '
            <tr class="grand-total">
                <td colspan="4"><strong>💰 TOTAL PEMBAYARAN</strong></td>
                <td><strong>Rp ' . number_format($grandTotal, 0, ',', '.') . '</strong></td>
            </tr>
        </tbody>
    </table>
    
    <div class="footer">
        <h3>🙏 Terima kasih atas kunjungan Anda!</h3>
        <p><strong>Coffee Shop</strong></p>
        <p>📍 Alamat: Jl. Kopi Nikmat No. 123</p>
        <p>📞 Telepon: (021) 1234-5678</p>
        <p>🕐 Buka Setiap Hari: 16.00 - 23.00 WIB</p>
        <p style="margin-top: 15px; font-style: italic;">
            "Start your day with our coffee ☕"
        </p>
    </div>
</body>
</html>';

echo $html;
?>