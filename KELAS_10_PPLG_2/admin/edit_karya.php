<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

require_once "../connect.php";

$id = $_GET['id'];
$result = mysqli_query($connect, "SELECT * FROM karya WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
  die("Karya tidak ditemukan!");
}

if (isset($_POST['submit'])) {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];
  $gambar_lama = $row['gambar'];

  // Jika user upload gambar baru
  if (!empty($_FILES['gambar']['name'])) {
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($gambar);

    if (move_uploaded_file($tmp_name, $target_file)) {
      unlink("../uploads/" . $gambar_lama); // hapus gambar lama
    }
  } else {
    $gambar = $gambar_lama;
  }

  $query = "UPDATE karya SET judul='$judul', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
  if (mysqli_query($connect, $query)) {
    echo "<script>alert('Karya berhasil diperbarui!'); window.location='karya.php';</script>";
    exit;
  } else {
    echo "<script>alert('Gagal memperbarui karya!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Karya</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<style>
  .content {
  max-width: 600px;
  margin: 40px auto;
  background: white;
  padding: 24px 30px;
  border-radius: 16px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.content h1 {
  text-align: center;
  margin-bottom: 20px;
  color: #1e293b;
}

form label {
  display: block;
  margin-top: 14px;
  font-weight: 600;
  color: #334155;
}

form input[type="text"],
form textarea,
form input[type="file"] {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #cbd5e1;
  margin-top: 6px;
  font-size: 15px;
}

form textarea {
  height: 120px;
  resize: none;
}

form button {
  background-color: #2563eb;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
}

form button:hover {
  background-color: #1d4ed8;
}

.img-preview {
  display: block;
  margin: 10px 0;
  border-radius: 8px;
  border: 2px solid #e5e7eb;
}

</style>
<div class="content">
  <h1>Edit Karya</h1>
  <form method="POST" enctype="multipart/form-data">
    <label>Judul:</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']); ?>" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
    <label>Gambar Sekarang:</label>
<img src="../uploads/<?= $row['gambar']; ?>" width="200" class="img-preview"><br>

<label>Ganti Gambar (Opsional):</label>
<input type="file" name="gambar" accept="image/*">

    <div class="btn-group">
      <button type="submit" name="submit">Simpan Perubahan</button>
      <a href="karya.php" class="btn-back">Kembali</a>
    </div>
  </form>
</div>

</body>
</html>
