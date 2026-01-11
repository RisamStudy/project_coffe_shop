<?php
include "koneksi.php";

// Validasi ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../index.php#testimoni");
    exit;
}

$id = intval($_GET['id']); // Konversi ke integer untuk keamanan

// Cek apakah data exists
$check = mysqli_query($conn, "SELECT ID FROM testimoni WHERE ID = $id");
if (mysqli_num_rows($check) == 0) {
    header("Location: ../index.php#testimoni");
    exit;
}

// Hapus testimoni
$result = mysqli_query($conn, "DELETE FROM testimoni WHERE ID = $id");

if ($result) {
    // Berhasil dihapus
    header("Location: ../index.php#testimoni?deleted=success");
} else {
    // Gagal menghapus
    header("Location: ../index.php#testimoni?deleted=error");
}
exit;
?>