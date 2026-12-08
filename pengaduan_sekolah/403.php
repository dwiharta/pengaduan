<?php
require_once __DIR__ . '/includes/auth.php';
$page_title = 'Akses Ditolak (403)';
include __DIR__ . '/includes/header.php';
?>
<div class="card error-card">
    <h1>403 - Akses Ditolak</h1>
    <p>Maaf, Anda tidak memiliki hak akses untuk membuka halaman ini.</p>
    <a href="/pengaduan_sekolah/index.php" class="btn btn-primary">Kembali ke Dashboard</a>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
