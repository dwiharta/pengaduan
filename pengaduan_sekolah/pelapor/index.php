<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['pelapor']);

$stmt = $pdo->prepare('
    SELECT c.nomor_pengaduan, c.judul, c.isi, c.tanggal, c.status, cat.nama_kategori
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    WHERE c.user_id = ?
    ORDER BY c.tanggal DESC, c.id DESC
');
$stmt->execute([$_SESSION['user_id']]);
$complaints = $stmt->fetchAll();

$page_title = 'Pengaduan Saya';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h2>Daftar Pengaduan Saya</h2>
    <a href="/pengaduan_sekolah/pelapor/tambah.php" class="btn btn-primary">+ Buat Pengaduan</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Pengaduan berhasil dikirim dengan nomor <strong><?= e($_GET['nomor'] ?? '') ?></strong>.</div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No. Pengaduan</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Judul &amp; Isi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($complaints)): ?>
                    <tr><td colspan="5" style="text-align:center;color:#64748b;">Belum ada pengaduan yang Anda kirim.</td></tr>
                <?php else: ?>
                    <?php foreach ($complaints as $row): ?>
                        <tr>
                            <td><strong><?= e($row['nomor_pengaduan']) ?></strong></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($row['tanggal']))) ?></td>
                            <td><?= e($row['nama_kategori']) ?></td>
                            <td>
                                <strong><?= e($row['judul']) ?></strong><br>
                                <small style="color:#475569;"><?= nl2br(e($row['isi'])) ?></small>
                            </td>
                            <td>
                                <?php $badge = strtolower($row['status']); ?>
                                <span class="badge badge-<?= e($badge) ?>"><?= e($row['status']) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
