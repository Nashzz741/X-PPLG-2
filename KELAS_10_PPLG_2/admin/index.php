<?php
session_start();
require_once "../connect.php";

// Cegah akses tanpa login
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$role = $_SESSION['role']; // role: admin / superadmin
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>

  <!-- Font dan Icon -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <!-- CSS Admin -->
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header class="admin-header">
    <h1>Dashboard <?= ucfirst($role) ?></h1>
    <div class="user-info">
      <span>👤 <?= htmlspecialchars($username) ?></span>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <!-- ===== SIDEBAR ===== -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">🏠 Dashboard</a>
    <a href="galeri.php" class="<?= basename($_SERVER['PHP_SELF']) == 'galeri.php' ? 'active' : '' ?>">📷 Galeri</a>
    <a href="karya.php" class="<?= basename($_SERVER['PHP_SELF']) == 'karya.php' ? 'active' : '' ?>">🎨 Karya</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- ===== KONTEN UTAMA ===== -->
  <main class="main-content">
    <div class="card">
      <h2>Selamat Datang, <?= htmlspecialchars($username) ?>!</h2>
      <p>Anda login sebagai <strong><?= ucfirst($role) ?></strong>.</p>
      <div class="menu-buttons">
        <a href="galeri.php" class="btn">Kelola Galeri</a>
        <a href="karya.php" class="btn">Kelola Karya</a>
      </div>
    </div>
  </main>

</body>
</html>
