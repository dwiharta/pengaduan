<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);

$error = '';
$success = '';
$edit_user = null;

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT id, nama, username, role FROM users WHERE id = ?');
    $stmt->execute([$edit_id]);
    $edit_user = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) {
            $error = 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.';
        } elseif ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$id]);
            $success = 'Akun pengguna berhasil dihapus.';
        }
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'pelapor';
        $allowed_roles = ['admin', 'petugas', 'pelapor'];

        if ($nama === '' || $username === '' || !in_array($role, $allowed_roles, true)) {
            $error = 'Nama, username, dan role wajib diisi dengan benar.';
        } elseif ($action === 'add') {
            if ($password === '') {
                $error = 'Password wajib diisi untuk akun baru.';
            } else {
                try {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)');
                    $stmt->execute([$nama, $username, $hash, $role]);
                    $success = 'Akun pengguna baru berhasil ditambahkan.';
                } catch (PDOException $e) {
                    $error = 'Username sudah digunakan.';
                }
            }
        } elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            try {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('UPDATE users SET nama = ?, username = ?, password = ?, role = ? WHERE id = ?');
                    $stmt->execute([$nama, $username, $hash, $role, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET nama = ?, username = ?, role = ? WHERE id = ?');
                    $stmt->execute([$nama, $username, $role, $id]);
                }
                $success = 'Data akun berhasil diperbarui.';
                $edit_user = null;
            } catch (PDOException $e) {
                $error = 'Gagal memperbarui akun (username mungkin sudah digunakan).';
            }
        }
    }
}

$users = $pdo->query('SELECT id, nama, username, role FROM users ORDER BY id ASC')->fetchAll();

$page_title = 'Kelola Akun Pengguna - Admin';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h2>Kelola Akun Pengguna</h2>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="card">
    <h3><?= $edit_user ? 'Edit Akun Pengguna' : 'Tambah Akun Baru' ?></h3>
    <form method="POST" action="/pengaduan_sekolah/admin/users.php">
        <input type="hidden" name="action" value="<?= $edit_user ? 'edit' : 'add' ?>">
        <?php if ($edit_user): ?>
            <input type="hidden" name="id" value="<?= (int)$edit_user['id'] ?>">
        <?php endif; ?>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($edit_user['nama'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= e($edit_user['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password <?= $edit_user ? '<small style="font-weight:normal;color:#64748b;">(Kosongkan jika tidak ingin mengubah)</small>' : '' ?></label>
            <input type="password" id="password" name="password" class="form-control" <?= $edit_user ? '' : 'required' ?>>
        </div>
        <div class="form-group">
            <label for="role">Peran (Role)</label>
            <select id="role" name="role" class="form-control" required>
                <?php foreach (['pelapor', 'petugas', 'admin'] as $r): ?>
                    <option value="<?= e($r) ?>" <?= (($edit_user['role'] ?? 'pelapor') === $r) ? 'selected' : '' ?>><?= e(ucfirst($r)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit_user ? 'Simpan Perubahan' : 'Tambah Akun' ?></button>
        <?php if ($edit_user): ?>
            <a href="/pengaduan_sekolah/admin/users.php" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Daftar Pengguna</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int)$u['id'] ?></td>
                        <td><?= e($u['nama']) ?></td>
                        <td><?= e($u['username']) ?></td>
                        <td><strong><?= e(ucfirst($u['role'])) ?></strong></td>
                        <td>
                            <div class="inline-form">
                                <a href="/pengaduan_sekolah/admin/users.php?edit=<?= (int)$u['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                    <form method="POST" action="/pengaduan_sekolah/admin/users.php" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
