<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];

    // Tambahkan tanggal otomatis
    $tanggal = date("Y-m-d H:i:s");

    $query = "INSERT INTO testimoni (Nama, Email, Pesan, Tanggal) 
              VALUES ('$nama', '$email', '$pesan', '$tanggal')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Terima kasih atas testimoninya!');window.location='../index.php#testimoni';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
