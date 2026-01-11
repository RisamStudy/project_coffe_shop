<?php
require_once('tcpdf/tcpdf.php');

// Terima data dari POST request
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['cart']) || empty($input['cart'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Data keranjang tidak valid']);
    exit;
}

$cart = $input['cart'];
$customerName = $input['customerName'] ?? 'Customer';
$customerPhone = $input['customerPhone'] ?? '-';

// Buat instance TCPDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set informasi dokumen
$pdf->SetCreator('Coffee Shop');
$pdf->SetAuthor('Coffee Shop');
$pdf->SetTitle('Invoice - Coffee Shop');
$pdf->SetSubject('Invoice Pembelian');

// Set margin
$pdf->SetMargins(15, 20, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 25);

// Set font
$pdf->SetFont('helvetica', '', 10);

// Tambah halaman
$pdf->AddPage();

// Header
$pdf->SetFont('helvetica', 'B', 20);
$pdf->SetTextColor(196, 155, 63);
$pdf->Cell(0, 15, 'COFFEE SHOP', 0, 1, 'C');

$pdf->SetFont('helvetica', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, 'Invoice Pembelian', 0, 1, 'C');
$pdf->Ln(10);

// Informasi invoice
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(40, 8, 'Invoice #:', 0, 0);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 8, 'INV-' . date('YmdHis'), 0, 1);

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(40, 8, 'Tanggal:', 0, 0);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 8, date('d/m/Y H:i:s'), 0, 1);

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(40, 8, 'Nama:', 0, 0);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 8, $customerName, 0, 1);

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(40, 8, 'Telepon:', 0, 0);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 8, $customerPhone, 0, 1);

$pdf->Ln(10);

// Tabel header
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetFillColor(196, 155, 63);
$pdf->SetTextColor(255, 255, 255);

$pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
$pdf->Cell(80, 10, 'Nama Item', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Qty', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Harga Satuan', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Subtotal', 1, 1, 'C', true);

// Reset text color
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 11);

// Isi tabel
$no = 1;
$grandTotal = 0;

foreach ($cart as $item) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $grandTotal += $subtotal;
    
    $pdf->Cell(10, 8, $no, 1, 0, 'C');
    $pdf->Cell(80, 8, $item['nama'], 1, 0, 'L');
    $pdf->Cell(20, 8, $item['jumlah'], 1, 0, 'C');
    $pdf->Cell(35, 8, 'Rp ' . number_format($item['harga'], 0, ',', '.'), 1, 0, 'R');
    $pdf->Cell(35, 8, 'Rp ' . number_format($subtotal, 0, ',', '.'), 1, 1, 'R');
    
    $no++;
}

// Total
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(145, 10, 'TOTAL', 1, 0, 'C', true);
$pdf->SetFillColor(196, 155, 63);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(35, 10, 'Rp ' . number_format($grandTotal, 0, ',', '.'), 1, 1, 'R', true);

$pdf->Ln(15);

// Footer
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 6, 'Terima kasih atas kunjungan Anda!', 0, 1, 'C');
$pdf->Cell(0, 6, 'Coffee Shop - Buka Setiap Hari 16.00 - 23.00 WIB', 0, 1, 'C');

// Output PDF
$filename = 'Invoice_' . date('YmdHis') . '.pdf';
$pdf->Output($filename, 'D'); // 'D' untuk download
?>