<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = $page_title ?? 'Sistem Pengaduan Layanan Sekolah';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <link rel="stylesheet" href="/pengaduan_sekolah/assets/style.css">
</head>
<body>
<?php if (is_logged_in()): ?>
<nav class="navbar">
    <div class="container nav-content">
        <a href="/pengaduan_sekolah/index.php" class="brand">
            <img src="/pengaduan_sekolah/assets/logo.jpg" alt="Logo SMK PGRI 2" class="brand-logo">
            <span>Pengaduan SMK PGRI 2</span>
        </a>
        <div class="nav-links">
            <?php if ($_SESSION['role'] === 'pelapor'): ?>
                <a href="/pengaduan_sekolah/pelapor/index.php">Pengaduan Saya</a>
                <a href="/pengaduan_sekolah/pelapor/tambah.php">Buat Pengaduan</a>
            <?php elseif ($_SESSION['role'] === 'petugas'): ?>
                <a href="/pengaduan_sekolah/petugas/index.php">Daftar Pengaduan</a>
            <?php elseif ($_SESSION['role'] === 'admin'): ?>
                <a href="/pengaduan_sekolah/admin/users.php">Kelola Akun</a>
            <?php endif; ?>
        </div>
        <div class="nav-user">
            <span class="user-badge"><?= e($_SESSION['nama']) ?> (<?= e(ucfirst($_SESSION['role'])) ?>)</span>
            <a href="/pengaduan_sekolah/logout.php" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </div>
</nav>
<?php endif; ?>
<main class="container main-content">
