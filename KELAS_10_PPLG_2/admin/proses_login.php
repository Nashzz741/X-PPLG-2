<?php
session_start();
require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username']);
$password = $_POST['password'];

// Ambil data user berdasarkan username
$stmt = $connect->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Cek password
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // Redirect sesuai role
    if ($user['role'] === 'admin') {
        header("Location: index.php"); // folder admin
    } elseif ($user['role'] === 'super_admin') {
        header("Location: ../superadmin/dashboard.php"); // folder superadmin
    } else {
        // jika role lain
        header("Location: login.php?error=" . urlencode("Role tidak dikenali!"));
    }
    exit;
} else {
    header("Location: login.php?error=" . urlencode("Username atau password salah!"));
    exit;
}
?>
