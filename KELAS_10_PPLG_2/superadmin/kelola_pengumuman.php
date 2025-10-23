<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') {
    header('Location: ../admin/login.php');
    exit;
}

require_once '../connect.php';
include 'navbar.php';

$pengumuman = mysqli_query($connect, "SELECT * FROM pengumuman ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Pengumuman</title>
  <link rel="stylesheet" href="superadmin.css">
  <style>
    .container { max-width: 800px; margin: 40px auto; }
    form input, form textarea {
      width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc;
    }
    form button {
      padding: 10px 20px; border-radius: 6px; border: none; background-color: #007bff; color: #fff; cursor: pointer;
    }
    form button:hover { background-color: #0056b3; }
    ul { margin-top: 20px; }
    li { margin-bottom: 10px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Kelola Pengumuman</h2>

  <form action="tambah_pengumuman.php" method="POST">
    <input type="text" name="judul" placeholder="Judul Pengumuman" required>
    <textarea name="isi" placeholder="Isi pengumuman" rows="4" required></textarea>
    <button type="submit">Tambah Pengumuman</button>
  </form>

  <h3>Daftar Pengumuman</h3>
  <ul>
    <?php while($p = mysqli_fetch_assoc($pengumuman)) : ?>
      <li>
        <strong><?= htmlspecialchars($p['judul']); ?></strong> — <?= htmlspecialchars($p['tanggal']); ?>
      </li>
    <?php endwhile; ?>
  </ul>
</div>

</body>
</html>
