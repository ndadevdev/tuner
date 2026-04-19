<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Halifa Tuner</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script defer src="script.js"></script>
  <style>
    #notif {
      color: green;
      display: none;
      margin-top: 10px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="container nav-container">
      <div class="logo">Halifa<span>Tuner</span></div>
      <nav>
        <ul class="nav-links" id="navLinks">
          <li><a href="#home">Home</a></li>
          <li><a href="#features">Fitur</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#contact">Kontak</a></li>
          <li><a href="histori.php">Histori</a></li>
          <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
        <div class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></div>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero" id="home">
    <div class="container">
      <h1 data-animate>Halo, <span><?= htmlspecialchars($_SESSION['user']['nama']) ?></span></h1>
      <p data-animate>Selamat datang di Halifa Tuner – Kalkulator mesin pintar untuk kebutuhan racing & tuning Anda.</p>
      <button class="btn-primary" data-animate id="openFiturModal">Mulai Sekarang</button>
    </div>
  </section>

  <!-- Modal Pilihan Fitur -->
  <div class="modal" id="fiturModal">
    <div class="modal-content">
      <span class="close-modal" id="closeFiturModal">&times;</span>
      <h3>Pilih Fitur:</h3>
      <a href="kmesin4.php" class="btn-primary">Kalkulator 4-Tak</a>
      <a href="kmesin2.php" class="btn-primary">Kalkulator 2-Tak</a>
      <a href="datashet.php" class="btn-primary">Data Mesin Standar</a>
    </div>
  </div>

  <!-- Features -->
  <section class="features" id="features">
    <div class="container">
      <h2>Fitur Unggulan</h2>
      <div class="features-grid">
        <div class="feature-card">
          <i class="fas fa-gauge-high"></i>
          <h3>Kalkulasi Cepat</h3>
          <p>Hitung CC, kompresi, dan rasio dalam hitungan detik.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-cloud"></i>
          <h3>Simpan</h3>
          <p>Data disimpan aman dan dapat dicetak ke PDF.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-mobile-alt"></i>
          <h3>Desain Responsif</h3>
          <p>Tampilan optimal di HP, tablet, maupun desktop.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section class="about" id="about">
    <div class="container about-content">
      <div class="about-text">
        <h2>Tentang Kami</h2>
        <p>
         Halifa Tuner adalah platform digital yang dirancang untuk memudahkan proses perhitungan dan analisis mesin motor, baik 2-tak maupun 4-tak. Aplikasi ini ditujukan bagi tuner, mekanik, pelajar, hingga pecinta otomotif yang ingin melakukan setting mesin secara presisi dan ilmiah.
Halifa Tuner dikembangkan oleh Haidar, Alif, dan Farhan, tiga pemuda dengan latar belakang teknik dan minat tinggi terhadap dunia balap dan teknologi. Kami percaya bahwa perhitungan teknis tidak harus rumit, dan semua orang berhak mengakses alat bantu profesional dengan cara yang mudah, cepat, dan akurat.
        </p>
      </div>
      <img src="logoku.png" alt="Logo" style="max-width: 500px;" />
    </div>
  </section>

  <!-- Contact -->
  <section class="contact" id="contact">
    <div class="container">
      <h2>Hubungi Kami</h2>
      <form id="contactForm">
        <input type="text" placeholder="Nama" required />
        <input type="email" placeholder="Email" required />
        <textarea rows="5" placeholder="Pesan Anda..." required></textarea>
        <button type="submit" class="btn-primary">Kirim</button>
      </form>
      <p id="notif">✅ Pesan berhasil dikirim!</p>
    </div>
  </section>

  <!-- Scroll Button -->
  <div class="scroll-buttons">
    <a href="#home" class="scroll-up" id="scrollUp"><i class="fas fa-chevron-up"></i></a>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>&copy; 2025 Halifa Tuner. All rights reserved.</p>
      <div class="socials">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-github"></i></a>
      </div>
    </div>
  </footer>

  <!-- Fake notif script -->
  <script>
    document.getElementById("contactForm").addEventListener("submit", function(e) {
      e.preventDefault();
      const notif = document.getElementById("notif");
      notif.style.display = "block";
      this.reset();

      setTimeout(() => {
        notif.style.display = "none";
      }, 3000);
    });
  </script>
</body>
</html>
