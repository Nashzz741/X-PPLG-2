<?php
$connect = mysqli_connect("localhost", "root", "", "kelas_10_pplg2");

if (!$connect) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
