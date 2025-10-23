<?php
session_start();
if ($_SESSION['role'] !== 'super_admin') { // pastikan sesuai role di DB
  header('Location: ../admin/login.php');
  exit;
}
require_once '../connect.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Superadmin</title>
  <link rel="stylesheet" href="superadmin.css"> <!-- path relatif ke file CSS -->
</head>
<body>

<div class="container">
  <h1>Dashboard Superadmin</h1>
  <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']); ?> 👋</p>

  <h3>📊 Statistik Singkat</h3>
  <?php
  $galeri = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM galeri"));
  $karya = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM karya"));
  $admin = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM users WHERE role='admin'"));
  ?>
  <ul>
    <li>Total Admin: <?= $admin; ?></li>
    <li>Total Galeri: <?= $galeri; ?></li>
    <li>Total Karya: <?= $karya; ?></li>
  </ul>
</div>

</body>
</html>
