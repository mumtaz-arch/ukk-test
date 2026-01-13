<?php
/**
 * ============================================
 * KONEKSI DATABASE
 * ============================================
 * File ini berisi pengaturan koneksi ke database MySQL
 * 
 * FUNGSI:
 * - Menyimpan konfigurasi database (host, user, password, nama db)
 * - Membuat koneksi menggunakan mysqli
 * - Menampilkan error jika koneksi gagal
 * 
 * KENAPA DIPISAH?
 * - Agar tidak perlu menulis ulang kode koneksi di setiap file
 * - Jika ada perubahan database, cukup edit file ini saja
 */

// ============================================
// KONFIGURASI DATABASE
// ============================================
$host = "localhost";      // Server database (biasanya localhost)
$user = "root";           // Username database (default Laragon: root)
$pass = "";               // Password database (default Laragon: kosong)
$db   = "inventaris_ukk"; // Nama database yang akan digunakan

// ============================================
// BUAT KONEKSI
// ============================================
// mysqli_connect() = fungsi PHP untuk membuat koneksi ke MySQL
// Parameter: host, username, password, nama_database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// ============================================
// CEK KONEKSI
// ============================================
// Jika koneksi gagal, tampilkan pesan error dan hentikan program
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Jika sampai sini, berarti koneksi berhasil
// Variabel $koneksi bisa digunakan untuk query database
?>
