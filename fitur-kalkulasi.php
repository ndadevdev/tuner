<?php

include 'config.php'; // Koneksi database

// Fungsi menyimpan hasil ke database
function simpan_ke_db($fitur, $input_data, $hasil) {
  global $conn;
  $user_id = $_SESSION['user']['id'];
  $input_json = json_encode($input_data);
  $hasil = mysqli_real_escape_string($conn, $hasil);
  $query = "INSERT INTO hasil_kalkulasi (user_id, fitur, input_json, hasil)
            VALUES ('$user_id', '$fitur', '$input_json', '$hasil')";
  mysqli_query($conn, $query);
}

// Fungsi menampilkan form input
function input_form($fields, $submit_name) {
  echo '<form class="calc-form" method="POST"><div class="form-grid">';
  foreach ($fields as $label => $name) {
    if (is_array($name)) {
      $options = $name[1];
      $select_name = $name[0];
      echo "<div class='form-group'><label>$label</label><select name='$select_name' required>";
      foreach ($options as $option) {
        $selected = (isset($_POST[$select_name]) && $_POST[$select_name] == $option) ? 'selected' : '';
        echo "<option value='$option' $selected>$option</option>";
      }
      echo "</select></div>";
    } else {
      $value = isset($_POST[$name]) ? htmlspecialchars($_POST[$name]) : '';
      echo "<div class='form-group'>
              <label for='$name'>$label</label>
              <input type='number' step='any' name='$name' id='$name' value='$value' required>
            </div>";
    }
  }
  echo '</div><button class="btn-primary" type="submit" name="'.$submit_name.'">Hitung</button></form>';
}

// Fungsi menampilkan hasil kalkulasi
function tampilkan_hasil($judul, $hasil, $fitur) {
  echo "<div class='calc-result'><h4>$judul</h4><p><strong>$hasil</strong></p></div>";
  echo "<form method='POST'>
          <input type='hidden' name='fitur' value='$fitur'>
          <input type='hidden' name='hasil_kalkulasi' value='".htmlspecialchars($hasil, ENT_QUOTES)."'>
          <input type='hidden' name='input_data' value='".htmlspecialchars(json_encode($_POST), ENT_QUOTES)."'>
          <button class='btn-secondary' type='submit' name='simpan'>Simpan Hasil</button>
        </form>";

}


// Menyimpan jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
  simpan_ke_db($_POST['fitur'], json_decode($_POST['input_data'], true), $_POST['hasil_kalkulasi']);
  echo "<p style='color:green;'>✔️ Hasil disimpan ke histori.</p>";
}

// Identifikasi fitur kalkulasi
$fitur = $_POST['fitur'] ?? ($_GET['fitur'] ?? '');


$fitur = $_POST['fitur'] ?? ($_GET['fitur'] ?? '');

switch ($fitur) {
  case 'cc':
// GAMBAR hanya 1x di sini
  input_form([
    'Bore (mm)' => 'bore',
    'Stroke (mm)' => 'stroke',
    'Jumlah Silinder' => 'silinder'
  ], 'hitung_cc');

  if (isset($_POST['hitung_cc'])) {
    $cc = (pi() / 4) * pow($_POST['bore'], 2) * $_POST['stroke'] * $_POST['silinder'] / 1000;
    tampilkan_hasil("Volume Mesin:", number_format($cc, 2) . " cc", $fitur);
  }
  break;


case 'kompresi_dinamis':
  input_form([
    'Bore (mm)' => 'bore',
    'Stroke (mm)' => 'stroke',
    'Volume Ruang Bakar (cm³)' => 'vrb',
    'Sudut Tutup Klep IN (°)' => 'in_close'
  ], 'hitung_kompresi_dinamis');

  
  if (isset($_POST['hitung_kompresi_dinamis'])) {
    $bore = floatval($_POST['bore']);
    $stroke = floatval($_POST['stroke']);
    $vrb = floatval($_POST['vrb']);
    $in_close = floatval($_POST['in_close']);
    
    $eff_stroke = $stroke * (1 - ($in_close / 180));
    $vs_dinamis = (pi() / 4) * pow($bore, 2) * $eff_stroke / 1000;
    $rc_dinamis = ($vs_dinamis + $vrb) / $vrb;
    
    $hasil = "
      🔧 <strong>Rasio Kompresi Dinamis:</strong> " . number_format($rc_dinamis, 2) . " : 1<br>
      <small>Effektif Stroke: " . number_format($eff_stroke, 2) . " mm<br>Volume Dinamis: " . number_format($vs_dinamis, 2) . " cm³</small>
    ";
    
    tampilkan_hasil("Hasil Kompresi Dinamis", $hasil, $fitur);
  }
  break;


  case 'karbu':
    input_form([
      'Jenis Sistem' => ['jenis', ['Karburator', 'Throttle Body']],
      'Jenis Mesin' => ['mesin', ['Harian', 'Drag', 'Racing']],
      'Kapasitas Mesin (cc)' => 'cc',
      'RPM Puncak Tenaga' => 'rpm'
    ], 'hitung_karbu');

    if (isset($_POST['hitung_karbu'])) {
      $jenis = $_POST['jenis'];
      $mesin = $_POST['mesin'];
      $cc = floatval($_POST['cc']);
      $rpm = floatval($_POST['rpm']);
      $C = $cc / 1000;
      $K = ($jenis === 'Karburator')
        ? match($mesin) {
            'Harian' => 0.65, 'Drag' => 0.75, 'Racing' => 0.85, default => 0.65
          }
        : match($mesin) {
            'Harian' => 0.70, 'Drag' => 0.80, 'Racing' => 0.90, default => 0.70
          };
      $D = $K * sqrt($C * $rpm);
      $D_genap = round($D);
      $label = "Ukuran Ideal $jenis";
      $hasil = number_format($D, 2) . " mm (dibulatkan: $D_genap mm)";
      $spek = "<br><small>📊 Spek Mesin: {$cc} cc, RPM Puncak: {$rpm}, K = {$K}</small>";
      tampilkan_hasil($label, $hasil . $spek, $fitur);
    }
    break;

  case 'gear_ratio':
    input_form(['Gigi Depan' => 'front', 'Gigi Belakang' => 'rear'], 'hitung_gear');
  
    if (isset($_POST['hitung_gear'])) {
      $rasio = $_POST['rear'] / $_POST['front'];
      tampilkan_hasil("Rasio Gear:", number_format($rasio, 2), $fitur);
    }
    break;

  case 'topspeed':
    input_form(['Keliling Ban (cm)' => 'keliling', 'RPM Mesin' => 'rpm', 'Rasio Final Gear' => 'rasio'], 'hitung_top');
  
    if (isset($_POST['hitung_top'])) {
      $topspeed = ($_POST['keliling'] / 100000) * ($_POST['rpm'] / $_POST['rasio']) * 60;
      tampilkan_hasil("Potensi Top Speed:", number_format($topspeed, 2) . " km/jam", $fitur);
    }
    break;

  case 'rpm_limit':
    input_form(['Stroke (mm)' => 'stroke', 'Max Piston Speed (m/s)' => 'max_speed'], 'hitung_rpm_limit');
  
    if (isset($_POST['hitung_rpm_limit'])) {
      $rpm_limit = ($_POST['max_speed'] * 60) / (2 * ($_POST['stroke'] / 1000));
      tampilkan_hasil("RPM Limit:", number_format($rpm_limit, 0) . " RPM", $fitur);
    }
    break;



    
  case 'piston_speed':
    input_form(['Stroke (mm)' => 'stroke', 'RPM' => 'rpm'], 'hitung_piston_speed');
  
    if (isset($_POST['hitung_piston_speed'])) {
      $speed = 2 * ($_POST['stroke'] / 1000) * $_POST['rpm'] / 60;
      tampilkan_hasil("Piston Speed:", number_format($speed, 2) . " m/s", $fitur);
    }
    break;




  case 'klep':
    input_form(['Diameter Klep IN (mm)' => 'klep_in', 'Diameter Klep EX (mm)' => 'klep_ex'], 'hitung_klep');
 
    if (isset($_POST['hitung_klep'])) {
      $area_in = pi() * pow($_POST['klep_in'] / 2, 2);
      $area_ex = pi() * pow($_POST['klep_ex'] / 2, 2);
      $hasil = "IN: " . number_format($area_in, 2) . " mm² | EX: " . number_format($area_ex, 2) . " mm²";
      tampilkan_hasil("Luas Klep:", $hasil, $fitur);
    }
    break;

  case 'porting':
  input_form([
    'Diameter Klep IN (mm)' => 'klep_in',
    'Diameter Klep EX (mm)' => 'klep_ex',
    'Tipe Mesin' => ['tipe', ['Harian', 'Semi-Racing', 'Balap']],
    'Stroke (mm)' => 'stroke',
    'RPM Puncak' => 'rpm'
  ], 'hitung_porting');


  if (isset($_POST['hitung_porting'])) {
    $klep_in = floatval($_POST['klep_in']);
    $klep_ex = floatval($_POST['klep_ex']);
    $tipe    = $_POST['tipe'];
    $stroke  = floatval($_POST['stroke']) / 1000; // Konversi mm ke meter
    $rpm     = intval($_POST['rpm']);

    // Toleransi berdasarkan tipe mesin
    switch ($tipe) {
      case 'Harian':
        $in_range = [0.80, 0.85];
        $ex_range = [0.90, 0.95];
        break;
      case 'Semi-Racing':
        $in_range = [0.85, 0.90];
        $ex_range = [0.95, 1.00];
        break;
      case 'Balap':
        $in_range = [0.90, 0.95];
        $ex_range = [1.00, 1.10];
        break;
    }

    // Hitung diameter port berdasarkan % klep
    $port_in_min = $klep_in * $in_range[0];
    $port_in_max = $klep_in * $in_range[1];
    $port_ex_min = $klep_ex * $ex_range[0];
    $port_ex_max = $klep_ex * $ex_range[1];

    // Hitung piston speed
    $piston_speed = 2 * $stroke * $rpm / 60;
    $piston_status = ($piston_speed <= 21)
      ? "✅ Aman untuk harian"
      : "⚠️ Melebihi batas aman piston speed (>$21 m/s)!";

    $hasil = "🔧 Port IN: " . number_format($port_in_min, 2) . " – " . number_format($port_in_max, 2) . " mm<br>" .
             "🔧 Port OUT: " . number_format($port_ex_min, 2) . " – " . number_format($port_ex_max, 2) . " mm<br><br>" .
             "💨 Piston Speed: " . number_format($piston_speed, 2) . " m/s<br>" .
             "<strong>$piston_status</strong>";

    tampilkan_hasil("Rekomendasi Porting ($tipe)", $hasil, $fitur);
  }
  break;


  case 'torsi':
    input_form(['Daya (HP)' => 'hp', 'RPM' => 'rpm'], 'hitung_torsi');

    if (isset($_POST['hitung_torsi'])) {
      $torsi = ($_POST['hp'] * 7121) / $_POST['rpm'];
      tampilkan_hasil("Potensi Torsi:", number_format($torsi, 2) . " Nm", $fitur);
    }
    break;




    case 'nokenas':
  input_form([
    'Bukaan Intake (° BTDC)' => 'bukaan_in',
    'Tutup Intake (° ABDC)' => 'tutup_in',
    'Bukaan Exhaust (° BBDC)' => 'bukaan_ex',
    'Tutup Exhaust (° ATDC)' => 'tutup_ex'
  ], 'hitung_nokenas');


  if (isset($_POST['hitung_nokenas'])) {
    $bukaan_in = floatval($_POST['bukaan_in']);
    $tutup_in = floatval($_POST['tutup_in']);
    $bukaan_ex = floatval($_POST['bukaan_ex']);
    $tutup_ex = floatval(value: $_POST['tutup_ex']);

    $durasi_in = $bukaan_in + 180 + $tutup_in;
    $durasi_ex = $bukaan_ex + 180 + $tutup_ex;

    $lc_in = ($durasi_in / 2) - $bukaan_in;
    $lc_ex = ($durasi_ex / 2) - $tutup_ex;

    $lsa = ($lc_in + $lc_ex) / 2;
    $overlap = $bukaan_in + $tutup_ex;

    $hasil = "
    <b>Durasi Intake:</b> $durasi_in°<br>
    <b>Durasi Exhaust:</b> $durasi_ex°<br>
    <b>LC Intake:</b> $lc_in°<br>
    <b>LC Exhaust:</b> $lc_ex°<br>
    <b>LSA (Lobe Separation Angle):</b> $lsa°<br>
    <b>Overlap:</b> $overlap°
    ";

    tampilkan_hasil("Analisis Noken As", $hasil, $fitur);
  }
  break;




  case 'perklep':
  input_form([
    'Panjang Pegas Bebas (L) mm' => 'L',
    'Panjang Pegas Tertekan (L2) mm' => 'L2',
    'Panjang A (Batang Klep terhadap Dasar)' => 'A',
    'Panjang B (Tinggi Batang Klep dari Retainer)' => 'B',
    'Tebal Retainer (C)' => 'C',
    'Tebal Ring Dudukan (D)' => 'D'
  ], 'hitung_perklep');
 

  if (isset($_POST['hitung_perklep'])) {
    $L  = floatval($_POST['L']);
    $L2 = floatval($_POST['L2']);
    $A  = floatval($_POST['A']);
    $B  = floatval($_POST['B']);
    $C  = floatval($_POST['C']);
    $D  = floatval($_POST['D']);

    // Perhitungan
    $lift_max = $L - $L2;
    $preload  = $L - ($A - $B - $C - $D);
    $lift_bersih = $lift_max - $preload;

    // Hasil ditampilkan
    $hasil = "
    <b>Lift Maksimum Pegas (L - L2):</b> " . number_format($lift_max, 2) . " mm<br>
    <b>Preload Pegas Klep (PL):</b> " . number_format($preload, 2) . " mm<br>
    <b>Lift Bersih yang Ditanggung:</b> " . number_format($lift_bersih, 2) . " mm<br>
    ";

    tampilkan_hasil("Analisis Pegas Klep", $hasil, $fitur);
  }
  break;


  case 'krukas':
  input_form([
    'Pilih Perhitungan' => ['mode', ['Hitung Berat Kanan (M2)', 'Hitung Berat Kiri (M1)']],
    'Berat Diketahui (gram)' => 'massa',
    'Panjang Poros Kiri (cm)' => 'l1',
    'Panjang Poros Kanan (cm)' => 'l2'
  ], 'hitung_krukas');


  if (isset($_POST['hitung_krukas'])) {
    $mode = $_POST['mode'];
    $massa = floatval($_POST['massa']);
    $l1 = floatval($_POST['l1']);
    $l2 = floatval($_POST['l2']);

    if ($mode == 'Hitung Berat Kanan (M2)') {
      if ($l2 == 0) {
        $hasil = "❌ Panjang poros kanan (L2) tidak boleh 0.";
      } else {
        $m2 = ($massa * $l1) / $l2;
        $hasil = "⚖️ <strong>Berat Bandul Kanan (M2): " . number_format($m2, 3) . " gram</strong><br>
                  <small>Dari rumus: M1 × L1 / L2 = {$massa} × {$l1} / {$l2}</small>";
      }
    } elseif ($mode == 'Hitung Berat Kiri (M1)') {
      if ($l1 == 0) {
        $hasil = "❌ Panjang poros kiri (L1) tidak boleh 0.";
      } else {
        $m1 = ($massa * $l2) / $l1;
        $hasil = "⚖️ <strong>Berat Bandul Kiri (M1): " . number_format($m1, 3) . " gram</strong><br>
                  <small>Dari rumus: M2 × L2 / L1 = {$massa} × {$l2} / {$l1}</small>";
      }
    } else {
      $hasil = "❌ Mode perhitungan tidak dikenali.";
    }

    tampilkan_hasil("Perhitungan Bandul Kruk As", $hasil, $fitur);
  }
  break;



  case 'injektor':
  input_form([
    'Tenaga Mesin (HP)' => 'hp',
    'Jumlah Injektor' => 'jumlah_injektor',
    'Jenis Mesin' => ['jenis_mesin', ['NA', 'Turbo']],
    'Jenis Bahan Bakar' => ['bahan_bakar', ['Bensin', 'Ethanol (E100)']],
    'Duty Cycle Maksimum (%)' => ['duty', ['80', '85', '90', '100']]
  ], 'hitung_injektor');


  if (isset($_POST['hitung_injektor'])) {
    $hp = floatval($_POST['hp']);
    $jumlah = intval($_POST['jumlah_injektor']);
    $jenis_mesin = $_POST['jenis_mesin'];
    $bahan_bakar = $_POST['bahan_bakar'];
    $duty = floatval($_POST['duty']) / 100;

    // Tentukan BSFC
    $bsfc = 0.50; // default bensin NA
    if ($bahan_bakar == 'Ethanol (E100)') {
      $bsfc = 0.75;
    } elseif ($jenis_mesin == 'Turbo') {
      $bsfc = ($bahan_bakar == 'Ethanol (E100)') ? 0.85 : 0.60;
    }

    // Total kebutuhan injektor
    $total_lb_hr = ($hp * $bsfc) / $duty;
    $per_injektor_lb_hr = $total_lb_hr / $jumlah;
    $per_injektor_cc_min = $per_injektor_lb_hr * 10.5;

    $hasil = "
      📌 <strong>Estimasi Ukuran Injektor:</strong><br>
      - Total Flow: <strong>" . number_format($total_lb_hr, 2) . " lb/hr</strong><br>
      - Per Injektor: <strong>" . number_format($per_injektor_lb_hr, 2) . " lb/hr</strong><br>
      - Setara: <strong>" . number_format($per_injektor_cc_min, 0) . " cc/min</strong><br>
      <small>BSFC: $bsfc, Duty Cycle: " . ($_POST['duty']) . "%</small>
    ";

    tampilkan_hasil("Ukuran Injektor yang Dibutuhkan", $hasil, $fitur);
  }
  break;

}
?>
