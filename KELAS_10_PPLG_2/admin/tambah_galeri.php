<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

require_once "../connect.php";

// Proses upload saat form disubmit
if (isset($_POST['submit'])) {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];
  $gambar = $_FILES['gambar']['name'];
  $tmp_name = $_FILES['gambar']['tmp_name'];

  // Folder tujuan (di luar folder admin)
  $target_dir = "../uploads/";
  $target_file = $target_dir . basename($gambar);

  // Pastikan folder uploads ada
  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
  }

  // Coba upload file
  if (move_uploaded_file($tmp_name, $target_file)) {
    // Simpan ke database
    $query = "INSERT INTO galeri (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$gambar')";
    if (mysqli_query($connect, $query)) {
      echo "<script>alert('Upload berhasil!'); window.location.href='galeri.php';</script>";
      exit;
    } else {
      echo "<script>alert('Gagal menyimpan ke database: " . mysqli_error($connect) . "');</script>";
    }
  } else {
    echo "<script>alert('Upload gagal! Periksa izin folder uploads.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Foto Galeri</title>
  <link rel="stylesheet" href="admin.css">
  <style>
    /* ======== AREA KONTEN ======== */
    .content {
      margin-left: 260px;
      padding: 50px;
      font-family: "Poppins", sans-serif;
      background-color: #f9fafb;
      min-height: 100vh;
    }

    h1 {
      font-size: 28px;
      color: #1e3a8a;
      margin-bottom: 25px;
    }

    form {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 600px;
    }

    label {
      font-weight: 600;
      color: #374151;
      display: block;
      margin-bottom: 6px;
    }

    input[type="text"],
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #d1d5db;
      font-size: 15px;
      margin-bottom: 20px;
      transition: 0.3s ease;
    }

    input:focus, textarea:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 2px rgba(37,99,235,0.2);
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    /* Tombol simpan dan kembali */
    .btn {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s ease;
    }

    .btn-submit {
      background-color: #2563eb;
      color: white;
      margin-right: 10px;
    }

    .btn-submit:hover {
      background-color: #1d4ed8;
    }

    .btn-back {
      background-color: #6b7280;
      color: white;
    }

    .btn-back:hover {
      background-color: #4b5563;
    }

  </style>
</head>
<body>

<div class="content">
  <h1>Tambah Foto Galeri</h1>

  <form method="POST" enctype="multipart/form-data">
    <label>Judul:</label>
    <input type="text" name="judul" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" required></textarea>

    <label>Gambar:</label>
    <input type="file" name="gambar" accept="image/*" required>

    <button type="submit" name="submit" class="btn btn-submit">Simpan</button>
    <a href="galeri.php" class="btn btn-back">Kembali</a>
  </form>
</div>

</body>
</html>
