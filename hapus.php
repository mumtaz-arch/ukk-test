<?php
/**
 * ============================================
 * HAPUS BARANG
 * ============================================
 * File ini untuk menghapus data barang dari database
 * 
 * ALUR LOGIKA:
 * 1. Ambil ID dari URL ($_GET['id'])
 * 2. Validasi ID
 * 3. Hapus data dari database
 * 4. Redirect ke index.php dengan pesan sukses
 * 
 * CATATAN:
 * - Konfirmasi hapus dilakukan di JavaScript (SweetAlert)
 * - File ini hanya proses hapus, tidak ada tampilan
 */

// Cek login
require_once 'cek_login.php';
require_once 'koneksi.php';

// ============================================
// VALIDASI ID
// ============================================
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Jika tidak ada ID, redirect ke index
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id']; // Cast ke integer untuk keamanan

// ============================================
// PROSES HAPUS
// ============================================
// Query DELETE untuk menghapus data dari database
$query = "DELETE FROM barang WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    // Cek apakah ada baris yang terhapus
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['pesan_sukses'] = "Barang berhasil dihapus!";
    } else {
        $_SESSION['pesan_sukses'] = "Data barang tidak ditemukan!";
    }
} else {
    $_SESSION['pesan_sukses'] = "Gagal menghapus data!";
}

// Redirect ke index
header("Location: index.php");
exit;
?>
