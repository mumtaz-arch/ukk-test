<?php
/**
 * ============================================
 * EDIT BARANG
 * ============================================
 * Halaman untuk mengedit data barang yang sudah ada
 * 
 * ALUR LOGIKA:
 * 1. Ambil ID barang dari URL ($_GET['id'])
 * 2. Query data barang berdasarkan ID
 * 3. Tampilkan data di form
 * 4. User edit data dan submit
 * 5. Validasi dan update ke database
 */

// Cek login
require_once 'cek_login.php';
require_once 'koneksi.php';

$error = "";

// ============================================
// AMBIL DATA BARANG DARI DATABASE
// ============================================
// Cek apakah ada parameter id di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Jika tidak ada ID, redirect ke index
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id']; // Cast ke integer untuk keamanan

// Query untuk mengambil data barang
$query = "SELECT * FROM barang WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Cek apakah data ditemukan
if (mysqli_num_rows($result) == 0) {
    // Data tidak ditemukan, redirect ke index
    $_SESSION['pesan_sukses'] = "Data barang tidak ditemukan!";
    header("Location: index.php");
    exit;
}

// Ambil data barang
$barang = mysqli_fetch_assoc($result);

// ============================================
// PROSES UPDATE (jika form disubmit)
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form
    $nama_barang = htmlspecialchars(trim($_POST['nama_barang']));
    $stok = (int) $_POST['stok'];
    $harga = (float) $_POST['harga'];
    
    // ============================================
    // VALIDASI INPUT
    // ============================================
    if (empty($nama_barang)) {
        $error = "Nama barang tidak boleh kosong!";
    }
    elseif ($stok < 0) {
        $error = "Stok tidak boleh minus!";
    }
    elseif ($harga < 0) {
        $error = "Harga tidak boleh minus!";
    }
    else {
        // Query UPDATE untuk mengubah data di database
        $query = "UPDATE barang SET nama_barang = ?, stok = ?, harga = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sidi", $nama_barang, $stok, $harga, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_sukses'] = "Barang berhasil diupdate!";
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
        }
    }
    
    // Update variabel $barang dengan data baru dari form (untuk ditampilkan kembali)
    $barang['nama_barang'] = $nama_barang;
    $barang['stok'] = $stok;
    $barang['harga'] = $harga;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Sistem Inventaris</title>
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
            <div class="bg-gradient-to-r from-blue-500 to-cyan-500 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center space-x-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Edit Barang</span>
                </h2>
            </div>
            
            <!-- Form -->
            <form method="POST" action="" class="p-6 space-y-6">
                
                <!-- ID (readonly, untuk referensi) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ID Barang</label>
                    <input 
                        type="text" 
                        value="<?= $barang['id'] ?>"
                        class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg text-gray-500"
                        readonly
                    >
                </div>
                
                <!-- Nama Barang -->
                <div>
                    <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_barang" 
                        name="nama_barang" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        value="<?= htmlspecialchars($barang['nama_barang']) ?>"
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
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        value="<?= (int)$barang['stok'] ?>"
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
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        value="<?= (float)$barang['harga'] ?>"
                        required
                    >
                </div>
                
                <!-- Tombol Submit -->
                <div class="flex space-x-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-gradient-to-r from-blue-500 to-cyan-500 text-white py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-cyan-600 transition"
                    >
                        Update Barang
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
            confirmButtonColor: '#3b82f6'
        });
    </script>
    <?php endif; ?>
    
</body>
</html>
