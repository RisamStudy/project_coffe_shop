<?php
echo "<h2>Debug Include Path</h2>";

echo "<p>Current directory: " . getcwd() . "</p>";
echo "<p>PHP file: " . __FILE__ . "</p>";

// Test include koneksi.php
echo "<h3>Test Include koneksi.php:</h3>";

if (file_exists("PHP/koneksi.php")) {
    echo "<p style='color: green;'>File PHP/koneksi.php EXISTS</p>";
    
    include "PHP/koneksi.php";
    
    if (isset($conn)) {
        echo "<p style='color: green;'>Variable \$conn tersedia</p>";
        
        if ($conn) {
            echo "<p style='color: green;'>Koneksi database berhasil</p>";
            
            // Test query
            $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM testimoni");
            if ($result) {
                $row = mysqli_fetch_assoc($result);
                echo "<p style='color: blue;'>Total testimoni: " . $row['total'] . "</p>";
            } else {
                echo "<p style='color: red;'>Query gagal: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p style='color: red;'>Koneksi database gagal</p>";
        }
    } else {
        echo "<p style='color: red;'>Variable \$conn tidak tersedia</p>";
    }
} else {
    echo "<p style='color: red;'>File PHP/koneksi.php NOT FOUND</p>";
}

echo "<br><a href='index.php'>Kembali ke Index</a>";
?>