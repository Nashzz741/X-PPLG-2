<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') { // cek role
    header('Location: ../admin/login.php');
    exit;
}
require_once '../connect.php';
include 'navbar.php';

$admins = mysqli_query($connect, "SELECT * FROM users WHERE role='admin'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin</title>
    <link rel="stylesheet" href="superadmin.css"> <!-- sambungkan ke superadmin CSS -->
</head>
<body>

<div class="container">
  <h2>Kelola Admin</h2>
  <table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
      <th>ID</th><th>Username</th><th>Password</th><th>Aksi</th>
    </tr>
    <?php while($a = mysqli_fetch_assoc($admins)) : ?>
    <tr>
      <td><?= $a['id']; ?></td>
      <td><?= htmlspecialchars($a['username']); ?></td>
      <td><?= htmlspecialchars($a['password']); ?></td>
      <td>
        <a href="hapus_admin.php?id=<?= $a['id']; ?>" onclick="return confirm('Yakin hapus admin ini?')">❌ Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
