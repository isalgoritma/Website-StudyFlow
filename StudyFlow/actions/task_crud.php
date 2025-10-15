<?php
require_once '../functions.php';
require_login();
global $pdo;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = get_current_user_id();
    $redirect_to = '../tasks.php';

    if ($action === 'create_task') {
        $sql = "INSERT INTO tasks (user_id, name, deadline, priority, description) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $user_id,
            $_POST['name'],
            $_POST['deadline'],
            $_POST['priority'],
            $_POST['description'] ?? null
        ]);
        $_SESSION['success'] = "Tugas baru berhasil ditambahkan!";

    } elseif ($action === 'update_task') {
        $id = $_POST['id'];
        $sql = "UPDATE tasks SET name=?, deadline=?, priority=?, description=?, status=? WHERE id=? AND user_id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['name'],
            $_POST['deadline'],
            $_POST['priority'],
            $_POST['description'] ?? null,
            $_POST['status'] ?? 'pending',
            $id,
            $user_id
        ]);
        $_SESSION['success'] = "Tugas berhasil diperbarui!";

    } elseif ($action === 'delete_task') {
        $id = $_POST['id'];
        $sql = "DELETE FROM tasks WHERE id=? AND user_id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $user_id]);
        $_SESSION['success'] = "Tugas berhasil dihapus!";
    }

    header("Location: " . $redirect_to);
    exit();

} elseif (isset($_GET['action']) && $_GET['action'] === 'toggle_status') {
    $id = $_GET['id'];
    $user_id = get_current_user_id();
    global $pdo;

    $stmt = $pdo->prepare("SELECT status FROM tasks WHERE id=? AND user_id=?");
    $stmt->execute([$id, $user_id]);
    $task = $stmt->fetch();

    if ($task) {
        $new_status = ($task['status'] === 'pending') ? 'completed' : 'pending';
        $sql = "UPDATE tasks SET status=? WHERE id=? AND user_id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$new_status, $id, $user_id]);
        $_SESSION['success'] = "Status tugas berhasil diubah!";
    }
    header("Location: ../tasks.php");
    exit();
}
?>
