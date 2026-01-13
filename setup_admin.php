<?php
/**
 * SETUP ADMIN
 * Jalankan file ini SEKALI untuk membuat/update user admin
 * Akses: http://localhost/inventaris-ukk/setup_admin.php
 * HAPUS FILE INI SETELAH SELESAI!
 */

require_once 'koneksi.php';

$username = 'admin';
$password = 'admin123';

// Generate hash dengan password_hash()
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Setup Admin User</h2>";
echo "<p>Username: <strong>$username</strong></p>";
echo "<p>Password: <strong>$password</strong></p>";
echo "<p>Hash: <code>$hash</code></p>";
echo "<hr>";

// Cek apakah user sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

if (mysqli_num_rows($cek) > 0) {
    // Update password
    $query = "UPDATE users SET password = '$hash' WHERE username = '$username'";
    if (mysqli_query($koneksi, $query)) {
        echo "<p style='color: green;'>✅ Password admin berhasil di-update!</p>";
    } else {
        echo "<p style='color: red;'>❌ Gagal update: " . mysqli_error($koneksi) . "</p>";
    }
} else {
    // Insert user baru
    $query = "INSERT INTO users (username, password) VALUES ('$username', '$hash')";
    if (mysqli_query($koneksi, $query)) {
        echo "<p style='color: green;'>✅ User admin berhasil dibuat!</p>";
    } else {
        echo "<p style='color: red;'>❌ Gagal insert: " . mysqli_error($koneksi) . "</p>";
    }
}

echo "<hr>";
echo "<p><strong>Sekarang coba login dengan:</strong></p>";
echo "<ul>";
echo "<li>Username: admin</li>";
echo "<li>Password: admin123</li>";
echo "</ul>";
echo "<p><a href='login.php'>→ Ke Halaman Login</a></p>";
echo "<hr>";
echo "<p style='color: orange;'><strong>⚠️ PENTING: Hapus file setup_admin.php ini setelah berhasil login!</strong></p>";
?>
