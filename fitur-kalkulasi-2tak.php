<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}

// Fungsi penyimpanan ke database
function simpan_ke_db($fitur, $input_data, $hasil) {
  global $conn;
  $user_id = $_SESSION['user']['id'];
  $input_json = json_encode($input_data);
  $hasil = mysqli_real_escape_string($conn, $hasil);
  $query = "INSERT INTO hasil_kalkulasi (user_id, fitur, input_json, hasil)
            VALUES ('$user_id', '$fitur', '$input_json', '$hasil')";
  mysqli_query($conn, $query);
}

// Fungsi form input
function input_form($fields, $submit_name) {
  echo '<form class="calc-form" method="POST"><div class="form-grid">';
  foreach ($fields as $label => $name) {
    $value = isset($_POST[$name]) ? htmlspecialchars($_POST[$name]) : '';
    echo "<div class='form-group'>
            <label>$label</label>
            <input type='number' step='any' name='$name' value='$value' required>
          </div>";
  }
  echo "</div><button class='btn-primary' name='$submit_name'>Hitung</button></form>";
}

// Tampilkan hasil
function tampilkan_hasil($judul, $hasil, $fitur) {
  echo "<div class='calc-result'><h4>$judul</h4><p><strong>$hasil</strong></p></div>";
  echo "<form method='POST'>
    <input type='hidden' name='fitur' value='$fitur'>
    <input type='hidden' name='hasil_kalkulasi' value='".htmlspecialchars($hasil, ENT_QUOTES)."'>
    <input type='hidden' name='input_data' value='".htmlspecialchars(json_encode($_POST), ENT_QUOTES)."'>
    <button class='btn-secondary' name='simpan'>Simpan Hasil</button>
  </form>";
}

// Simpan data
if (isset($_POST['simpan'])) {
  simpan_ke_db($_POST['fitur'], json_decode($_POST['input_data'], true), $_POST['hasil_kalkulasi']);
  echo "<p style='color:green;'>✔️ Hasil disimpan ke histori.</p>";
}

// Fitur pilihan
$fitur = $_POST['fitur'] ?? ($_GET['fitur'] ?? '');

switch ($fitur) {

  case 'cc':
    input_form(['Bore (mm)' => 'bore', 'Stroke (mm)' => 'stroke'], 'hitung_cc');
    if (isset($_POST['hitung_cc'])) {
      $cc = (pi() / 4) * pow($_POST['bore'], 2) * $_POST['stroke'] / 1000;
      tampilkan_hasil("Volume Silinder", number_format($cc, 2) . " cc", $fitur);
    }
    break;

  case 'kompresi':
    input_form(['Volume Silinder (cm³)' => 'vs', 'Volume Ruang Bakar (cm³)' => 'vrb'], 'hitung_kompresi');
    if (isset($_POST['hitung_kompresi'])) {
      $rc = ($_POST['vs'] + $_POST['vrb']) / $_POST['vrb'];
      tampilkan_hasil("Rasio Kompresi", number_format($rc, 2) . " : 1", $fitur);
    }
    break;

  case 'porting':
    input_form([
      'Bukaan Exhaust (°)' => 'buka_ex',
      'Bukaan Transfer (°)' => 'buka_trans',
      'Bukaan Inlet (°)' => 'buka_in'
    ], 'hitung_porting');
    if (isset($_POST['hitung_porting'])) {
      tampilkan_hasil("Durasi Porting", "
        ⛓️ Exhaust: {$_POST['buka_ex']}°<br>
        💨 Transfer: {$_POST['buka_trans']}°<br>
        ⛽ Inlet: {$_POST['buka_in']}°
      ", $fitur);
    }
    break;

  case 'kubah':
    input_form([
      'Diameter Kubah (mm)' => 'diameter',
      'Tinggi Kubah (mm)' => 'tinggi'
    ], 'hitung_kubah');
    if (isset($_POST['hitung_kubah'])) {
      $r = $_POST['diameter'] / 2;
      $h = $_POST['tinggi'];
      $volume = (pi() * $h / 6) * (3 * pow($r,2) + pow($h,2));
      tampilkan_hasil("Volume Kubah", number_format($volume, 2) . " mm³", $fitur);
    }
    break;

  case 'clearance':
    input_form([
      'Tinggi Dome (mm)' => 'dome',
      'Piston TDC - Dome (mm)' => 'clear'
    ], 'hitung_clearance');
    if (isset($_POST['hitung_clearance'])) {
      $hasil = $_POST['clear'] - $_POST['dome'];
      tampilkan_hasil("Clearance Head", number_format($hasil, 2) . " mm", $fitur);
    }
    break;

  case 'piston_speed':
    input_form(['Stroke (mm)' => 'stroke', 'RPM' => 'rpm'], 'hitung_piston_speed');
    if (isset($_POST['hitung_piston_speed'])) {
      $speed = 2 * ($_POST['stroke'] / 1000) * $_POST['rpm'] / 60;
      tampilkan_hasil("Piston Speed", number_format($speed, 2) . " m/s", $fitur);
    }
    break;

  case 'topspeed':
    input_form(['Keliling Ban (cm)' => 'keliling', 'RPM Mesin' => 'rpm', 'Rasio Final Gear' => 'rasio'], 'hitung_top');
    if (isset($_POST['hitung_top'])) {
      $topspeed = ($_POST['keliling'] / 100000) * ($_POST['rpm'] / $_POST['rasio']) * 60;
      tampilkan_hasil("Top Speed", number_format($topspeed, 2) . " km/jam", $fitur);
    }
    break;

  case 'gear_ratio':
    input_form(['Gear Depan' => 'front', 'Gear Belakang' => 'rear'], 'hitung_gear');
    if (isset($_POST['hitung_gear'])) {
      $rasio = $_POST['rear'] / $_POST['front'];
      tampilkan_hasil("Rasio Gear", number_format($rasio, 2), $fitur);
    }
    break;

  case 'estimasi_hp':
    input_form([
      'Volume Silinder (cc)' => 'cc',
      'RPM Puncak' => 'rpm',
      'VE (%)' => 've'
    ], 'hitung_hp');
    if (isset($_POST['hitung_hp'])) {
      $hp = ($_POST['cc'] * $_POST['rpm'] * ($_POST['ve'] / 100)) / 21500;
      tampilkan_hasil("Estimasi Tenaga Mesin", number_format($hp, 2) . " HP", $fitur);
    }
    break;
}
?>
