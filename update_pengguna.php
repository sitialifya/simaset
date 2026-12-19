<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithAlert('pengguna', 'error', 'Akses Ditolak', 'Metode pengiriman data tidak valid.');
}

$id    = filter_input(INPUT_POST, 'id_pengguna', FILTER_VALIDATE_INT);
$nama  = cleanInput($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

if (!$id || empty($nama) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithAlert('pengguna', 'error', 'Validasi Gagal', 'Pastikan ID, Nama, dan Email valid.');
}

$stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
$stmt->bind_param("ssi", $nama, $email, $id);

if ($stmt->execute()) {
    redirectWithAlert('pengguna', 'success', 'Berhasil!', 'Data pengguna berhasil diperbarui.');
} else {
    $msg = ($conn->errno === 1062) ? 'Email sudah digunakan oleh pengguna lain.' : 'Gagal memperbarui data pengguna.';
    redirectWithAlert('pengguna', 'error', 'Gagal!', $msg);
}

$stmt->close();
$conn->close();
?>