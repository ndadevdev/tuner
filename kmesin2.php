<?php
error_reporting(E_ALL & ~E_NOTICE);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
  <title>Kalkulator 2-Tak | Halifa Tuner</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="form-style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script defer src="script.js"></script>
  <style>
    :root {
      --primary:rgba(0, 208, 125, 0.67);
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


    .form-section {
      display: flex;
      justify-content: center;
      padding: 6rem 1rem;
    }

    .form-wrapper {
      background: white;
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
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .btn-pilih:hover {
      background-color:rgb(0, 229, 210);
      transform: translateY(-2px);
    }

    .after-table-info {
      max-width: 1200px;
      margin: 3rem auto;
      padding: 3rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      text-align: center;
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
      padding: 1.5rem;
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .info-card i {
      font-size: 1.8rem;
      color: var(--primary);
      margin-top: 0.2rem;
    }

    footer.footer {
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
      color: var(--primary);
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        background: var(--dark);
        right: 1rem;
        top: 70px;
        border-radius: 8px;
        padding: 1rem;
      }

      .nav-links.show {
        display: flex;
      }

      .menu-toggle {
        display: block;
        font-size: 1.5rem;
        color: white;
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
          <li><a href="kmesin4.php">4-Tak</a></li>
          <li><a href="kmesin2.php" class="active">2-Tak</a></li>
           <li><a href="datashet.php">Datashet</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></div>
      </nav>
    </div>
  </header>

  <!-- Main -->
  <main>
    <section class="form-section">
      <div class="form-wrapper">
        <h2 class="section-title">Kalkulator Mesin 2-Tak</h2>
        <?php $fitur = $_GET['fitur'] ?? ''; ?>
        <form method="GET" class="feature-selector">
          <label for="fitur">Pilih Fitur Kalkulasi:</label>
          <div class="select-wrapper">
            <select name="fitur" id="fitur">
              <option value="" <?= $fitur == '' ? 'selected' : '' ?>>-- Pilih --</option>
              <option value="cc" <?= $fitur == 'cc' ? 'selected' : '' ?>>Hitung CC</option>
              <option value="kompresi" <?= $fitur == 'kompresi' ? 'selected' : '' ?>>Kompresi</option>
              <option value="porting" <?= $fitur == 'porting' ? 'selected' : '' ?>>Porting Duration</option>
              <option value="kubah" <?= $fitur == 'kubah' ? 'selected' : '' ?>>Volume Kubah</option>
              <option value="clearance" <?= $fitur == 'clearance' ? 'selected' : '' ?>>Clearance Head</option>
              <option value="gear_ratio" <?= $fitur == 'gear_ratio' ? 'selected' : '' ?>>Rasio Gear</option>
              <option value="topspeed" <?= $fitur == 'topspeed' ? 'selected' : '' ?>>Top Speed</option>
              <option value="piston_speed" <?= $fitur == 'piston_speed' ? 'selected' : '' ?>>Piston Speed</option>
              <option value="estimasi_hp" <?= $fitur == 'estimasi_hp' ? 'selected' : '' ?>>Estimasi HP</option>
            </select>
            <button type="submit" class="btn-pilih">Pilih</button>
          </div>
        </form>
        <hr>
        <?php include 'fitur-kalkulasi-2tak.php'; ?>
      </div>
    </section>

    <!-- Info -->
    <section class="after-table-info">
      <h3><i class="fas fa-info-circle"></i> Tips Khusus Mesin 2-Tak</h3>
      <p>Gunakan data kalkulasi ini sebagai acuan dalam menyetel porting, reed valve, dan efisiensi volumetrik.</p>
      <div class="info-grid">
        <div class="info-card">
          <i class="fas fa-rocket"></i>
          <div>
            <h4>Powerband Maksimal</h4>
            <p>Porting dan durasi knalpot sangat menentukan lebar powerband mesin 2-tak Anda.</p>
          </div>
        </div>
        <div class="info-card">
          <i class="fas fa-tools"></i>
          <div>
            <h4>Performa Harian</h4>
            <p>Sesuaikan kecepatan piston dan cc untuk aplikasi harian agar tetap awet.</p>
          </div>
        </div>
        <div class="info-card">
          <i class="fas fa-cogs"></i>
          <div>
            <h4>Eksperimen Rasional</h4>
            <p>Hitung sebelum eksperimen, bukan sebaliknya. Data = hasil maksimal.</p>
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
