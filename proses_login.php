<?php
session_start();
include('config.php');

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();
  if (password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user;
    header("Location: index.php");
  } else {
    echo "<script>alert('Password salah!');history.back();</script>";
  }
} else {
  echo "<script>alert('Akun tidak ditemukan!');history.back();</script>";
}
?>