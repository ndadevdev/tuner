<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <div class="auth-container">
    <h2>Login Halifa Tuner</h2>
    <form class="auth-form" method="POST" action="proses_login.php">
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <button class="btn-primary" type="submit">Login</button>
      <p class="switch-auth">Belum punya akun? <a href="register.php">Daftar</a></p>
    </form>
  </div>
</body>
</html>
