<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

require_once "../connect.php";

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $result = mysqli_query($connect, "SELECT * FROM karya WHERE id=$id");
  $row = mysqli_fetch_assoc($result);

  if ($row) {
    $gambar_path = "../uploads/" . $row['gambar'];
    if (file_exists($gambar_path)) {
      unlink($gambar_path);
    }

    mysqli_query($connect, "DELETE FROM karya WHERE id=$id");
    echo "<script>alert('Karya berhasil dihapus!'); window.location='karya.php';</script>";
  } else {
    echo "<script>alert('Karya tidak ditemukan!'); window.location='karya.php';</script>";
  }
} else {
  header("Location: karya.php");
  exit;
}
?>
