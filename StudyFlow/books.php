<?php

require_once 'includes/functions.php';
require_login(); 
global $pdo;

$all_books = get_user_data($pdo, 'books', "ORDER BY created_at DESC");
$all_reading_logs = get_user_data($pdo, 'reading_logs', "ORDER BY log_date ASC");

function calculate_pages_read($book_id, $logs) {
    $pages_read = 0;
    foreach ($logs as $log) {
        if ($log['book_id'] == $book_id) {
            $pages_read += ($log['end_page'] - $log['start_page'] + 1);
        }
    }
    return $pages_read;
}

include 'includes/header.php'; 
?>

<div id="booksPage" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <div class="flex justify-between items-center mb-8">
            <div class="slide-in">
                <h1 class="text-4xl font-bold text-primary mb-2">Reading Tracker</h1>
                <p class="text-gray-600 text-lg">Pantau progress membaca dan koleksi buku Anda</p>
            </div>

            <button onclick="
                document.getElementById('bookForm').action = 'actions/book_crud.php'; 
                document.getElementById('bookAction').value = 'create_book'; 
                document.getElementById('bookModalTitle').textContent='Tambah Buku Baru'; 
                document.getElementById('bookModal').style.display='flex'; 
                document.getElementById('bookForm').reset();
                document.getElementById('bookId').value = '';
                " 
                class="primary-bg text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-600 hover:scale-105 transition-all duration-300 shadow-2xl">
                ➕ Tambah Buku
            </button>
        </div>

        <div id="booksList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($all_books)): ?>
                <div class="col-span-full text-center py-12">
                    <div class="text-6xl mb-4">📚</div>
                    <p class="text-gray-500 text-lg">Belum ada buku dalam koleksi Anda</p>
                    <p class="text-gray-400">Klik "Tambah Buku" untuk memulai tracking!</p>
                </div>
            <?php else: ?>
                <?php foreach ($all_books as $book): 
                    $pages_read = calculate_pages_read($book['id'], $all_reading_logs);
            
                    $total_pages = $book['total_pages'] > 0 ? $book['total_pages'] : 1; 
                    $progress = min(($pages_read / $total_pages) * 100, 100);
                    $book_logs = array_filter($all_reading_logs, fn($log) => $log['book_id'] == $book['id']);
                
                    $recent_logs = array_slice(array_reverse($book_logs), 0, 3); 
                ?>
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h3 class="font-bold text-lg text-gray-900 mb-1"><?= htmlspecialchars($book['title']) ?></h3>
                                <p class="text-gray-600 mb-2">oleh <?= htmlspecialchars($book['author']) ?></p>
                                <p class="text-sm text-gray-500"><?= $book['total_pages'] ?> halaman</p>
                            </div>
                            <div class="flex space-x-2">
                             
                                <button onclick="
                                    document.getElementById('bookForm').action = 'actions/book_crud.php'; 
                                    document.getElementById('bookModalTitle').textContent = 'Edit Buku';
                                    document.getElementById('bookAction').value = 'update_book';
                                    document.getElementById('bookId').value = <?= $book['id'] ?>;
                                    document.getElementById('bookTitle').value = '<?= htmlspecialchars($book['title']) ?>';
                                    document.getElementById('bookAuthor').value = '<?= htmlspecialchars($book['author']) ?>';
                                    document.getElementById('bookPages').value = <?= $book['total_pages'] ?>;
                                    document.getElementById('bookModal').style.display='flex';
                                " class="text-blue-600 hover:text-blue-800 p-1">
                                    Edit
                                </button>
                                
                                <form action="actions/book_crud.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini beserta log bacaannya?')" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_book">
                                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800 p-1">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progress</span>
                                <span><?= $pages_read ?>/<?= $book['total_pages'] ?> halaman (<?= round($progress) ?>%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="primary-bg h-2 rounded-full transition-all" style="width: <?= $progress ?>%"></div>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4">
                            <h4 class="font-medium text-gray-900">Log Bacaan Terbaru:</h4>
                            <?php if (empty($recent_logs)): ?>
                                <p class="text-sm text-gray-500">Belum ada log bacaan</p>
                            <?php else: ?>
                                <?php foreach ($recent_logs as $log): 
                                    $pages_count = $log['end_page'] - $log['start_page'] + 1;
                                ?>
                                    <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded">
                                        📅 <?= date('d M Y', strtotime($log['log_date'])) ?> - 
                                        Hal. <?= $log['start_page'] ?>-<?= $log['end_page'] ?> (<?= $pages_count ?> hal.)
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <button onclick="
                            document.getElementById('readingLogForm').action = 'actions/book_crud.php'; 
                            document.getElementById('logBookId').value = <?= $book['id'] ?>;
                            document.getElementById('readingLogModal').style.display='flex'; 
                            document.getElementById('readingLogForm').reset();
                        " class="w-full primary-bg text-white py-2 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                            + Tambah Log Bacaan
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="bookModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900" id="bookModalTitle">Tambah Buku Baru</h3>
            <button onclick="closeBookModal()" class="text-gray-400 hover:text-gray-600">
                <span class="text-2xl">&times;</span>
            </button>
        </div>
        <form action="actions/book_crud.php" method="POST" id="bookForm">
            <input type="hidden" name="action" id="bookAction" value="create_book">
            <input type="hidden" name="id" id="bookId">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku</label>
                    <input type="text" name="title" id="bookTitle" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penulis</label>
                    <input type="text" name="author" id="bookAuthor" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Halaman</label>
                    <input type="number" name="total_pages" id="bookPages" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeBookModal()" class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 primary-bg text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div id="readingLogModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Tambah Log Bacaan</h3>
            <button onclick="closeReadingLogModal()" class="text-gray-400 hover:text-gray-600">
                <span class="text-2xl">&times;</span>
            </button>
        </div>
        <form action="actions/book_crud.php" method="POST" id="readingLogForm">
            <input type="hidden" name="action" value="create_log">
            <input type="hidden" name="book_id" id="logBookId">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Baca</label>
                    <input type="date" name="log_date" id="readingDate" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Halaman Mulai</label>
                    <input type="number" name="start_page" id="startPage" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Halaman Selesai</label>
                    <input type="number" name="end_page" id="endPage" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeReadingLogModal()" class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 primary-bg text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                    Simpan Log
                </button>
            </div>
        </form>
    </div>
</div>

<?php 

include 'includes/footer.php'; 
?>
