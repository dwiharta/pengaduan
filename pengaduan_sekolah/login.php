<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_by_role($_SESSION['role']);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nama, username, password, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            redirect_by_role($user['role']);
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$page_title = 'Login - Sistem Pengaduan Sekolah';
include __DIR__ . '/includes/header.php';
?>
<div class="card login-card">
    <div class="login-header">
        <img src="/pengaduan_sekolah/assets/logo.jpg" alt="Logo SMK PGRI 2 Ponorogo" class="login-logo">
        <h2>Sistem Pengaduan Layanan</h2>
        <p class="login-subtitle">SMK PGRI 2 Ponorogo</p>
    </div>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Registrasi berhasil! Silakan login menggunakan akun Anda.</div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= e($_POST['username'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
    </form>
    <p style="text-align:center; margin-top:1rem; font-size:0.9rem; color:var(--muted);">
        Belum punya akun? <a href="/pengaduan_sekolah/register.php" style="color:var(--primary); font-weight:600; text-decoration:none;">Daftar sebagai Siswa</a>
    </p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
