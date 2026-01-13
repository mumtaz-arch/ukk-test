<?php
/**
 * ============================================
 * LOGOUT
 * ============================================
 * File ini untuk menghapus session dan logout user
 * 
 * ALUR LOGIKA:
 * 1. Mulai session
 * 2. Hapus semua data session
 * 3. Hancurkan session
 * 4. Redirect ke halaman login
 * 
 * KENAPA PERLU LOGOUT?
 * - Untuk keamanan, user harus bisa keluar dari sistem
 * - Session harus dihapus agar tidak bisa diakses lagi
 */

// Mulai session - WAJIB sebelum menghapus session
session_start();

// Hapus semua variabel session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header("Location: login.php");
exit;
?>
