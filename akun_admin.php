<?php
require_once('koneksi.php');

$username = 'admin';
$password = 'admin123';
$nama = 'Administrator';

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'sss', $username, $hash, $nama);

if (mysqli_execute($stmt)) {
    echo "User " . htmlspecialchars($username) . " berhasil ditambahkan.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}
?>