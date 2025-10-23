<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

require_once "../connect.php";

// Ambil semua data galeri dari database
$query = mysqli_query($connect, "SELECT * FROM galeri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Galeri</title>
  <link rel="stylesheet" href="admin.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="admin-container">
  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <h2>Kelas 10 PPLG 2</h2>
    <ul>
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="galeri.php" class="active">Kelola Galeri</a></li>
      <li><a href="karya.php">Karya</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </aside>

  <!-- ===== MAIN CONTENT ===== -->
  <main class="main-content">
    <div class="header-admin">
      <h1>Kelola Galeri</h1>
      <a href="tambah_galeri.php" class="btn-add">+ Tambah Foto Baru</a>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Deskripsi</th>
          <th>Gambar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) : 
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['judul']); ?></td>
          <td><?= htmlspecialchars($row['deskripsi']); ?></td>
          <td>
            <img src="../uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
          </td>
          <td>
            <a href="hapus_galeri.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus foto ini?')" class="btn-delete">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</div>

</body>
</html>
