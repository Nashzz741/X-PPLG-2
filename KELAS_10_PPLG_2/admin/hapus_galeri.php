<?php
session_start();
require_once "../connect.php";

if (!isset($_GET['id'])) {
  die("ID tidak ditemukan!");
}

$id = intval($_GET['id']); // pastikan integer

// Ambil data gambar dari database
$result = mysqli_query($connect, "SELECT gambar FROM galeri WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
  die("Data tidak ditemukan!");
}

// Path file di folder uploads
$file_path = "../uploads/" . $data['gambar'];

// Hapus data dari database
$delete_query = mysqli_query($connect, "DELETE FROM galeri WHERE id = $id");

if ($delete_query) {
  // Jika file ada, hapus dari folder
  if (file_exists($file_path)) {
    unlink($file_path);
  }

  echo "<script>alert('Foto berhasil dihapus!'); window.location.href='galeri.php';</script>";
} else {
  echo "<script>alert('Gagal menghapus data!'); window.location.href='galeri.php';</script>";
}
?>
