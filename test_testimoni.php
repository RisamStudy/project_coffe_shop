<?php
echo "<h2>Test Koneksi Database dan Query Testimoni</h2>";

// Test koneksi
include "PHP/koneksi.php";

if (!$conn) {
    echo "<p style='color: red;'>Koneksi database GAGAL!</p>";
    die();
} else {
    echo "<p style='color: green;'>Koneksi database BERHASIL!</p>";
}

// Test query
echo "<h3>Test Query Testimoni:</h3>";
$query = "SELECT * FROM testimoni ORDER BY Tanggal DESC";
echo "<p>Query: <code>$query</code></p>";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<p style='color: red;'>Query GAGAL: " . mysqli_error($conn) . "</p>";
} else {
    echo "<p style='color: green;'> Query BERHASIL!</p>";
    
    $num_rows = mysqli_num_rows($result);
    echo "<p style='color: blue;'> Jumlah data: <strong>$num_rows</strong></p>";
    
    if ($num_rows > 0) {
        echo "<h3>Data Testimoni:</h3>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Email</th><th>Pesan</th><th>Foto</th><th>Tanggal</th></tr>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['ID'] . "</td>";
            echo "<td>" . $row['Email'] . "</td>";
            echo "<td>" . substr($row['Pesan'], 0, 50) . "...</td>";
            echo "<td>" . ($row['Foto'] ? $row['Foto'] : 'NULL') . "</td>";
            echo "<td>" . $row['Tanggal'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test tampilan seperti di index.php
        echo "<h3>Test Tampilan Seperti di Index.php:</h3>";
        mysqli_data_seek($result, 0); // Reset pointer
        
        while ($row = mysqli_fetch_assoc($result)) {
            $email = $row['Email'];
            $emailParts = explode("@", $email);
            $maskedEmail = substr($emailParts[0],0,2)."***@".$emailParts[1];
            $foto = !empty($row['Foto']) ? $row['Foto'] : 'default.jpg';
            
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
            echo "<p><strong>Email:</strong> $maskedEmail</p>";
            echo "<p><strong>Pesan:</strong> " . $row['Pesan'] . "</p>";
            echo "<p><strong>Foto:</strong> $foto</p>";
            echo "<p><strong>Tanggal:</strong> " . $row['Tanggal'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p style='color: orange;'> Tidak ada data testimoni</p>";
    }
}

mysqli_close($conn);

echo "<br><br><a href='index.php'> Kembali ke Index</a>";
echo " | <a href='setup_database.php'> Setup Database</a>";
?>