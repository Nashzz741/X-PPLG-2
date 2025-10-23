<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

require_once "../connect.php";
$result = mysqli_query($connect, "SELECT * FROM karya ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Karya</title>
  <link rel="stylesheet" href="admin.css">
  <style>
    /* ==========================================================
       STYLE TAMBAHAN KHUSUS UNTUK HALAMAN KARYA ADMIN
    =========================================================== */

    .main-content {
      margin-left: 260px; /* biar tidak ketutup sidebar */
      padding: 30px;
      background-color: #f9fafb;
      min-height: 100vh;
    }

    .main-content h1 {
      color: #1e3a8a;
      font-size: 26px;
      margin-bottom: 25px;
      font-weight: 600;
      text-align: center;
    }

    .table-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    thead {
      background-color: #2563eb;
      color: white;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #e5e7eb;
      font-size: 15px;
    }

    td img {
      width: 100px;
      height: 70px;
      object-fit: cover;
      border-radius: 8px;
    }

    /* Tombol di dalam tabel */
    .btn {
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      color: white;
      transition: 0.3s;
      font-size: 14px;
    }

    .btn.edit {
      background-color: #3b82f6;
    }

    .btn.edit:hover {
      background-color: #2563eb;
    }

    .btn.delete {
      background-color: #ef4444;
    }

    .btn.delete:hover {
      background-color: #dc2626;
    }

    .btn.add {
      background-color: #10b981;
      display: inline-block;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      color: white;
      font-weight: 600;
    }

    .btn.add:hover {
      background-color: #059669;
    }

    .action-bar {
      text-align: center;
      margin-top: 15px;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      th, td {
        font-size: 13px;
        padding: 8px;
      }

      td img {
        width: 70px;
        height: 50px;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<?php include "sidebar.php"; ?>

<!-- Konten utama -->
<div class="main-content">
  <h1>Kelola Karya</h1>

  <div class="table-container">
    <table>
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
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['judul']); ?></td>
          <td><?= htmlspecialchars($row['deskripsi']); ?></td>
          <td><img src="../uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="karya"></td>
          <td>
            <a href="edit_karya.php?id=<?= $row['id']; ?>" class="btn edit">Edit</a>
            <a href="hapus_karya.php?id=<?= $row['id']; ?>" class="btn delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

    <div class="action-bar">
      <a href="tambah_karya.php" class="btn add">+ Tambah Karya</a>
    </div>
  </div>
</div>

</body>
</html>
