<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aplikasi Parkir</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>🚗 Aplikasi Parkir Sederhana</h2>

<form method="POST">
  <input type="text" name="plat_nomor" placeholder="Plat Nomor" required><br><br>
  <input type="time" name="jam_masuk" required><br><br>
  <input type="time" name="jam_keluar" required><br><br>
  <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
  $plat = $_POST['plat_nomor'];
  $masuk = $_POST['jam_masuk'];
  $keluar = $_POST['jam_keluar'];

  $durasi = (strtotime($keluar) - strtotime($masuk)) / 3600;
  $durasi = ceil($durasi);

  if ($durasi <= 0) {
    echo "<p>⚠️ Jam keluar harus lebih besar dari jam masuk!</p>";
  } else {
    $tarif_pertama = 5000;
    $tarif_selanjutnya = 3000;
    if ($durasi > 1) {
      $total = $tarif_pertama + (($durasi - 1) * $tarif_selanjutnya);
      $rincian = "Rp5000 + Rp3000 x " . ($durasi - 1);
    } else {
      $total = $tarif_pertama;
      $rincian = "Rp5000 (1 jam pertama)";
    }

    $q = "INSERT INTO parkir (plat_nomor, jam_masuk, jam_keluar, durasi, rincian_biaya, total_bayar)
          VALUES ('$plat', '$masuk', '$keluar', '$durasi', '$rincian', '$total')";
    mysqli_query($koneksi, $q);
    echo "<p>✅ Data parkir tersimpan!</p>";
  }
}
?>

<h3>Data Parkir</h3>
<table border="1" cellpadding="8" align="center">
<tr>
  <th>Plat Nomor</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Durasi (Jam)</th><th>Rincian Biaya</th><th>Total Bayar</th>
</tr>
<?php
$data = mysqli_query($koneksi, "SELECT * FROM parkir");
while($d = mysqli_fetch_array($data)){
  echo "<tr>
    <td>{$d['plat_nomor']}</td>
    <td>{$d['jam_masuk']}</td>
    <td>{$d['jam_keluar']}</td>
    <td>{$d['durasi']}</td>
    <td>{$d['rincian_biaya']}</td>
    <td>{$d['total_bayar']}</td>
  </tr>";
}
?>
</table>
<a href="index.html"><button>Ke Menu Utama</button></a>
</body>
</html>
