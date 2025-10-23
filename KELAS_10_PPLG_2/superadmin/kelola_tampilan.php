<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') { // pastikan role sesuai DB
    header('Location: ../admin/login.php');
    exit;
}

require_once '../connect.php';
include 'navbar.php';

$result = mysqli_query($connect, "SELECT * FROM settingss");
if (!$result) {
    die("Query gagal: " . mysqli_error($connect));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tampilan</title>
    <link rel="stylesheet" href="superadmin.css"> <!-- CSS superadmin -->
    <style>
        /* Styling tambahan khusus halaman tampilan */
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background-color: #007bff;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Kelola Tampilan</h2>
    <form action="update_tampilan.php" method="POST">
        <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <label>Nama Aplikasi</label>
            <input type="text" name="nama_aplikasi" value="<?= htmlspecialchars($row['nama_aplikasi']); ?>">

            <label>Warna Primary</label>
            <input type="text" name="warna_primary" value="<?= htmlspecialchars($row['warna_primary']); ?>">

            <label>Logo</label>
            <input type="text" name="logo" value="<?= htmlspecialchars($row['logo']); ?>">
        <?php endwhile; ?>
        <button type="submit">💾 Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
