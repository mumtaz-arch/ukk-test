<?php
/**
 * ============================================
 * HALAMAN UTAMA (DASHBOARD)
 * ============================================
 * Menampilkan daftar barang dalam bentuk tabel
 * 
 * FITUR:
 * - Menampilkan semua data barang dari database
 * - Tombol tambah barang baru
 * - Tombol edit dan hapus di setiap baris
 * - Konfirmasi hapus dengan SweetAlert
 */

// Include cek login - jika belum login akan redirect ke login.php
require_once 'cek_login.php';

// Include koneksi database
require_once 'koneksi.php';

// Query untuk mengambil semua data barang
$query = "SELECT * FROM barang ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

// Cek apakah ada pesan sukses dari session
$pesan_sukses = "";
if (isset($_SESSION['pesan_sukses'])) {
    $pesan_sukses = $_SESSION['pesan_sukses'];
    unset($_SESSION['pesan_sukses']); // Hapus setelah ditampilkan
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Inventaris</title>
    <script src="assets/css/tailwind.min.css"></script>
    <script defer src="assets/js/alpine.min.js"></script>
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
            <div class="flex items-center space-x-4">
                <span class="text-purple-100">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="logout.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition">
                    Logout
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Barang</h2>
                <p class="text-gray-500">Kelola data barang di gudang</p>
            </div>
            <a href="tambah.php" class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-3 rounded-lg font-semibold hover:from-green-600 hover:to-emerald-600 transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Barang</span>
            </a>
        </div>
        
        <!-- Tabel Barang -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-600"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-800"><?= htmlspecialchars($row['nama_barang']) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($row['stok'] <= 5): ?>
                                    <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-sm font-medium"><?= $row['stok'] ?></span>
                                <?php elseif ($row['stok'] <= 15): ?>
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm font-medium"><?= $row['stok'] ?></span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm font-medium"><?= $row['stok'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-gray-600">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center space-x-2">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm transition flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </a>
                                    <button onclick="konfirmasiHapus(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm transition flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if (mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                Belum ada data barang. <a href="tambah.php" class="text-purple-600 hover:underline">Tambah sekarang</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
    
    <!-- Script -->
    <script>
        // ============================================
        // FUNGSI KONFIRMASI HAPUS
        // ============================================
        // Fungsi ini dipanggil saat tombol hapus diklik
        // Menampilkan dialog konfirmasi menggunakan SweetAlert
        // Jika user klik "Hapus", akan redirect ke hapus.php
        function konfirmasiHapus(id, nama) {
            Swal.fire({
                title: 'Hapus Barang?',
                text: 'Apakah Anda yakin ingin menghapus "' + nama + '"?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect ke halaman hapus dengan parameter id
                    window.location.href = 'hapus.php?id=' + id;
                }
            });
        }
        
        // Tampilkan pesan sukses jika ada
        <?php if (!empty($pesan_sukses)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $pesan_sukses ?>',
            confirmButtonColor: '#7c3aed'
        });
        <?php endif; ?>
    </script>
    
</body>
</html>
