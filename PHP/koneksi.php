<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_coffee";

$conn = mysqli_connect($servername, $username, $password, $dbname);
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
