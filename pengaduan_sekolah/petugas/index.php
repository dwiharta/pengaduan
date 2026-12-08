<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['petugas']);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'update_status';
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);

    if ($action === 'delete' && $complaint_id > 0) {
        $stmt = $pdo->prepare('DELETE FROM complaints WHERE id = ?');
        $stmt->execute([$complaint_id]);
        $msg = 'Pengaduan berhasil dihapus.';
    } elseif ($action === 'update_status' && isset($_POST['status'])) {
        $status = $_POST['status'];
        $allowed_status = ['Baru', 'Diproses', 'Selesai'];

        if ($complaint_id > 0 && in_array($status, $allowed_status, true)) {
            $stmt = $pdo->prepare('UPDATE complaints SET status = ? WHERE id = ?');
            $stmt->execute([$status, $complaint_id]);
            $msg = 'Status pengaduan berhasil diperbarui.';
        }
    }
}

$complaints = $pdo->query('
    SELECT c.id, c.nomor_pengaduan, c.judul, c.isi, c.tanggal, c.status,
           u.nama AS nama_pelapor, cat.nama_kategori
    FROM complaints c
    JOIN users u ON c.user_id = u.id
    JOIN categories cat ON c.category_id = cat.id
    ORDER BY c.tanggal DESC, c.id DESC
')->fetchAll();

$page_title = 'Daftar Pengaduan Masuk - Petugas';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h2>Daftar Pengaduan Masuk</h2>
</div>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No. Pengaduan</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Judul &amp; Isi</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($complaints)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#64748b;">Belum ada pengaduan masuk.</td></tr>
                <?php else: ?>
                    <?php foreach ($complaints as $row): ?>
                        <tr>
                            <td><strong><?= e($row['nomor_pengaduan']) ?></strong></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($row['tanggal']))) ?></td>
                            <td><?= e($row['nama_pelapor']) ?></td>
                            <td><?= e($row['nama_kategori']) ?></td>
                            <td>
                                <strong><?= e($row['judul']) ?></strong><br>
                                <small style="color:#475569;"><?= nl2br(e($row['isi'])) ?></small>
                            </td>
                            <td>
                                <?php $badge = strtolower($row['status']); ?>
                                <span class="badge badge-<?= e($badge) ?>"><?= e($row['status']) ?></span>
                            </td>
                            <td>
                                <div class="inline-form">
                                    <form method="POST" action="" class="inline-form">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="complaint_id" value="<?= (int)$row['id'] ?>">
                                        <select name="status">
                                            <?php foreach (['Baru', 'Diproses', 'Selesai'] as $st): ?>
                                                <option value="<?= e($st) ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                    </form>
                                    <form method="POST" action="" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="complaint_id" value="<?= (int)$row['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
