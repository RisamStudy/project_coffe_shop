<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    $fotoName = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    // Path relatif dari PHP folder ke img/user
    $folder = "../img/user/";

    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = pathinfo($fotoName, PATHINFO_EXTENSION);
    $fotoBaru = time() . "." . $ext;

    // PINDAHKAN FILE
    if (move_uploaded_file($tmp, $folder . $fotoBaru)) {
        $tanggal = date('Y-m-d');  // Format date sesuai dengan tipe kolom

        $query = "INSERT INTO testimoni (Email, Pesan, Foto, Tanggal) VALUES ('$email', '$pesan', '$fotoBaru', '$tanggal')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: ../index.php#testimoni");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error uploading file.";
    }
} else {
    header("Location: ../index.php");
}
exit;
