<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['pelapor']);

$categories = $pdo->query('SELECT id, nama_kategori FROM categories ORDER BY nama_kategori ASC')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)($_POST['category_id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($category_id <= 0 || $judul === '' || $isi === '') {
        $error = 'Kategori, judul, dan isi pengaduan wajib diisi.';
    } else {
        $today = date('Ymd');
        $prefix = "ADU-$today-";
        $stmtLast = $pdo->prepare('SELECT nomor_pengaduan FROM complaints WHERE nomor_pengaduan LIKE ? ORDER BY id DESC LIMIT 1');
        $stmtLast->execute([$prefix . '%']);
        $last = $stmtLast->fetchColumn();

        $nextSeq = 1;
        if ($last) {
            $parts = explode('-', $last);
            $nextSeq = ((int)end($parts)) + 1;
        }
        $nomor_pengaduan = $prefix . str_pad((string)$nextSeq, 3, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare('
            INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status)
            VALUES (?, ?, ?, ?, ?, NOW(), "Baru")
        ');
        $stmt->execute([$nomor_pengaduan, $_SESSION['user_id'], $category_id, $judul, $isi]);

        header('Location: /pengaduan_sekolah/pelapor/index.php?success=1&nomor=' . urlencode($nomor_pengaduan));
        exit;
    }
}

$page_title = 'Buat Pengaduan Baru';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h2>Buat Pengaduan Baru</h2>
    <a href="/pengaduan_sekolah/pelapor/index.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="category_id">Kategori Layanan</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ((int)($_POST['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                        <?= e($cat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="judul">Judul Pengaduan</label>
            <input type="text" id="judul" name="judul" class="form-control" maxlength="150" value="<?= e($_POST['judul'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="isi">Isi / Detail Pengaduan</label>
            <textarea id="isi" name="isi" class="form-control" required><?= e($_POST['isi'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
