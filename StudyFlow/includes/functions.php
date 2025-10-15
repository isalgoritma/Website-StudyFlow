<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/koneksi.php';


function is_logged_in() {

    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function get_user_data($pdo, $table, $conditions = "") {
    $user_id = get_current_user_id();
    
    if (!$user_id) {
        return [];
    }

    $sql = "SELECT * FROM {$table} WHERE user_id = :user_id {$conditions}";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $user_id]);
    
    return $stmt->fetchAll();
}
?>
