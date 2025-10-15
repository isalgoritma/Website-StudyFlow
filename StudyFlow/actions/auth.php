<?php
require_once '../includes/functions.php';
global $pdo;

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    if ($action === 'register') {

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (empty($name) || empty($email) || empty($password)) {
            throw new Exception("Semua field wajib diisi.");
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            throw new Exception("Email sudah terdaftar. Silakan login.");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $hashed_password]);

        $_SESSION['success'] = "Registrasi berhasil! Silakan masuk.";
        header("Location: ../login.php?form=login&email=" . urlencode($email));
        exit();

    } elseif ($action === 'login') {

        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: ../index.php");
            exit();
        } else {
            $_SESSION['error'] = "Email atau password salah.";
            header("Location: ../login.php?form=login&email=" . urlencode($email));
            exit();
        }
    } elseif ($action === 'update_profile' && is_logged_in()) {

        $user_id = get_current_user_id();
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $new_password = $_POST['new_password'];

        if (empty($name) || empty($email)) {
             throw new Exception("Nama dan Email wajib diisi.");
        }

        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt_check->execute([$email, $user_id]);
        if ($stmt_check->rowCount() > 0) {
            throw new Exception("Email sudah digunakan oleh akun lain.");
        }
        
        $sql = "UPDATE users SET name = ?, email = ?";
        $params = [$name, $email];
        $redirect_to = "../profile.php";
        $success_msg = "Profil berhasil diperbarui!";

        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql .= ", password = ?";
            $params[] = $hashed_password;
            $success_msg = "Profil dan password berhasil diperbarui! Silakan login ulang.";
            $redirect_to = "auth.php?action=logout"; //Logout setelah ganti password
        }


        $sql .= " WHERE id = ?";
        $params[] = $user_id;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $_SESSION['success'] = $success_msg;

        $_SESSION['user_name'] = $name; 
        header("Location: " . $redirect_to);
        exit();

    } elseif ($action === 'delete_account' && is_logged_in()) {

        $user_id = get_current_user_id();
        

        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        
        session_destroy();
        $_SESSION['success'] = "Akun Anda telah berhasil dihapus secara permanen. Terima kasih telah menggunakan StudyFlow.";
        header("Location: ../login.php");
        exit();

    } elseif ($action === 'logout') {

        session_destroy();
        header("Location: ../login.php");
        exit();
    }

    header("Location: ../index.php");
    exit();

} catch (Exception $e) {
    $_SESSION['error'] = "Aksi Gagal: " . $e->getMessage();
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit();
}
?>