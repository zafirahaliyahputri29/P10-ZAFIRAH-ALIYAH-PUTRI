<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Latihan PHP - Soal Pemrograman</title>
  <style>
    /* Hilangkan tombol panah pada input number */
    input::-webkit-inner-spin-button,
    input::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    input[type=number] {
      -moz-appearance: textfield;
    }
  </style>
</head>
<body>

  <!-- Soal 1 -->
  <h2>1. Cek Tahun Kabisat</h2>
  <form action="soal_proses.php" method="post">
    <input type="hidden" name="soal" value="1">
    Masukkan Tahun: <br>
    <input type="number" name="tahun" required><br><br>
    <input type="submit" value="Cek Tahun">
  </form>
  <hr>

  <!-- Soal 2 -->
  <h2>2. Hitung Upah Karyawan Honorer</h2>
  <form action="soal_proses.php" method="post">
    <input type="hidden" name="soal" value="2">
    Jumlah Jam Kerja per Minggu: <br>
    <input type="number" name="jam" required><br><br>
    <input type="submit" value="Hitung Upah">
  </form>
  <hr>

  <!-- Soal 3 -->
  <h2>3. Hitung Upah Berdasarkan Golongan</h2>
  <form action="soal_proses.php" method="post">
    <input type="hidden" name="soal" value="3">
    Jumlah Jam Kerja: <br>
    <input type="number" name="jam" required><br><br>
    Pilih Golongan: <br>
    <select name="golongan" required>
      <option value="">-- Pilih --</option>
      <option value="A">A (Rp 4.000)</option>
      <option value="B">B (Rp 5.000)</option>
      <option value="C">C (Rp 6.000)</option>
      <option value="D">D (Rp 7.500)</option>
    </select><br><br>
    <input type="submit" value="Hitung Upah">
  </form>
  <hr>

  <!-- Soal 4 -->
  <h2>4. Jumlah Hari dalam Bulan Sekarang</h2>
  <form action="soal_proses.php" method="post">
    <input type="hidden" name="soal" value="4">
    <input type="submit" value="Tampilkan Jumlah Hari">
  </form>
  <hr>
</body>
</html>
