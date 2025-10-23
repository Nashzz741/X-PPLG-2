<?php
require_once "../connect.php";

$username = 'admin1'; // ganti kalau mau cek user lain

$stmt = $connect->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

$hash = $res['password'] ?? '';

echo "<pre>";
echo "User: $username\n";
echo "Hash (raw):\n" . $hash . "\n\n";
echo "CHAR_LENGTH: " . mb_strlen($hash) . "\n";
echo "BYTE LENGTH (strlen): " . strlen($hash) . "\n";
echo "HEX (prefix 200 chars):\n" . substr(bin2hex($hash),0,200) . "\n\n";

// coba verifikasi langsung dengan password yang benar
$pw = '12345';
echo "password_verify('{$pw}', hash) => ";
var_export(password_verify($pw, $hash));
echo "\n";
echo "</pre>";
