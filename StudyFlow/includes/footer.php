<script>

        function showAddTaskModal(id = null) {
            document.getElementById('taskForm').reset();
            document.getElementById('taskModalTitle').textContent = id ? 'Edit Tugas' : 'Tambah Tugas Baru';
            document.getElementById('taskModal').style.display = 'flex';
        }
        function closeTaskModal() {
            document.getElementById('taskModal').style.display = 'none';
        }
        function closeBookModal() {
            document.getElementById('bookModal').style.display = 'none';
        }
        function closeReadingLogModal() {
            document.getElementById('readingLogModal').style.display = 'none';
        }

        function showRegister() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';
        }
        function showLogin() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('registerForm').style.display = 'none';
        }

    </script>
</body>
</html>
