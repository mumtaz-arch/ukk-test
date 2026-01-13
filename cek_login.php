<?php
/**
 * ============================================
 * CEK LOGIN (Session Guard)
 * ============================================
 * File ini digunakan untuk mengecek apakah user sudah login atau belum
 * 
 * FUNGSI:
 * - Memulai session
 * - Mengecek apakah session 'login' sudah ada
 * - Jika belum login, redirect ke halaman login
 * 
 * CARA PAKAI:
 * - Include file ini di halaman yang butuh proteksi login
 * - Contoh: include 'cek_login.php'; di awal file index.php
 * 
 * KENAPA PAKAI SESSION?
 * - Session menyimpan data user di server
 * - Data session tidak bisa diubah oleh user
 * - Aman untuk menjaga status login
 */

// ============================================
// MULAI SESSION
// ============================================
// session_start() HARUS dipanggil sebelum menggunakan $_SESSION
// Fungsinya: mengaktifkan fitur session di PHP
session_start();

// ============================================
// CEK STATUS LOGIN
// ============================================
// Jika session 'login' belum ada atau kosong, berarti user belum login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Redirect ke halaman login
    header("Location: login.php");
    exit; // Penting! Hentikan eksekusi script setelah redirect
}

// Jika sampai sini, berarti user sudah login
// Script akan melanjutkan ke halaman yang di-proteksi
?>
