<?php
require_once 'functions.php';


if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$form_to_show = $_GET['form'] ?? 'login'; 
$prefill_email = $_GET['email'] ?? ''; 

include 'includes/header.php';
?>

<div id="loginPage" class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 secondary-bg">
    <div class="max-w-md w-full space-y-8">
        <div class="bg-white rounded-3xl shadow-2xl p-8 card-shadow bounce-in">
            <div class="text-center">
                <div class="mx-auto w-20 h-20 primary-bg rounded-3xl flex items-center justify-center mb-6 neon-glow shadow-xl">
                    <span class="text-white font-bold text-3xl">🚀</span>
                </div>
                <h2 class="text-4xl font-bold text-primary mb-3">StudyFlow</h2>
                <p class="text-gray-600 mb-8 text-lg">Sistem Manajemen Produktivitas Personal</p>
            </div>

            <div id="loginForm" style="display: <?= $form_to_show == 'login' ? 'block' : 'none' ?>;">
                <form action="actions/auth.php" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="login">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($prefill_email) ?>" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
                    </div>
                    <button type="submit" class="w-full primary-bg text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                        Masuk
                    </button>
                </form>
                <p class="mt-4 text-center text-sm text-gray-600">
                    Belum punya akun? <button onclick="showRegister()" class="text-primary hover:text-secondary font-medium">Daftar di sini</button>
                </p>
            </div>

            <div id="registerForm" style="display: <?= $form_to_show == 'register' ? 'block' : 'none' ?>;">
                <form action="actions/auth.php" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="register">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
                    </div>
                    <button type="submit" class="w-full primary-bg text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                        Daftar
                    </button>
                </form>
                <p class="mt-4 text-center text-sm text-gray-600">
                    Sudah punya akun? <button onclick="showLogin()" class="text-primary hover:text-secondary font-medium">Masuk di sini</button>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
