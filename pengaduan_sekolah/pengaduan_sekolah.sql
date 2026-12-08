-- Database: pengaduan_sekolah
CREATE DATABASE IF NOT EXISTS `pengaduan_sekolah` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pengaduan_sekolah`;

-- 1. Tabel users
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'petugas', 'pelapor') NOT NULL DEFAULT 'pelapor',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel categories
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_kategori` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Tabel complaints
CREATE TABLE IF NOT EXISTS `complaints` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_pengaduan` VARCHAR(30) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    `judul` VARCHAR(150) NOT NULL,
    `isi` TEXT NOT NULL,
    `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('Baru', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Baru',
    CONSTRAINT `fk_complaints_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_complaints_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data awal categories
INSERT IGNORE INTO `categories` (`nama_kategori`) VALUES
('Sarana Prasarana'),
('Kebersihan'),
('Akademik/Layanan'),
('Keamanan & Ketertiban');

-- Data awal users (password default: 123456)
INSERT IGNORE INTO `users` (`nama`, `username`, `password`, `role`) VALUES
('Administrator Sekolah', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Petugas Layanan', 'petugas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas'),
('Budi Santoso (Siswa)', 'pelapor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pelapor'),
('Siti Aminah (Siswa)', 'pelapor2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pelapor');
