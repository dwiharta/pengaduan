<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) {
    redirect_by_role($_SESSION['role']);
}
header('Location: /pengaduan_sekolah/login.php');
exit;
