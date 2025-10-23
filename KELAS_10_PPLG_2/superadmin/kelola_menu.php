<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') {
    header('Location: ../admin/login.php');
    exit;
}

require_once '../connect.php';
include 'navbar.php';

$menus = mysqli_query($connect, "SELECT * FROM menu ORDER BY urutan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Menu</title>
  <link rel="stylesheet" href="superadmin.css">
  <style>
    .container { max-width: 800px; margin: 40px auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
  </style>
</head>
<body>

<div class="container">
  <h2>Kelola Menu Navigasi</h2>
  <table>
    <tr>
      <th>Nama Menu</th>
      <th>Link</th>
      <th>Urutan</th>
    </tr>
    <?php while($m = mysqli_fetch_assoc($menus)) : ?>
    <tr>
      <td><?= htmlspecialchars($m['nama_menu']); ?></td>
      <td><?= htmlspecialchars($m['link']); ?></td>
      <td><?= $m['urutan']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
