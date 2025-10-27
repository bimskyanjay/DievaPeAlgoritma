<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aplikasi Kasir</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>🛒 Aplikasi Kasir</h2>

<form method="POST">
  <input type="text" name="nama_barang" placeholder="Nama Barang" required><br><br>
  <input type="number" name="jumlah" placeholder="Jumlah" required><br><br>
  <input type="number" name="harga" placeholder="Harga per unit" required><br><br>
  <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
  $nama = $_POST['nama_barang'];
  $jumlah = $_POST['jumlah'];
  $harga = $_POST['harga'];
  
  $subtotal = $jumlah * $harga;

  // Diskon otomatis
  if ($subtotal >= 500000) {
      $diskon = $subtotal * 0.1; // 10%
  } else {
      $diskon = 0;
  }

  $setelah_diskon = $subtotal - $diskon;
  $ppn = $setelah_diskon * 0.11;
  $total = $setelah_diskon + $ppn;

  $q = "INSERT INTO kasir (nama_barang, jumlah, harga, subtotal, diskon, ppn, total_bayar)
        VALUES ('$nama', '$jumlah', '$harga', '$subtotal', '$diskon', '$ppn', '$total')";
  mysqli_query($koneksi, $q);

  echo "<p>✅ Data tersimpan!</p>";
}
?>

<h3>Data Transaksi</h3>
<table border="1" cellpadding="8" align="center">
<tr>
  <th>Nama Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th><th>Diskon</th><th>PPN</th><th>Total Bayar</th>
</tr>
<?php
$data = mysqli_query($koneksi, "SELECT * FROM kasir");
while($d = mysqli_fetch_array($data)){
  echo "<tr>
    <td>{$d['nama_barang']}</td>
    <td>{$d['jumlah']}</td>
    <td>{$d['harga']}</td>
    <td>{$d['subtotal']}</td>
    <td>{$d['diskon']}</td>
    <td>{$d['ppn']}</td>
    <td>{$d['total_bayar']}</td>
  </tr>";
}
?>
</table>
<a href="index.html"><button>Ke Menu Utama</button></a>
</body>
</html>
