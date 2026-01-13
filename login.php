<?php
/**
 * ============================================
 * HALAMAN LOGIN
 * ============================================
 * Halaman ini untuk admin masuk ke sistem
 * 
 * ALUR LOGIKA:
 * 1. User mengisi form username & password
 * 2. Sistem cek apakah username ada di database
 * 3. Jika ada, cek password dengan password_verify()
 * 4. Jika cocok, buat session dan redirect ke index.php
 * 5. Jika tidak cocok, tampilkan pesan error
 */

// Mulai session - WAJIB di awal sebelum pakai $_SESSION
session_start();

// Include koneksi database
require_once 'koneksi.php';

// Variabel untuk menyimpan pesan error
$error = "";

// ============================================
// PROSES LOGIN (jika form disubmit)
// ============================================
// Cek apakah tombol login diklik (method POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form
    // htmlspecialchars() = untuk mencegah XSS (serangan script)
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password']; // Password tidak perlu htmlspecialchars karena akan di-verify
    
    // Validasi: cek apakah field kosong
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Query untuk mencari user berdasarkan username
        // Gunakan prepared statement untuk keamanan
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        // Cek apakah user ditemukan
        if (mysqli_num_rows($result) == 1) {
            // Ambil data user
            $user = mysqli_fetch_assoc($result);
            
            // Verifikasi password
            // password_verify() = fungsi PHP untuk mengecek password dengan hash bcrypt
            if (password_verify($password, $user['password'])) {
                // Password cocok! Buat session
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Redirect ke halaman utama
                header("Location: index.php");
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris</title>
    <!-- Tailwind CSS (lokal) -->
    <script src="assets/css/tailwind.min.css"></script>
    <!-- SweetAlert2 (lokal) -->
    <script src="assets/js/sweetalert2.all.min.js"></script>
    <style>
        /* Custom styles untuk halaman login */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    
    <!-- Card Login -->
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md mx-4">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Sistem Inventaris</h1>
            <p class="text-gray-500 mt-2">Silakan login untuk melanjutkan</p>
        </div>
        
        <!-- Form Login -->
        <form method="POST" action="">
            
            <!-- Username -->
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                    placeholder="Masukkan username"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                >
            </div>
            
            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                    placeholder="Masukkan password"
                >
            </div>
            
            <!-- Tombol Login -->
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition transform hover:scale-[1.02] active:scale-[0.98]"
            >
                Login
            </button>
        </form>
        
        <!-- Info Default Login -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <p class="text-xs text-gray-500 text-center">
                <strong>Default Login:</strong><br>
                Username: admin | Password: admin123
            </p>
        </div>
    </div>
    
    <!-- Script untuk menampilkan error dengan SweetAlert -->
    <?php if (!empty($error)): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '<?= $error ?>',
            confirmButtonColor: '#7c3aed'
        });
    </script>
    <?php endif; ?>
    
</body>
</html>
