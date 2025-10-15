<?php

require_once 'includes/functions.php';
require_login(); 

global $pdo;


$active_tasks_stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'pending'");
$active_tasks_stmt->execute([get_current_user_id()]);
$active_tasks_count = $active_tasks_stmt->fetchColumn();

$completed_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'completed'");
$completed_count_stmt->execute([get_current_user_id()]);
$completed_count = $completed_count_stmt->fetchColumn();

$book_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE user_id = ?");
$book_count_stmt->execute([get_current_user_id()]);
$book_count = $book_count_stmt->fetchColumn();

$recent_tasks = get_user_data($pdo, 'tasks', "AND status='pending' ORDER BY deadline ASC LIMIT 3");

$recent_books = get_user_data($pdo, 'books', "ORDER BY created_at DESC LIMIT 3");
$all_reading_logs = get_user_data($pdo, 'reading_logs', "ORDER BY log_date DESC");

include 'includes/header.php'; 

?>

<div id="dashboardPage" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat datang, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Pengguna') ?>!</h1>
            <p class="text-gray-600">Berikut ringkasan aktivitas Anda hari ini.</p>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="primary-bg rounded-2xl shadow-2xl p-6 text-white card-hover slide-in border-l-4 border-blue-300">
                <div class="flex items-center">
                    <div class="ml-4">
                        <p class="text-sm font-medium text-white opacity-90">Tugas Aktif</p>
                        <p class="text-3xl font-bold" id="activeTasks"><?= $active_tasks_count ?></p>
                    </div>
                </div>
            </div>


            <div class="secondary-bg rounded-2xl shadow-2xl p-6 text-gray-800 card-hover slide-in border-l-4 border-yellow-400" style="animation-delay: 0.1s;">
                <div class="flex items-center">
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-700">Tugas Selesai</p>
                        <p class="text-3xl font-bold" id="completedTasks"><?= $completed_count ?></p>
                    </div>
                </div>
            </div>

            <div class="accent-bg rounded-2xl shadow-2xl p-6 text-gray-800 card-hover slide-in border-l-4 border-purple-400" style="animation-delay: 0.2s;">
                <div class="flex items-center">
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-700">Buku Dalam Koleksi</p>
                        <p class="text-3xl font-bold" id="activeBooks"><?= $book_count ?></p>
                    </div>
                </div>
            </div>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Tugas Mendatang</h3>
                    <a href="tasks.php" class="text-primary hover:text-blue-600 text-sm font-medium">Lihat Semua</a>
                </div>
                <div id="recentTasks" class="space-y-3">
                <?php if (empty($recent_tasks)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada tugas aktif. Tambahkan tugas pertama Anda!</p>
                <?php else: ?>
                    <?php foreach ($recent_tasks as $task): 
                        $priority_class = $task['priority'] === 'high' ? 'bg-red-100 text-red-800' : ($task['priority'] === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800');
                        $priority_label = ucfirst($task['priority']);
                    ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg shadow-sm">
                            <div>
                                <p class="font-medium text-gray-900"><?= htmlspecialchars($task['name']) ?></p>
                                <p class="text-sm text-gray-500">📅 Deadline: <?= date('d M Y', strtotime($task['deadline'])) ?></p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-medium <?= $priority_class ?>">
                                <?= $priority_label ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Progress Membaca</h3>
                    <a href="books.php" class="text-primary hover:text-blue-600 text-sm font-medium">Lihat Semua</a>
                </div>
                <div id="readingProgress" class="space-y-3">
                <?php if (empty($recent_books)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada buku. Mulai tracking buku pertama Anda!</p>
                <?php else: ?>
                    <?php foreach ($recent_books as $book): 
                        $pages_read = array_reduce($all_reading_logs, function($sum, $log) use ($book) {
                            return ($log['book_id'] == $book['id']) ? $sum + ($log['end_page'] - $log['start_page'] + 1) : $sum;
                        }, 0);
                        $progress = min(($pages_read / $book['total_pages']) * 100, 100);
                    ?>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="flex justify-between items-center mb-2">
                                <p class="font-medium text-gray-900"><?= htmlspecialchars($book['title']) ?></p>
                                <span class="text-sm text-gray-500"><?= round($progress) ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-primary to-secondary h-2 rounded-full" style="width: <?= $progress ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 

include 'includes/footer.php'; 
?>
