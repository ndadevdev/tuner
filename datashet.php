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
  <title>Datasheet Motor | Halifa Tuner</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    :root {
      --primary: rgba(0, 208, 125, 0.67);
      --dark: #2d3436;
      --light: #fff;
      --gray: #f5f6fa;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: var(--gray);
      margin: 0;
      padding: 0;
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
      position: relative;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--primary);
      font-weight: bold;
    }

    .menu-toggle {
      display: none;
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

    /* Konten Utama */
    .container {
      max-width: 1100px;
      margin: auto;
      padding: 2rem 1rem;
      animation: fadeIn 0.8s ease-in-out both;
    }

    h1 {
      text-align: center;
      margin-bottom: 1rem;
    }

    #searchInput {
      width: 97%;
      padding: 0.7rem;
      margin-bottom: 1rem;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #3b60d1;
      color: white;
    }

    tr:hover {
      background: #f0f0f0;
    }

    /* Footer */
    .footer {
      background: #2d3436;
      color: white;
      text-align: center;
      padding: 1rem;
      margin-top: 3rem;
    }

    /* Animasi */
    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(10px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* Responsif */
    @media (max-width: 768px) {
      h1 {
        font-size: 1.2rem;
      }

      #searchInput {
        font-size: 0.9rem;
        padding: 0.6rem;
      }

      table {
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      th, td {
        font-size: 0.9rem;
        white-space: nowrap;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="nav-container">
      <div class="logo">Halifa<span>Tuner</span></div>
      <nav>
        <ul class="nav-links" id="navLinks">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="kmesin4.php">4-Tak</a></li>
          <li><a href="kmesin2.php">2-Tak</a></li>
          <li><a href="datashet.php" class="active">Datasheet</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container">
    <h1>Datasheet Motor Populer (Bore x Stroke)</h1>
    <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari motor, merek, atau ukuran...">
    <table id="motorTable">
      <thead>
        <tr>
          <th>Merek</th>
          <th>Model</th>
          <th>Langkah & Bore</th>
        </tr>
      </thead>
      <tbody>
       <!-- Yamaha -->
        <tr><td>Yamaha</td><td>Vixion</td><td>58 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>R15</td><td>58 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>Mio M3 125</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>Nmax</td><td>58 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>Lexi</td><td>52 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>Filano</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>Aerox</td><td>58 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>MT 15</td><td>58 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>Jupiter Z1</td><td>50 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>Vega Force</td><td>50 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>XSR 155</td><td>58 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>MT 25</td><td>60 mm x 44.1 mm</td></tr>
        <tr><td>Yamaha</td><td>Freego</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>MX King 150</td><td>57 mm x 58.7 mm</td></tr>
        <tr><td>Yamaha</td><td>Fino</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>GEAR 125</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>X Ride</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>Fazzio</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Yamaha</td><td>R25</td><td>60 mm x 44.1 mm</td></tr>

        <!-- Honda -->
        <tr><td>Honda</td><td>Supra X125 FI</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Honda</td><td>CT125</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Honda</td><td>PCX</td><td>60 mm x 55.5 mm</td></tr>
        <tr><td>Honda</td><td>Verza</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>Sonic</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>ST125</td><td>50 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>Genio</td><td>47 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>CRF250 Rally</td><td>76 mm x 55 mm</td></tr>
        <tr><td>Honda</td><td>ADV</td><td>60 mm x 55.5 mm</td></tr>
        <tr><td>Honda</td><td>Revo</td><td>50 mm x 55.6 mm</td></tr>
        <tr><td>Honda</td><td>CB150X</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>Supercub C125</td><td>50 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>CB150R</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>Monkey</td><td>50 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>CBR150R</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>Beat Street</td><td>47 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>CBR250R</td><td>62 mm x 41.4 mm</td></tr>
        <tr><td>Honda</td><td>Vario 125</td><td>52.4 mm x 57.9 mm</td></tr>
        <tr><td>Honda</td><td>CRF150L</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>Beat</td><td>47 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>Forza</td><td>67 mm x 70.7 mm</td></tr>
        <tr><td>Honda</td><td>Supra GTR</td><td>57.3 mm x 57.8 mm</td></tr>
        <tr><td>Honda</td><td>Vario 160</td><td>60 mm x 55.5 mm</td></tr>
        <tr><td>Honda</td><td>Scoopy</td><td>47 mm x 63.1 mm</td></tr>
        <tr><td>Honda</td><td>Tiger</td><td>63.5 mm x 62.2 mm</td></tr>

        <!-- Suzuki -->
        <tr><td>Suzuki</td><td>GSXR150</td><td>62 mm x 48.8 mm</td></tr>
        <tr><td>Suzuki</td><td>Nex II</td><td>51 mm x 55 mm</td></tr>
        <tr><td>Suzuki</td><td>Adress Playful</td><td>51 mm x 55.2 mm</td></tr>
        <tr><td>Suzuki</td><td>Satria F150</td><td>62 mm x 48.8 mm</td></tr>
        <tr><td>Suzuki</td><td>Avenis</td><td>52.5 mm x 57.4 mm</td></tr>
        <tr><td>Suzuki</td><td>GSX150S</td><td>62 mm x 48.8 mm</td></tr>
        <tr><td>Suzuki</td><td>Gixxer SF250</td><td>76 mm x 54.9 mm</td></tr>
      </tbody>
    </table>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy; 2025 Halifa Tuner. All rights reserved.</p>
  </footer>

  <script>
    function filterTable() {
      const input = document.getElementById("searchInput");
      const filter = input.value.toLowerCase();
      const table = document.getElementById("motorTable");
      const tr = table.getElementsByTagName("tr");

      for (let i = 1; i < tr.length; i++) {
        const td1 = tr[i].getElementsByTagName("td")[0];
        const td2 = tr[i].getElementsByTagName("td")[1];
        const td3 = tr[i].getElementsByTagName("td")[2];
        const txt = (td1?.textContent + td2?.textContent + td3?.textContent).toLowerCase();
        tr[i].style.display = txt.includes(filter) ? "" : "none";
      }
    }

    function toggleMenu() {
      const nav = document.getElementById("navLinks");
      nav.classList.toggle("show");
    }
  </script>

</body>
</html>
