<?php
/**
 * ============================================
 * TAMBAH BARANG
 * ============================================
 * Halaman untuk menambah barang baru ke database
 * 
 * ALUR LOGIKA:
 * 1. Tampilkan form tambah barang
 * 2. User mengisi nama, stok, dan harga
 * 3. Validasi: tidak boleh kosong, stok tidak boleh minus
 * 4. Jika valid, simpan ke database
 * 5. Redirect ke index.php dengan pesan sukses
 */

// Cek login
require_once 'cek_login.php';
require_once 'koneksi.php';

// Variabel untuk menyimpan pesan error
$error = "";

// ============================================
// PROSES TAMBAH (jika form disubmit)
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form
    $nama_barang = htmlspecialchars(trim($_POST['nama_barang']));
    $stok = (int) $_POST['stok'];  // Cast ke integer untuk keamanan
    $harga = (float) $_POST['harga']; // Cast ke float
    
    // ============================================
    // VALIDASI INPUT
    // ============================================
    
    // Validasi 1: Nama barang tidak boleh kosong
    if (empty($nama_barang)) {
        $error = "Nama barang tidak boleh kosong!";
    }
    // Validasi 2: Stok tidak boleh minus
    elseif ($stok < 0) {
        $error = "Stok tidak boleh minus!";
    }
    // Validasi 3: Harga tidak boleh minus
    elseif ($harga < 0) {
        $error = "Harga tidak boleh minus!";
    }
    // Jika semua validasi lolos
    else {
        // Query INSERT untuk menyimpan data ke database
        // Gunakan prepared statement untuk keamanan
        $query = "INSERT INTO barang (nama_barang, stok, harga) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sid", $nama_barang, $stok, $harga);
        
        if (mysqli_stmt_execute($stmt)) {
            // Simpan pesan sukses ke session
            $_SESSION['pesan_sukses'] = "Barang berhasil ditambahkan!";
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Sistem Inventaris</title>
    <script src="assets/css/tailwind.min.css"></script>
    <script src="assets/js/sweetalert2.all.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h1 class="text-xl font-bold">Sistem Inventaris Barang</h1>
            </div>
            <a href="index.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </nav>
    
    <!-- Content -->
    <div class="max-w-2xl mx-auto px-4 py-8">
        
        <!-- Card Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center space-x-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Barang Baru</span>
                </h2>
            </div>
            
            <!-- Form -->
            <form method="POST" action="" class="p-6 space-y-6">
                
                <!-- Nama Barang -->
                <div>
                    <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_barang" 
                        name="nama_barang" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="Contoh: Keyboard Logitech K120"
                        value="<?= isset($_POST['nama_barang']) ? htmlspecialchars($_POST['nama_barang']) : '' ?>"
                        required
                    >
                </div>
                
                <!-- Stok -->
                <div>
                    <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">
                        Stok <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="stok" 
                        name="stok" 
                        min="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="Contoh: 25"
                        value="<?= isset($_POST['stok']) ? (int)$_POST['stok'] : '' ?>"
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">Stok tidak boleh bernilai minus</p>
                </div>
                
                <!-- Harga -->
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                        Harga (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="harga" 
                        name="harga" 
                        min="0"
                        step="100"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="Contoh: 150000"
                        value="<?= isset($_POST['harga']) ? (float)$_POST['harga'] : '' ?>"
                        required
                    >
                </div>
                
                <!-- Tombol Submit -->
                <div class="flex space-x-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-gradient-to-r from-green-500 to-emerald-500 text-white py-3 rounded-lg font-semibold hover:from-green-600 hover:to-emerald-600 transition"
                    >
                        Simpan Barang
                    </button>
                    <a 
                        href="index.php" 
                        class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition text-center"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
        
    </div>
    
    <!-- Script untuk menampilkan error -->
    <?php if (!empty($error)): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: '<?= $error ?>',
            confirmButtonColor: '#22c55e'
        });
    </script>
    <?php endif; ?>
    
</body>
</html>
