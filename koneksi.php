<?php
session_start();

// Pengaturan Database (Ubah port ke 3306 jika pakai MySQL bawaan Laragon, atau 3307 jika pakai Docker)
$host = "db";
$port = "3306";
$user = "root";
$pass = "root";
$db   = "db_simaset";

$conn = new mysqli($host, $user, $pass, $db, (int)$port);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

/**
 * Helper untuk menyimpan pesan SweetAlert ke session dan redirect ke tab aktif
 */
function redirectWithAlert(string $tab, string $icon, string $title, string $text): void {
    $_SESSION['alert'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text
    ];
    header("Location: index.php?tab=" . urlencode($tab));
    exit;
}

/**
 * Helper sanitasi input teks untuk mencegah XSS
 */
function cleanInput(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>