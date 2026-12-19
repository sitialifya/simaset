<?php
require_once 'koneksi.php';

$table = $_GET['table'] ?? '';
$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Whitelist tabel dan primary key untuk keamanan
$allowedTables = [
    'pengguna' => 'id_pengguna',
    'produk'   => 'id_produk'
];

if (!array_key_exists($table, $allowedTables) || !$id) {
    redirectWithAlert('dashboard', 'error', 'Parameter Tidak Valid', 'Akses penghapusan ditolak karena ID atau tabel tidak ditemukan.');
}

$pkColumn = $allowedTables[$table];
$stmt = $conn->prepare("DELETE FROM $table WHERE $pkColumn = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    redirectWithAlert($table, 'success', 'Terhapus!', 'Data berhasil dihapus dari database.');
} else {
    redirectWithAlert($table, 'error', 'Gagal!', 'Data tidak ditemukan atau gagal dihapus.');
}

$stmt->close();
$conn->close();
?>