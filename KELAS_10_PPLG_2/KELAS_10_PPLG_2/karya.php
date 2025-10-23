<?php
// tunjukkan error supaya debug lebih mudah sementara (hapus di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// pastikan path ke connect.php benar relatif terhadap file ini
$connect_path = __DIR__ . '/../connect.php'; // naik 1 folder lalu connect.php

if (!file_exists($connect_path)) {
    // tampilkan path yang dicari supaya mudah diperbaiki
    die("connect.php tidak ditemukan. Dicari di: $connect_path");
}

require_once $connect_path;

// sekarang koneksi siap dipakai, mis. $connect
$query = mysqli_query($connect, "SELECT * FROM karya ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Karya Kelas 10 PPLG 2</title>

  <!-- Font dan AOS -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Ikon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header>
    <h1>Karya Kelas</h1>
    <p>Karya dan Proyek Kelas 10 PPLG 2</p>
  </header>

  <!-- ===== NAVIGASI ===== -->
  <nav class="navbar">
    <a href="index.html">Beranda</a>
    <a href="daftar_siswa.html">Daftar Siswa</a>
    <a href="jadwal.html">Jadwal</a>
    <a href="galeri.php">Galeri</a>
    <a href="struktur.html">Struktur</a>
    <a href="karya.php" class="active">Karya</a>
  </nav>

  <!-- ===== KARYA SECTION ===== -->
  <section id="karya" class="active" data-aos="fade-up">
    <h2 data-aos="fade-up">Karya Kelas</h2>

    <div class="gallery-container">
      <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <div class="gallery-card" data-aos="zoom-in">
        <img src="../uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
          <p><?= htmlspecialchars($row['judul']); ?> - <?= htmlspecialchars($row['deskripsi']); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    &copy; 2025 Kelas 10 PPLG 2 | by: <strong>Two_XPPLG</strong>
    <div class="social-icons">
      <a href="https://www.instagram.com/two_xpplg" target="_blank" class="instagram">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="https://www.tiktok.com/@two_xpplg" target="_blank" class="tiktok">
        <i class="fab fa-tiktok"></i>
      </a>
    </div>
  </footer>

  <!-- ===== SCRIPT ===== -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>

</body>
</html>
