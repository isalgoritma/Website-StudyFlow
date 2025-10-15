<?php
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - <?= ucfirst(str_replace('.php', '', $current_page)) ?> </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4A90E2',
                        secondary: '#F0EAD6',
                        accent: '#F7F7F7',
                    }
                }
            }
        }
    </script>
    <style>
        .primary-bg { background-color: #4A90E2; }
        .secondary-bg { background-color: #F0EAD6; }
        .accent-bg { background-color: #F7F7F7; }
        .card-shadow { box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15); }
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .nav-active { background-color: rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="h-full bg-accent font-sans">

    <?php 
    if (isset($_SESSION['success'])): ?>
        <div class="fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg bg-green-500 text-white fade-in" style="animation-delay: 0.1s;">
            ✅ <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; 
    if (isset($_SESSION['error'])): ?>
        <div class="fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg bg-red-500 text-white fade-in" style="animation-delay: 0.1s;">
            ❌ <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; 
    
    if (is_logged_in()):
    ?>
    <nav class="primary-bg shadow-2xl" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="ml-3 text-2xl font-bold text-white drop-shadow-lg">StudyFlow</span>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="index.php" class="nav-btn text-white hover:bg-white hover:bg-opacity-30 px-4 py-2 rounded-xl text-sm font-medium transition-all <?= $current_page == 'index.php' ? 'nav-active' : '' ?>">
                        Dashboard
                    </a>
                    <a href="tasks.php" class="nav-btn text-white hover:bg-white hover:bg-opacity-30 px-4 py-2 rounded-xl text-sm font-medium transition-all <?= $current_page == 'tasks.php' ? 'nav-active' : '' ?>">
                        Tugas
                    </a>
                    <a href="books.php" class="nav-btn text-white hover:bg-white hover:bg-opacity-30 px-4 py-2 rounded-xl text-sm font-medium transition-all <?= $current_page == 'books.php' ? 'nav-active' : '' ?>">
                        Buku
                    </a>
                    <a href="profile.php" class="nav-btn glass-effect text-white hover:bg-white hover:bg-opacity-30 px-4 py-2 rounded-xl text-sm font-medium transition-all <?= $current_page == 'profile.php' ? 'nav-active' : '' ?>">
                        Profil
                    </a>
                    <a href="actions/auth.php?action=logout" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 hover:scale-105 shadow-lg">
                        Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <?php endif; ?>