<?php
require_once 'includes/functions.php';
require_login(); 
global $pdo;

$user_id = get_current_user_id();
$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$current_user_data = $stmt->fetch();

if (!$current_user_data) {
    header('Location: actions/auth.php?action=logout');
    exit();
}

include 'includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 fade-in">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-primary mb-2">Pengaturan Akun</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-xl shadow-2xl p-6 h-full">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-2">Edit Data Pribadi</h2>
            
            <form action="actions/auth.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="update_profile">
                <input type="hidden" name="id" value="<?= $user_id ?>">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($current_user_data['name']) ?>" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($current_user_data['email']) ?>" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Mengubah email akan memerlukan login ulang.</p>
                </div>
                
                <h3 class="font-medium text-gray-800 pt-4 border-t mt-4">Ubah Password (Opsional)</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin diubah" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-transparent">
                </div>

                <button type="submit" class="w-full primary-bg text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-2xl p-6 h-full border-t-4 border-red-500">
            <h2 class="text-xl font-semibold text-red-600 mb-4 border-b pb-2">Zona Berbahaya</h2>
            <p class="text-sm text-gray-700 mb-6">
                Menghapus akun Anda akan menghapus **SEMUA** data yang terkait (Tugas, Buku, Log Bacaan). Tindakan ini tidak dapat dibatalkan.
            </p>

            <button onclick="showDeleteConfirmModal()" class="w-full bg-red-500 text-white py-3 px-4 rounded-lg font-medium hover:bg-red-600 transition-colors shadow-lg">
                Hapus Akun Saya
            </button>
        </div>
    </div>
</div>

<div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
        <h3 class="text-xl font-bold text-red-600 mb-4">Konfirmasi Penghapusan</h3>
        <p class="text-gray-700 mb-6">Anda yakin ingin menghapus akun? Semua data akan hilang!</p>
        
        <form action="actions/auth.php" method="POST">
            <input type="hidden" name="action" value="delete_account">
            <input type="hidden" name="id" value="<?= $user_id ?>">
            
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('deleteConfirmModal').style.display='none';" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-red-500 text-white py-3 rounded-lg font-medium hover:bg-red-600 transition-colors">
                    Ya, Hapus Permanen
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showDeleteConfirmModal() {
        document.getElementById('deleteConfirmModal').style.display = 'flex';
    }
</script>

<?php include 'includes/footer.php'; ?>