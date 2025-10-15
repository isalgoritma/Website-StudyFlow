<?php

require_once __DIR__ . '/../includes/functions.php';
require_login(); 
global $pdo;

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$user_id = get_current_user_id();

if (!$action) {
    $_SESSION['error'] = 'Aksi tidak valid.';
    header('Location: ../books.php');
    exit();
}

try {
    switch ($action) {
        
        case 'create_book':
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';
            $totalPages = $_POST['total_pages'] ?? 0;

            if (empty($title) || empty($totalPages) || $totalPages <= 0) {
                throw new Exception("Judul dan Total Halaman wajib diisi dan harus lebih dari 0.");
            }

            $sql = "INSERT INTO books (user_id, title, author, total_pages) 
                    VALUES (:user_id, :title, :author, :total_pages)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'user_id' => $user_id,
                'title' => $title,
                'author' => $author,
                'total_pages' => $totalPages
            ]);

            $_SESSION['success'] = 'Buku baru berhasil ditambahkan ke koleksi!';
            break;

        case 'update_book':
            $id = $_POST['id'] ?? null;
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';
            $totalPages = $_POST['total_pages'] ?? 0;

            if (empty($id) || empty($title) || empty($totalPages) || $totalPages <= 0) {
                throw new Exception("Data buku tidak lengkap.");
            }

            $sql = "UPDATE books SET title = :title, author = :author, total_pages = :total_pages 
                    WHERE id = :id AND user_id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'title' => $title,
                'author' => $author,
                'total_pages' => $totalPages,
                'id' => $id,
                'user_id' => $user_id
            ]);

            $_SESSION['success'] = 'Detail buku berhasil diperbarui!';
            break;

        case 'delete_book':
            $id = $_POST['id'] ?? null;
            if (empty($id)) {
                throw new Exception("ID buku tidak ditemukan.");
            }
            
            $sql = "DELETE FROM books WHERE id = :id AND user_id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id, 'user_id' => $user_id]);

            $_SESSION['success'] = 'Buku berhasil dihapus, termasuk semua log bacaannya.';
            break;

        case 'create_log':
            $book_id = $_POST['book_id'] ?? null;
            $log_date = $_POST['log_date'] ?? date('Y-m-d');
            $start_page = (int)($_POST['start_page'] ?? 0);
            $end_page = (int)($_POST['end_page'] ?? 0);

            if (empty($book_id) || $start_page >= $end_page) {
                throw new Exception("ID Buku atau rentang halaman tidak valid.");
            }
            
            $sql = "INSERT INTO reading_logs (user_id, book_id, log_date, start_page, end_page) 
                    VALUES (:user_id, :book_id, :log_date, :start_page, :end_page)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'user_id' => $user_id,
                'book_id' => $book_id,
                'log_date' => $log_date,
                'start_page' => $start_page,
                'end_page' => $end_page
            ]);

            $_SESSION['success'] = 'Log bacaan berhasil disimpan!';
            break;
            
        default:
            throw new Exception("Aksi tidak dikenal.");
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
}

header('Location: ../books.php');
exit();
?>
