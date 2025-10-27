<?php
$host = "sql113.infinityfree.com";  // ubah sesuai host kamu
$user = "ifo_40268935";            // ubah sesuai username kamu
$pass = "giQYZxTjSkN";            // ubah sesuai password kamu
$db   = "ifo_40268935_aplikasi_diva"; // ubah sesuai nama database kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
