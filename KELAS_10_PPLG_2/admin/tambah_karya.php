<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

require_once "../connect.php";

// Proses form tambah
if (isset($_POST['submit'])) {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];
  $gambar = $_FILES['gambar']['name'];
  $tmp_name = $_FILES['gambar']['tmp_name'];
  $target_dir = "../uploads/";
  $target_file = $target_dir . basename($gambar);

  if (move_uploaded_file($tmp_name, $target_file)) {
    $query = "INSERT INTO karya (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$gambar')";
    if (mysqli_query($connect, $query)) {
      echo "<script>alert('Karya berhasil ditambahkan!'); window.location='karya.php';</script>";
      exit;
    } else {
      echo "<script>alert('Gagal menyimpan ke database!');</script>";
    }
  } else {
    echo "<script>alert('Gagal mengupload gambar!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Karya</title>
  <link rel="stylesheet" href="admin.css">
  <style>
    /* ================================
       STYLE TAMBAH KARYA (HALAMAN FORM)
    ================================ */
    .tambah-karya {
      margin-left: 260px;
      padding: 40px;
      min-height: 100vh;
      background-color: #f9fafb;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    .tambah-karya .form-wrapper {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
    }

    .tambah-karya h1 {
      text-align: center;
      font-size: 26px;
      color: #1e3a8a;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .tambah-karya form label {
      display: block;
      font-weight: 600;
      color: #374151;
      margin-bottom: 6px;
    }

    .tambah-karya form input[type="text"],
    .tambah-karya form textarea,
    .tambah-karya form input[type="file"] {
      width: 100%;
      padding: 10px 14px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      margin-bottom: 16px;
      font-size: 15px;
    }

    .tambah-karya form textarea {
      resize: vertical;
      min-height: 100px;
    }

    .tambah-karya form input:focus,
    .tambah-karya form textarea:focus {
      border-color: #2563eb;
      outline: none;
    }

    .tambah-karya .btn-submit {
      background-color: #10b981;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      transition: 0.3s;
    }

    .tambah-karya .btn-submit:hover {
      background-color: #059669;
    }

    .tambah-karya .btn-back {
      display: block;
      margin-top: 20px;
      text-align: center;
      color: #2563eb;
      font-weight: 600;
      text-decoration: none;
    }

    .tambah-karya .btn-back:hover {
      color: #1d4ed8;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .tambah-karya {
        margin-left: 0;
        padding: 20px;
      }

      .tambah-karya .form-wrapper {
        padding: 25px;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar jika ada -->
<?php include "sidebar.php"; ?>

<!-- Konten utama -->
<div class="tambah-karya">
  <div class="form-wrapper">
    <h1>Tambah Karya Baru</h1>
    <form method="POST" enctype="multipart/form-data">
      <label>Judul:</label>
      <input type="text" name="judul" required>

      <label>Deskripsi:</label>
      <textarea name="deskripsi" required></textarea>

      <label>Gambar:</label>
      <input type="file" name="gambar" accept="image/*" required>

      <button type="submit" name="submit" class="btn-submit">Simpan</button>
      <a href="karya.php" class="btn-back"> Kembali</a>
    </form>
  </div>
</div>

</body>
</html>
