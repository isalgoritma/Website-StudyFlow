<?php

require_once 'includes/functions.php';
require_login(); 
global $pdo;

$all_tasks = get_user_data($pdo, 'tasks', "ORDER BY deadline ASC");

include 'includes/header.php'; 
?>

<div id="tasksPage" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <div class="flex justify-between items-center mb-8">
            <div class="slide-in">
                <h1 class="text-4xl font-bold text-primary mb-2">Manajemen Tugas</h1>
                <p class="text-gray-600 text-lg">Kelola semua tugas harian dan deadline Anda</p>
            </div>
            <button onclick="document.getElementById('taskForm').action = 'actions/task_crud.php'; document.getElementById('taskModalTitle').textContent='Tambah Tugas Baru'; document.getElementById('taskModal').style.display='flex'; document.getElementById('taskForm').reset();" 
                    class="primary-bg text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-600 hover:scale-105 transition-all duration-300 shadow-2xl">
                ➕ Tambah Tugas
            </button>
        </div>

        <div class="secondary-bg rounded-2xl shadow-lg p-6 mb-6 slide-in border border-gray-200">
            <p class="text-gray-700 font-semibold">Tugas Aktif: <?= count(array_filter($all_tasks, fn($t) => $t['status'] == 'pending')) ?></p>
        </div>

        <div class="bg-white rounded-xl shadow-lg">
            <div class="p-6">
                <div id="tasksList" class="space-y-4">
                    <?php if (empty($all_tasks)): ?>
                        <p class="text-gray-500 text-center py-8">Belum ada tugas. Klik "Tambah Tugas" untuk memulai!</p>
                    <?php else: ?>
                        <?php foreach ($all_tasks as $task): 
                            $priority_colors = [
                                'high' => 'border-red-500 bg-red-50 text-red-800',
                                'medium' => 'border-yellow-500 bg-yellow-50 text-yellow-800',
                                'low' => 'border-green-500 bg-green-50 text-green-800'
                            ];
                            $task_style = $priority_colors[$task['priority']];
                            $is_completed = $task['status'] === 'completed';
                        ?>
                            <div class="border rounded-lg p-4 <?= $is_completed ? 'bg-gray-100 opacity-70 border-gray-300' : 'bg-white ' . $task_style ?> border-l-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3 flex-1">
                                        
                                        
                                        <a href="actions/task_crud.php?action=toggle_status&id=<?= $task['id'] ?>" class="p-2 rounded-full hover:bg-gray-200 transition-colors">
                                            <span class="text-2xl"><?= $is_completed ? '✅' : '⬜' ?></span>
                                        </a>

                                        <div class="flex-1">
                                            <h4 class="font-medium <?= $is_completed ? 'line-through text-gray-500' : 'text-gray-900' ?>"><?= htmlspecialchars($task['name']) ?></h4>
                                            <div class="flex items-center space-x-4 mt-1 text-sm text-gray-500">
                                                <span>📅 <?= date('d M Y', strtotime($task['deadline'])) ?></span>
                                                <span class="px-2 py-1 rounded-full text-xs font-medium <?= $priority_colors[$task['priority']] ?>">
                                                    <?= ucfirst($task['priority']) ?>
                                                </span>
                                            </div>
                                            <?php if ($task['description']): ?>
                                                <p class="text-sm text-gray-600 mt-2"><?= htmlspecialchars($task['description']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        
                                        <button onclick="
                                            document.getElementById('taskForm').action = 'actions/task_crud.php'; 
                                            document.getElementById('taskModalTitle').textContent = 'Edit Tugas';
                                            document.getElementById('taskId').value = <?= $task['id'] ?>;
                                            document.getElementById('taskName').value = '<?= htmlspecialchars($task['name']) ?>';
                                            document.getElementById('taskDeadline').value = '<?= $task['deadline'] ?>';
                                            document.getElementById('taskPriority').value = '<?= $task['priority'] ?>';
                                            document.getElementById('taskDescription').value = '<?= htmlspecialchars($task['description']) ?>';
                                            document.getElementById('taskStatus').value = '<?= $task['status'] ?>';
                                            document.getElementById('taskStatusGroup').style.display = 'block';
                                            document.getElementById('taskModal').style.display='flex';
                                        " class="text-blue-600 hover:text-blue-800 p-2">
                                            ✏️
                                        </button>
                                        
                                        <form action="actions/task_crud.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')" style="display: inline;">
                                            <input type="hidden" name="action" value="delete_task">
                                            <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                            <button type="submit" class="text-red-600 hover:text-red-800 p-2">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="taskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900" id="taskModalTitle">Tambah Tugas Baru</h3>
            <button onclick="closeTaskModal()" class="text-gray-400 hover:text-gray-600">
                <span class="text-2xl">&times;</span>
            </button>
        </div>
        <form action="actions/task_crud.php" method="POST" id="taskForm">
            <input type="hidden" name="action" id="taskAction" value="create_task">
            <input type="hidden" name="id" id="taskId">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Tugas</label>
                    <input type="text" name="name" id="taskName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deadline</label>
                    <input type="date" name="deadline" id="taskDeadline" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                    <select name="priority" id="taskPriority" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="low">Rendah</option>
                        <option value="medium">Sedang</option>
                        <option value="high">Tinggi</option>
                    </select>
                </div>
                <div id="taskStatusGroup" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="taskStatus" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="pending">Belum Selesai</option>
                        <option value="completed">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea name="description" id="taskDescription" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeTaskModal()" class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 primary-bg text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-600 transition-colors shadow-lg">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
?>
