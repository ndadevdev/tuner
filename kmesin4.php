<?php
session_start();
include 'config.php';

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
  <title>Kalkulator 4-Tak | Halifa Tuner</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="form-style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script defer src="script.js"></script>
  <style>
    :root {
      --primary: #00b894;
      --dark: #2d3436;
      --light: #fff;
      --gray: #f5f6fa;
    }

    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: var(--gray);
      color: #333;
      min-height: 0vh;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      width: 100%;
    }

    /* Navbar */
    .navbar {
      background: var(--dark);
      color: var(--light);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1100px;
      margin: auto;
      padding: 0 1rem;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--light);
    }

    .logo span {
      color: var(--primary);
    }

    .nav-links {
      display: flex;
      gap: 1.5rem;
      list-style: none;
    }

    .nav-links a {
      color: var(--light);
      text-decoration: none;
      transition: 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--primary);
      font-weight: bold;
    }

    .nav-links a.active::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 100%;
      height: 2px;
      background: var(--primary);
    }

    .menu-toggle {
      display: none;
    }

    /* Form Section */
    .form-section {
      display: flex;
      justify-content: center;
      padding: 10rem 1rem;
    }

    .form-wrapper {
      background: #fff;
      padding: 2rem;
      max-width: 720px;
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .section-title {
      margin-bottom: 1.2rem;
    }

    .feature-selector {
      margin-bottom: 1.5rem;
    }

    .select-wrapper {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-top: 0.5rem;
    }

    select {
      padding: 0.5rem 1rem;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .btn-pilih {
      background-color: #1e88e5;
      color: white;
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .btn-pilih:hover {
      background-color: #00a88c;
      transform: translateY(-2px);
    }

    /* Info Section */
    .after-table-info {
      max-width: 2000px;
      margin: 3rem auto;
      padding: 3rem;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      text-align: center;
    }

    .after-table-info h3 {
      font-size: 1.4rem;
      margin-bottom: 1rem;
    }

    .after-table-info p {
      color: #555;
      max-width: 700px;
      margin: 0 auto 2rem;
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }

    .info-card {
      background: #f5f6fa;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 1.5rem;
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      transition: 0.3s ease;
      text-align: left;
    }

    .info-card i {
      font-size: 1.8rem;
      color: #00b894;
      min-width: 30px;
      margin-top: 0.2rem;
    }

    .info-card h4 {
      margin: 0;
      font-size: 1rem;
    }

    .info-card p {
      margin-top: 0.3rem;
      font-size: 0.92rem;
      color: #555;
    }

    /* Footer */
    .footer {
      background: #222;
      color: white;
      text-align: center;
      padding: 20px 0;
    }

    .footer .socials a {
      color: white;
      margin: 0 0.5rem;
      font-size: 1.2rem;
    }

    .footer .socials a:hover {
      color: #00cec9;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .nav-links {
        display: none;
        flex-direction: column;
        background: var(--dark);
        padding: 1rem;
        position: absolute;
        top: 70px;
        right: 1rem;
        border-radius: 8px;
      }

      .nav-links.show {
        display: flex;
      }

      .menu-toggle {
        display: block;
        font-size: 1.5rem;
        color: var(--light);
        cursor: pointer;
      }
    }

/* Animasi masuk */
main {
  animation: fadeIn 0.8s ease-in-out both;
}

@keyframes fadeIn {
  0% { opacity: 0; transform: translateY(10px); }
  100% { opacity: 1; transform: translateY(0); }
}


  </style>

  <script defer>
    document.addEventListener("DOMContentLoaded", () => {
      const fiturSelect = document.getElementById("fitur");
      const formArea = document.querySelector(".form-wrapper");
      fiturSelect?.addEventListener("change", () => {
        formArea.classList.add("fade-out");
        setTimeout(() => formArea.classList.remove("fade-out"), 200);
      });

      // Toggle nav on mobile
      const toggle = document.getElementById("menuToggle");
      const navLinks = document.querySelector(".nav-links");
      toggle?.addEventListener("click", () => {
        navLinks.classList.toggle("show");
      });
    });
  </script>
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="nav-container">
      <div class="logo">Halifa<span>Tuner</span></div>
      <nav>
        <ul class="nav-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="kmesin4.php" class="active">4-Tak</a></li>
          <li><a href="kmesin2.php">2-Tak</a></li>
          <li><a href="datashet.php">Datashet</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></div>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main>

    <section class="form-section">
      <div class="form-wrapper">
        <h2 class="section-title">Kalkulator Mesin 4-Tak</h2>
        <?php $fitur = $_GET['fitur'] ?? ''; ?>
        <form method="GET" class="feature-selector">
          <label for="fitur">Pilih Fitur Kalkulasi:</label>
          <div class="select-wrapper">
            <select name="fitur" id="fitur">
              <option value="" <?= $fitur == '' ? 'selected' : '' ?>>-- Pilih --</option>
              <option value="cc" <?= $fitur == 'cc' ? 'selected' : '' ?>>Hitung CC</option>
              <option value="kompresi_statis" <?= $fitur == 'kompresi_statis' ? 'selected' : '' ?>>Kompresi Statis</option>
              <option value="kompresi_dinamis" <?= $fitur == 'kompresi_dinamis' ? 'selected' : '' ?>>Kompresi Dinamis</option>
              <option value="piston_speed" <?= $fitur == 'piston_speed' ? 'selected' : '' ?>>Piston Speed</option>
              <option value="rpm_limit" <?= $fitur == 'rpm_limit' ? 'selected' : '' ?>>Batas RPM Aman</option>
              <option value="gear_ratio" <?= $fitur == 'gear_ratio' ? 'selected' : '' ?>>Rasio Gear</option>
              <option value="topspeed" <?= $fitur == 'topspeed' ? 'selected' : '' ?>>Potensi Top Speed</option>
              <option value="nokenas" <?= $fitur == 'nokenas' ? 'selected' : '' ?>>Noken As</option>
              <option value="porting" <?= $fitur == 'porting' ? 'selected' : '' ?>>Porting</option>
              <option value="klep" <?= $fitur == 'klep' ? 'selected' : '' ?>>Klep</option>
              <option value="perklep" <?= $fitur == 'perklep' ? 'selected' : '' ?>>Per Klep</option>
              <option value="krukas" <?= $fitur == 'krukas' ? 'selected' : '' ?>>balancer/magnet</option>
              <option value="gapring" <?= $fitur == 'gapring' ? 'selected' : '' ?>>Gap Ring Piston</option>
              <option value="pickup" <?= $fitur == 'pickup' ? 'selected' : '' ?>>Pickup Rotor</option>
              <option value="injektor" <?= $fitur == 'injektor' ? 'selected' : '' ?>>Injektor BBM</option>
              <option value="karbu" <?= $fitur == 'karbu' ? 'selected' : '' ?>>Karbu/Throttle Body</option>
              <option value="torsi" <?= $fitur == 'torsi' ? 'selected' : '' ?>>Potensi Torsi</option>
            </select>
            <button type="submit" class="btn-pilih">Pilih</button>
          </div>
        </form>

        <hr>
        <?php include 'fitur-kalkulasi.php'; ?>
      </div>
    </section>

    <!-- Info Section -->
    <section class="after-table-info">
      <h3><i class="fas fa-lightbulb"></i> Tips Penggunaan</h3>
      <p>Gunakan hasil kalkulasi ini sebagai referensi dalam merancang dan menyetel mesin Anda. Setiap angka memiliki pengaruh besar terhadap performa akhir kendaraan.</p>
      <div class="info-grid">
        <div class="info-card">
          <i class="fas fa-gauge-high"></i>
          <div>
            <h4>Optimasi Performa</h4>
            <p>Data kalkulasi membantu memaksimalkan performa motor tanpa mengorbankan durabilitas.</p>
          </div>
        </div>
        <div class="info-card">
          <i class="fas fa-wrench"></i>
          <div>
            <h4>Guidance Setting</h4>
            <p>Parameter seperti rasio kompresi dan kecepatan piston membantu dalam tuning yang lebih presisi.</p>
          </div>
        </div>
        <div class="info-card">
          <i class="fas fa-database"></i>
          <div>
            <h4>Riwayat Tersimpan</h4>
            <p>Setiap kalkulasi tersimpan aman dan dapat diakses kembali di masa mendatang.</p>
          </div>
        </div>
      </div>
    </section>
    
  </main>
  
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
</body>
</html>
