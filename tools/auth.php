<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: /spk_saw/index.php");
    exit;
}

// Fungsi untuk mengecek hak akses role
function checkRole($allowed_roles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
        // Jika role tidak sesuai, redirect ke home
        header("Location: /spk_saw/home/home.php");
        exit;
    }
}
?>
