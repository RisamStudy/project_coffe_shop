<?php
// File untuk setup database dan tabel
$servername = "localhost";
$username = "root";
$password = "";

// Koneksi tanpa database dulu
$conn = mysqli_connect($servername, $username, $password);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi berhasil!<br>";

// Buat database
$sql = "CREATE DATABASE IF NOT EXISTS db_coffee";
if (mysqli_query($conn, $sql)) {
    echo "Database db_coffee berhasil dibuat atau sudah ada<br>";
} else {
    echo "Error membuat database: " . mysqli_error($conn) . "<br>";
}

// Pilih database
mysqli_select_db($conn, "db_coffee");

// Buat tabel testimoni
$sql = "CREATE TABLE IF NOT EXISTS testimoni (
    ID int(11) NOT NULL AUTO_INCREMENT,
    Email varchar(255) NOT NULL,
    Pesan text NOT NULL,
    Foto varchar(255) DEFAULT NULL,
    Tanggal date NOT NULL,
    PRIMARY KEY (ID)
)";

if (mysqli_query($conn, $sql)) {
    echo "Tabel testimoni berhasil dibuat atau sudah ada<br>";
} else {
    echo "Error membuat tabel testimoni: " . mysqli_error($conn) . "<br>";
}

// Buat tabel transaksi
$sql = "CREATE TABLE IF NOT EXISTS transaksi (
    id int(11) NOT NULL AUTO_INCREMENT,
    nama_pemesan varchar(255) NOT NULL,
    telp_pemesan varchar(20) NOT NULL,
    total_harga decimal(10,2) NOT NULL,
    tanggal datetime NOT NULL,
    PRIMARY KEY (id)
)";

if (mysqli_query($conn, $sql)) {
    echo "Tabel transaksi berhasil dibuat atau sudah ada<br>";
} else {
    echo "Error membuat tabel transaksi: " . mysqli_error($conn) . "<br>";
}

// Buat tabel transaksi_detail
$sql = "CREATE TABLE IF NOT EXISTS transaksi_detail (
    id int(11) NOT NULL AUTO_INCREMENT,
    id_transaksi int(11) NOT NULL,
    id_menu int(11) NOT NULL,
    jumlah int(11) NOT NULL,
    harga_satuan decimal(10,2) NOT NULL,
    subtotal decimal(10,2) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id)
)";

if (mysqli_query($conn, $sql)) {
    echo "Tabel transaksi_detail berhasil dibuat atau sudah ada<br>";
} else {
    echo "Error membuat tabel transaksi_detail: " . mysqli_error($conn) . "<br>";
}

// Insert data testimoni contoh
$sql = "INSERT IGNORE INTO testimoni (ID, Email, Pesan, Foto, Tanggal) VALUES
(1, 'john@example.com', 'Kopi di sini sangat enak! Pelayanannya juga ramah.', NULL, '2024-01-10'),
(2, 'sarah@gmail.com', 'Tempat yang nyaman untuk nongkrong. Croissant-nya recommended!', NULL, '2024-01-11'),
(3, 'mike@yahoo.com', 'Americano terbaik di kota! Pasti akan kembali lagi.', NULL, '2024-01-12')";

if (mysqli_query($conn, $sql)) {
    echo "Data testimoni contoh berhasil ditambahkan<br>";
} else {
    echo "Error menambahkan data testimoni: " . mysqli_error($conn) . "<br>";
}

// Cek data testimoni
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM testimoni");
$row = mysqli_fetch_assoc($result);
echo "Total testimoni di database: " . $row['total'] . "<br>";

mysqli_close($conn);

echo "<br><a href='index.php'>Kembali ke halaman utama</a>";
?>