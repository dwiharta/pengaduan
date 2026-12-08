<?php
/**
 * Helper Autentikasi & Pembatasan Hak Akses (RBAC)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['role']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /pengaduan_sekolah/login.php');
        exit;
    }
}

function require_role(array $allowed_roles): void
{
    require_login();
    if (!in_array($_SESSION['role'], $allowed_roles, true)) {
        http_response_code(403);
        include __DIR__ . '/../403.php';
        exit;
    }
}

function redirect_by_role(string $role): void
{
    switch ($role) {
        case 'admin':
            header('Location: /pengaduan_sekolah/admin/users.php');
            break;
        case 'petugas':
            header('Location: /pengaduan_sekolah/petugas/index.php');
            break;
        case 'pelapor':
        default:
            header('Location: /pengaduan_sekolah/pelapor/index.php');
            break;
    }
    exit;
}

function e(?string $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
