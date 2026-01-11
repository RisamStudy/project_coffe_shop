<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $pesan = $_POST['pesan'];

  $sql = "INSERT INTO testimoni (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Testimoni berhasil dikirim!'); window.location='index.php';</script>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
