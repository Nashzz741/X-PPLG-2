<?php
require_once '../connect.php';

// Ambil semua data galeri dari database
$query = mysqli_query($connect, "SELECT * FROM galeri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Galeri Kegiatan Kelas 10 PPLG 2</title>

  <!-- Font dan Ikon -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

  <!-- CSS Utama -->
  <link rel="stylesheet" href="style.css" />

  <!-- AOS Animasi -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
</head>

<body>
  <!-- ===== HEADER ===== -->
  <header>
    <h1>Galeri Kegiatan</h1>
    <p>Kelas 10 PPLG 2 - SMKN 1 Subang</p>
  </header>

  <!-- ===== NAVIGASI ===== -->
  <nav class="navbar">
    <a href="index.html">Beranda</a>
    <a href="daftar_siswa.html">Daftar Siswa</a>
    <a href="jadwal.html">Jadwal Pelajaran</a>
    <a href="galeri.php" class="active">Galeri</a>
    <a href="struktur.html">Struktur Kelas</a>
    <a href="karya.php">Karya</a>
  </nav>

  <!-- ===== GALERI DINAMIS ===== -->
  <main class="content" data-aos="fade-up">
    <section id="galeri" class="active">
      <h2>Galeri Kegiatan Kelas</h2>
      <div class="gallery">
        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
          <div class="gallery-item" data-aos="zoom-in">
            <img 
              src="../uploads/<?php echo htmlspecialchars($row['gambar']); ?>" 
              alt="<?php echo htmlspecialchars($row['judul']); ?>" />
            <p><?php echo htmlspecialchars($row['judul']); ?></p>
          </div>
        <?php endwhile; ?>
      </div>
    </section>
  </main>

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

  <!-- ===== SCRIPT AOS ===== -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
