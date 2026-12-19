<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithAlert('pengguna', 'error', 'Akses Ditolak', 'Metode pengiriman data tidak valid.');
}

$nama  = cleanInput($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

if (empty($nama) || empty($email)) {
    redirectWithAlert('pengguna', 'warning', 'Validasi Gagal', 'Nama dan Email wajib diisi!');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithAlert('pengguna', 'error', 'Format Salah', 'Format email tidak valid!');
}

$stmt = $conn->prepare("INSERT INTO pengguna (nama, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nama, $email);

if ($stmt->execute()) {
    redirectWithAlert('pengguna', 'success', 'Berhasil!', 'Data pengguna berhasil ditambahkan.');
} else {
    $msg = ($conn->errno === 1062) ? 'Email sudah terdaftar, gunakan email lain.' : 'Gagal menyimpan data pengguna.';
    redirectWithAlert('pengguna', 'error', 'Gagal!', $msg);
}

$stmt->close();
$conn->close();
?>