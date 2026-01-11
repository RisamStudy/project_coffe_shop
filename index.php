<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Coffee Shop</title>
  <link rel="stylesheet" href="style.css?v=<?= time() ?>" />
</head>

<body>
  <!-- ===== HEADER ===== -->
  <header>
    <div class="navbar">
      <div class="brand">COFFEE SHOP</div>
      <nav>
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="#menu">Menu & Pemesanan</a></li>
          <li><a href="#testimoni">Testimoni</a></li>
          <li><a href="#about">About</a></li>
          <li>
            <button id="openCartBtn" class="btn">🛒 Lihat Keranjang</button>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- ===== HERO ===== -->
  <section class="hero">
    <div class="hero-text">
      <h1>Start your day with<br>Our Coffee</h1>
      <a href="#menu" class="btn">Buy Now</a>
    </div>
  </section>

  <!-- ===== MENU ===== -->
  <section id="menu" class="menu-section">
    <h2 class="menu-title">SEMUA MENU KAMI</h2>

    <div class="menu-filter">
      <button class="filter-btn active" data-filter="all">Semua</button>
      <button class="filter-btn" data-filter="hot">Hot</button>
      <button class="filter-btn" data-filter="cold">Cold</button>
      <button class="filter-btn" data-filter="bakery">Bakery</button>
    </div>

    <div class="menu-container">
      <div class="card hot" data-id="1" data-nama="Americano" data-harga="22000">
        <div class="name-box">Americano</div>
        <img src="img/Americano.jpg" alt="Americano">
        <div class="price">Rp 22.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card hot" data-id="2" data-nama="Espresso" data-harga="25000">
        <div class="name-box">Espresso</div>
        <img src="img/Espresso.jpg" alt="Espresso">
        <div class="price">Rp 25.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card hot" data-id="3" data-nama="Cappucino" data-harga="19000">
        <div class="name-box">Cappuccino</div>
        <img src="img/Cappucino.jpg" alt="Cappuccino">
        <div class="price">Rp 19.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card hot" data-id="4" data-nama="Hot Chocolate" data-harga="28000">
        <div class="name-box">Hot Chocolate</div>
        <img src="img/Hot Chocolate.jpg" alt="Hot Chocolate">
        <div class="price">Rp 28.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card cold" data-id="5" data-nama="Smoothie" data-harga="30000">
        <div class="name-box">Smoothie</div>
        <img src="img/Smoothie.jpg" alt="Smoothie">
        <div class="price">Rp 30.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card cold" data-id="6" data-nama="Iced Latte" data-harga="24000">
        <div class="name-box">Iced Latte</div>
        <img src="img/Iced Latte.jpg" alt="Iced Latte">
        <div class="price">Rp 24.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card cold" data-id="7" data-nama="Milk Shake" data-harga="35000">
        <div class="name-box">Milk Shake</div>
        <img src="img/Milk Shake.jpg" alt="Milk Shake">
        <div class="price">Rp 35.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card bakery" data-id="8" data-nama="Croissants" data-harga="24000">
        <div class="name-box">Croissant</div>
        <img src="img/Croissants.jpg" alt="Croissant">
        <div class="price">Rp 24.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
      <div class="card bakery" data-id="9" data-nama="Cookies" data-harga="8000">
        <div class="name-box">Cookies</div>
        <img src="img/Cookies.jpg" alt="Cookies">
        <div class="price">Rp 8.000</div>
        <button class="add-to-cart">Tambah ke Keranjang</button>
      </div>
    </div>

    <!-- ===== LIST PEMBELIAN ===== -->
    <div class="list-pembelian">
      <h3>Daftar Pembelian</h3>
      <div id="listItems"></div>
      <p>Total: Rp <span id="totalBelanja">0</span></p>
      <div class="list-actions">
        <button id="checkoutBtn">Checkout</button>
        <button id="generatePDFBtnList" class="btn-secondary">📄 Save PDF</button>
        <button id="printReceiptBtnList" class="btn-secondary">🖨️ Print</button>
      </div>
    </div>


    <!-- Popup Keranjang -->
    <div id="cartPopup" class="popup-overlay">
      <div class="popup-content">
        <span id="closeCartBtn" class="close-btn">&times;</span>
        <h2>Keranjang Anda</h2>
        <div id="cartItems"></div>
        <p>Total: Rp <span id="cartTotal">0</span></p>
        <div class="cart-actions">
          <button id="checkoutBtnPopup">Checkout</button>
          <button id="generatePDFBtn" class="btn-secondary">📄 Save PDF</button>
          <button id="printReceiptBtn" class="btn-secondary">🖨️ Print Receipt</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== TESTIMONI ===== -->
  <section id="testimoni" class="testimoni-section">
    <div class="testimoni-container">

      <div class="testimoni-form-wrapper">
        <form action="PHP/kirimfoto.php" method="POST" enctype="multipart/form-data">
          <input type="file" name="foto" accept="image/*" required>
          <input type="email" name="email" placeholder="Email" required>
          <textarea name="pesan" placeholder="Tulis testimoni..." required></textarea>
          <button type="submit">Kirim</button>
        </form>
      </div>

      <div class="testimoni-list-wrapper">
        <?php
          // Tampilkan notifikasi jika ada
          if (isset($_GET['updated'])) {
              if ($_GET['updated'] == 'success') {
                  echo "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;'>✅ Testimoni berhasil diupdate!</div>";
              } else {
                  echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;'>❌ Gagal mengupdate testimoni!</div>";
              }
          }
          
          if (isset($_GET['deleted'])) {
              if ($_GET['deleted'] == 'success') {
                  echo "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;'>✅ Testimoni berhasil dihapus!</div>";
              } else {
                  echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;'>❌ Gagal menghapus testimoni!</div>";
              }
          }
          
          include "PHP/koneksi.php";
          
          if (!$conn) {
              echo "<p style='color: red; text-align: center;'>Koneksi database gagal!</p>";
          } else {
              $result = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY Tanggal DESC");
              
              if (!$result) {
                  echo "<p style='color: red; text-align: center;'>Error query: " . mysqli_error($conn) . "</p>";
              } else if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                      $email = $row['Email'];
                      $emailParts = explode("@", $email);
                      $maskedEmail = substr($emailParts[0],0,2)."***@".$emailParts[1];
                      
                      // Perbaikan untuk foto
                      $foto = $row['Foto'];
                      if (!empty($foto) && file_exists("img/user/" . $foto)) {
                          $fotoSrc = "img/user/" . $foto;
                      } else {
                          // Gunakan placeholder online jika foto tidak ada
                          $fotoSrc = "https://via.placeholder.com/100x100/cccccc/666666?text=User";
                      }
        ?>
        <div class="testi">
          <div class="testi-header">
            <p class="email"><?= $maskedEmail ?></p>
            <div class="aksi">
              <a href="PHP/edit.php?id=<?= $row['ID'] ?>" title="Edit testimoni">✏️</a>
              <a href="PHP/hapus.php?id=<?= $row['ID'] ?>" onclick="return confirm('Yakin ingin menghapus testimoni ini?')" title="Hapus testimoni">🗑️</a>
            </div>
          </div>
          <div class="foto-wrapper">
            <img src="<?= $fotoSrc ?>" class="foto-profil" alt="Foto Profil">
          </div>
          <p class="pesan"><?= $row['Pesan'] ?></p>
          <small><?= $row['Tanggal'] ?></small>
        </div>
        <?php 
                  }
              } else {
                  echo "<p style='text-align: center; color: #666;'>Belum ada testimoni.</p>";
              }
          }
        ?>
      </div>
    </div>
  </section>

  <!-- ===== ABOUT ===== -->
  <section id="about" class="about-section">
    <div class="about-text">
      <h2>Tentang Kami</h2>
      <p>
        Coffee Shop kami berdiri untuk menghadirkan suasana hangat dan santai bagi para pecinta kopi.
        Kami menggunakan biji kopi pilihan dan bahan berkualitas agar setiap cangkir yang disajikan
        memberikan rasa terbaik. Nikmati juga beragam pastry dan bakery segar untuk menemani harimu.
      </p>
    </div>
    <div class="hours">
      <h2>Buka</h2>
      <h3>Setiap Hari<br>16.00 WIB - 23.00 WIB</h3>
    </div>
  </section>

  <script src="main.js?v=<?= time() ?>"></script> 
</body>
</html>
