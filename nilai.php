<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aplikasi Nilai Mahasiswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>🎓 Aplikasi Nilai Mahasiswa</h2>

<form method="POST">
  <input type="text" name="nama" placeholder="Nama Mahasiswa" required><br><br>
  <input type="number" name="tugas" placeholder="Nilai Tugas" required><br><br>
  <input type="number" name="uts" placeholder="Nilai UTS" required><br><br>
  <input type="number" name="uas" placeholder="Nilai UAS" required><br><br>
  <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $tugas = $_POST['tugas'];
  $uts = $_POST['uts'];
  $uas = $_POST['uas'];

  $nilai_akhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

  if ($nilai_akhir >= 90) $predikat = "A";
  elseif ($nilai_akhir >= 80) $predikat = "B";
  elseif ($nilai_akhir >= 70) $predikat = "C";
  elseif ($nilai_akhir >= 60) $predikat = "D";
  else $predikat = "E";

  $q = "INSERT INTO nilai_mahasiswa (nama, tugas, uts, uas, nilai_akhir, predikat)
        VALUES ('$nama', '$tugas', '$uts', '$uas', '$nilai_akhir', '$predikat')";
  mysqli_query($koneksi, $q);

  echo "<p>✅ Data nilai tersimpan!</p>";
}
?>

<h3>Data Nilai Mahasiswa</h3>
<table border="1" cellpadding="8" align="center">
<tr>
  <th>Nama</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Predikat</th>
</tr>
<?php
$data = mysqli_query($koneksi, "SELECT * FROM nilai_mahasiswa");
while($d = mysqli_fetch_array($data)){
  echo "<tr>
    <td>{$d['nama']}</td>
    <td>{$d['tugas']}</td>
    <td>{$d['uts']}</td>
    <td>{$d['uas']}</td>
    <td>{$d['nilai_akhir']}</td>
    <td>{$d['predikat']}</td>
  </tr>";
}
?>
</table>
<a href="index.html"><button>Ke Menu Utama</button></a>
</body>
</html>
