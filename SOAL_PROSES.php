<?php
$soal = $_POST['soal'] ?? null;
$hasil = "";
$judul = "";

switch ($soal) {

  // Soal 1: Tahun kabisat
  case '1':
    $tahun = $_POST['tahun'];
    $judul = "Hasil Cek Tahun Kabisat";
    if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
      $hasil = "$tahun adalah <b>tahun kabisat</b>.";
    } else {
      $hasil = "$tahun <b>bukan tahun kabisat</b>.";
    }
    break;

  // Soal 2: Upah honorer
  case '2':
    $jam = $_POST['jam'];
    $upah_per_jam = 2000;
    $upah_lembur = 3000;
    $judul = "Hasil Perhitungan Upah Karyawan Honorer";

    if ($jam <= 48) {
      $total = $jam * $upah_per_jam;
    } else {
      $lembur = $jam - 48;
      $total = (48 * $upah_per_jam) + ($lembur * $upah_lembur);
    }

    $hasil = "Total upah untuk $jam jam kerja adalah Rp " . number_format($total, 0, ',', '.') . ".";
    break;

  // Soal 3: Upah berdasarkan golongan
  case '3':
    $jam = $_POST['jam'];
    $gol = $_POST['golongan'];
    $judul = "Hasil Upah Berdasarkan Golongan";
    $upah_lembur = 3000;

    switch ($gol) {
      case 'A': $upah_per_jam = 4000; break;
      case 'B': $upah_per_jam = 5000; break;
      case 'C': $upah_per_jam = 6000; break;
      case 'D': $upah_per_jam = 7500; break;
      default: $upah_per_jam = 0; break;
    }

    if ($jam <= 48) {
      $total = $jam * $upah_per_jam;
    } else {
      $lembur = $jam - 48;
      $total = (48 * $upah_per_jam) + ($lembur * $upah_lembur);
    }

    $hasil = "Golongan: $gol<br>Jam kerja: $jam jam<br>Total upah: Rp " . number_format($total, 0, ',', '.') . ".";
    break;

  // Soal 4: Jumlah hari dalam bulan ini
  case '4':
    $bulan = date('n');
    $tahun = date('Y');
    $judul = "Jumlah Hari dalam Bulan Ini";

    switch ($bulan) {
      case 1: case 3: case 5: case 7: case 8: case 10: case 12:
        $hari = 31; break;
      case 4: case 6: case 9: case 11:
        $hari = 30; break;
      case 2:
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0))
          $hari = 29;
        else
          $hari = 28;
        break;
      default:
        $hari = 0;
    }

    $nama_bulan = date('F');
    $hasil = "Bulan <b>$nama_bulan $tahun</b> memiliki <b>$hari hari</b>.";
    break;

  default:
    $judul = "Kesalahan";
    $hasil = "Soal tidak ditemukan.";
    break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $judul ?></title>
</head>
<body>
  <h2><?= $judul ?></h2>
  <p><?= $hasil ?></p>
  <a href="soal.php">← Kembali ke Halaman Utama</a>
  <hr>
</body>
</html>