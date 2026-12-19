<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithAlert('produk', 'error', 'Akses Ditolak', 'Metode pengiriman data tidak valid.');
}

$nama_produk = cleanInput($_POST['nama_produk'] ?? '');
$harga       = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
$stok        = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);

if (empty($nama_produk) || $harga === false || $harga < 0 || $stok === false || $stok < 0) {
    redirectWithAlert('produk', 'error', 'Validasi Gagal', 'Nama produk wajib diisi, Harga dan Stok harus berupa angka positif!');
}

$stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
$stmt->bind_param("sii", $nama_produk, $harga, $stok);

if ($stmt->execute()) {
    redirectWithAlert('produk', 'success', 'Berhasil!', 'Data produk berhasil ditambahkan.');
} else {
    redirectWithAlert('produk', 'error', 'Gagal!', 'Terjadi kesalahan saat menyimpan produk.');
}

$stmt->close();
$conn->close();
?>