<?php
include('config.php');

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
  echo "<script>alert('Email sudah terdaftar!');history.back();</script>";
} else {
  $conn->query("INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')");
  echo "<script>alert('Registrasi berhasil! Silakan login.');window.location='login.php';</script>";
}
?>