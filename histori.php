<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}

$user_id = $_SESSION['user']['id'];

// Proses Hapus (diletakkan di awal sebelum ada output)
if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
  $id_hapus = $_GET['hapus'];
  $query_hapus = "DELETE FROM hasil_kalkulasi WHERE id = '$id_hapus' AND user_id = '$user_id'";
  mysqli_query($conn, $query_hapus);
  header("Location: histori.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM hasil_kalkulasi WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Histori Kalkulasi - Halifa Tuner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css">
  <style>
    html,
    body {
      height: 100%;
      margin: 0;
    }

    body {
      display: flex;
      flex-direction: column;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f6fa;
    }

    .main-content {
      flex: 1;
      padding: 2rem 1rem;
    }

    h2 {
      margin-bottom: 1rem;
      color: #2d3436;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    table th,
    table td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    table th {
      background: #3b60d1;
      color: #fff;
    }

    pre {
      background: #f1f1f1;
      padding: 1rem;
      border-radius: 8px;
      white-space: pre-wrap;
      word-wrap: break-word;
      margin: 0;
    }

    .btn-print {
      background: #00b894;
      color: white;
      padding: 0.6rem 1rem;
      border: none;
      border-radius: 6px;
      font-size: 0.9rem;
      cursor: pointer;
      float: right;
    }

    .btn-hapus {
      background: #e74c3c;
      color: white;
      padding: 0.4rem 0.8rem;
      border-radius: 5px;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .btn-hapus:hover {
      background: #c0392b;
    }

    .navbar {
      background: #2d3436;
      padding: 1rem 0;
      color: white;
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
    }

    .logo span {
      color: #00b894;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
    }

    .nav-links a:hover {
      color: #00cec9;
    }

    .footer {
      background: #2d3436;
      color: white;
      text-align: center;
      padding: 1rem;
    }

    .footer .socials a {
      color: white;
      margin: 0 0.5rem;
      font-size: 1.2rem;
      text-decoration: none;
    }

    .footer .socials a:hover {
      color: #00cec9;
    }

    @media print {

      .navbar,
      .footer,
      .btn-print,
      .btn-hapus {
        display: none !important;
      }

      main {
        animation: fadeIn 0.8s ease-in-out both;
      }

      @keyframes fadeIn {
        0% {
          opacity: 0;
          transform: translateY(10px);
        }

        100% {
          opacity: 1;
          transform: translateY(0);
        }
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
        <ul class="nav-links">
          <li><a href="index.php">Beranda</a></li>

          <li><a href="histori.php" class="active">Histori</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <h2>Histori Kalkulasi Anda
        <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Cetak PDF</button>
      </h2>

      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Fitur</th>
            <th>Input</th>
            <th>Hasil</th>
            <th>Tanggal</th>
            <th class="no-print">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && mysqli_num_rows($result) > 0):
            $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['fitur']) ?></td>
                <td>
                  <pre><?= json_encode(json_decode($row['input_json']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?></pre>
                </td>
                <td><?= htmlspecialchars($row['hasil']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td class="no-print">
                  <a class="btn-hapus" href="?hapus=<?= $row['id'] ?>"
                    onclick="return confirm('Yakin ingin menghapus histori ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="text-align:center;">Belum ada histori</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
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