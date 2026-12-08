<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_by_role($_SESSION['role']);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmtCheck = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmtCheck->execute([$username]);
        if ($stmtCheck->fetch()) {
            $error = 'Username sudah digunakan, silakan pilih yang lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, "pelapor")');
            $stmt->execute([$nama, $username, $hash]);
            header('Location: /pengaduan_sekolah/login.php?registered=1');
            exit;
        }
    }
}

$page_title = 'Daftar Akun Siswa - Sistem Pengaduan Sekolah';
include __DIR__ . '/includes/header.php';
?>
<div class="card login-card">
    <div class="login-header">
        <img src="/pengaduan_sekolah/assets/logo.jpg" alt="Logo SMK PGRI 2 Ponorogo" class="login-logo">
        <h2>Registrasi Siswa</h2>
        <p class="login-subtitle">SMK PGRI 2 Ponorogo</p>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($_POST['nama'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= e($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password (minimal 6 karakter)</label>
            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Daftar</button>
    </form>
    <p style="text-align:center; margin-top:1rem; font-size:0.9rem; color:var(--muted);">
        Sudah punya akun? <a href="/pengaduan_sekolah/login.php" style="color:var(--primary); font-weight:600; text-decoration:none;">Masuk di sini</a>
    </p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
