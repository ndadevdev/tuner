<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <div class="auth-container">
    <h2>Daftar Akun</h2>
    <form class="auth-form" method="POST" action="proses_register.php">
      <input type="text" name="nama" placeholder="Nama Lengkap" required />
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <button class="btn-primary" type="submit">Daftar</button>
      <p class="switch-auth">Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
  </div>
</body>
</html>
?>