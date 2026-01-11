<?php
include "koneksi.php";

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['cart'])) {
    die("Data tidak valid");
}

$nama = $data['namaPemesan'] ?? '';
$telp = $data['telpPemesan'] ?? '';
$cart = $data['cart'];

$total = 0;

// VALIDASI CART
foreach ($cart as $item) {
    if (!isset($item['jumlah'], $item['harga'])) {
        continue; // SKIP item rusak
    }
    $total += intval($item['harga']) * intval($item['jumlah']);
}

$validItem = false;

foreach ($cart as $item) {
    if (isset($item['jumlah']) && intval($item['jumlah']) > 0) {
        $validItem = true;
        break;
    }
}

if (!$validItem) {
    die("Keranjang kosong atau tidak valid");
}

$tanggal = date('Y-m-d H:i:s');

mysqli_query($conn, "
  INSERT INTO transaksi (nama_pemesan, telp_pemesan, total_harga, tanggal)
  VALUES ('$nama','$telp','$total','$tanggal')
") or die(mysqli_error($conn));

$id_transaksi = mysqli_insert_id($conn);

// SIMPAN DETAIL
foreach ($cart as $item) {
    if (!isset($item['id'], $item['jumlah'], $item['harga'])) {
        continue;
    }

    $id_menu = intval($item['id']);
    $jumlah  = intval($item['jumlah']);
    $harga   = intval($item['harga']);
    $subtotal = $harga * $jumlah;

    if ($jumlah <= 0) continue;

    mysqli_query($conn, "
      INSERT INTO transaksi_detail
      (id_transaksi, id_menu, jumlah, harga_satuan, subtotal)
      VALUES
      ($id_transaksi, $id_menu, $jumlah, $harga, $subtotal)
    ") or die(mysqli_error($conn));
}

echo "Pesanan berhasil! Total: Rp " . number_format($total,0,',','.');
