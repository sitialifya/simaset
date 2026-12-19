<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithAlert('produk', 'error', 'Akses Ditolak', 'Metode pengiriman data tidak valid.');
}

$id          = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
$nama_produk = cleanInput($_POST['nama_produk'] ?? '');
$harga       = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
$stok        = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);

if (!$id || empty($nama_produk) || $harga === false || $harga < 0 || $stok === false || $stok < 0) {
    redirectWithAlert('produk', 'error', 'Validasi Gagal', 'Pastikan semua kolom terisi dengan angka valid (>= 0).');
}

$stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
$stmt->bind_param("siii", $nama_produk, $harga, $stok, $id);

if ($stmt->execute()) {
    redirectWithAlert('produk', 'success', 'Berhasil!', 'Data produk berhasil diperbarui.');
} else {
    redirectWithAlert('produk', 'error', 'Gagal!', 'Terjadi kesalahan saat memperbarui produk.');
}

$stmt->close();
$conn->close();
?>