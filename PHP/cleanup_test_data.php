<?php
include "koneksi.php";

// Hapus data test
$deleteQuery = "DELETE FROM testimoni WHERE Email = 'test@example.com' OR Foto = 'test.jpg'";
if (mysqli_query($conn, $deleteQuery)) {
    echo "Data test berhasil dihapus<br>";
    echo "Affected rows: " . mysqli_affected_rows($conn) . "<br>";
} else {
    echo "Error: " . mysqli_error($conn) . "<br>";
}

// Hapus testimoni yang file fotonya tidak ada
$result = mysqli_query($conn, "SELECT * FROM testimoni");
$cleaned = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $fotoPath = "../img/user/" . $row['Foto'];
    
    if (!file_exists($fotoPath) && $row['Foto'] != '') {
        $deleteQuery = "DELETE FROM testimoni WHERE Email = '" . $row['Email'] . "' AND Tanggal = '" . $row['Tanggal'] . "'";
        mysqli_query($conn, $deleteQuery);
        echo "Menghapus testimoni dengan foto hilang: " . $row['Foto'] . "<br>";
        $cleaned++;
    }
}

echo "Selesai! $cleaned testimoni dengan foto hilang telah dihapus.<br>";
echo '<a href="../index.php#testimoni">Kembali ke halaman utama</a>';
?>