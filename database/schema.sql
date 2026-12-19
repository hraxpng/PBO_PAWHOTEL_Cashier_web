-- =======================================================
-- Database Schema for PawHotel & Salon (MySQL / MariaDB)
-- PawHotel - Web Admin Panel
-- =======================================================

CREATE DATABASE IF NOT EXISTS `pawhotel_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pawhotel_db`;

-- 1. Tabel Users / Pegawai
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(150) NOT NULL,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('Admin', 'Pegawai') NOT NULL DEFAULT 'Pegawai',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel Owners / Pemilik
CREATE TABLE IF NOT EXISTS `owners` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(150) NOT NULL,
    `telepon` VARCHAR(50) NOT NULL,
    `alamat` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel Pets / Hewan
CREATE TABLE IF NOT EXISTS `pets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `owner_id` INT NOT NULL,
    `nama` VARCHAR(150) NOT NULL,
    `jenis` ENUM('Kucing', 'Anjing', 'Kelinci') NOT NULL,
    `ras` VARCHAR(100) NOT NULL,
    `umur` INT NOT NULL CHECK (`umur` >= 0),
    `berat_kg` DECIMAL(6,2) NOT NULL CHECK (`berat_kg` > 0),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_pets_owners` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel Services / Layanan & Grooming
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(150) NOT NULL,
    `kategori` VARCHAR(100) NOT NULL,
    `harga` INT NOT NULL CHECK (`harga` >= 0),
    `deskripsi` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabel Cages / Kandang
CREATE TABLE IF NOT EXISTS `cages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor` VARCHAR(50) NOT NULL UNIQUE,
    `jenis_hewan` ENUM('Kucing', 'Anjing', 'Kelinci') NOT NULL,
    `status` ENUM('Kosong', 'Terisi') NOT NULL DEFAULT 'Kosong',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5b. Tabel Invoices / Nota (satu nota bisa memuat beberapa transaksi milik satu pelanggan)
CREATE TABLE IF NOT EXISTS `invoices` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pelanggan_nama` VARCHAR(150) NOT NULL,
    `pelanggan_telepon` VARCHAR(50) NULL,
    `pelanggan_alamat` TEXT NULL,
    `metode_bayar` ENUM('Tunai', 'Transfer', 'QRIS') NOT NULL DEFAULT 'Tunai',
    `total_tagihan` INT NOT NULL,
    `jumlah_bayar` INT NOT NULL,
    `kembalian` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. Tabel Transactions / Transaksi Penitipan & Salon
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pet_id` INT NULL,
    `cage_id` INT NOT NULL,
    `service_id` INT NULL,
    `pet_nama` VARCHAR(150) NULL,
    `pet_jenis` VARCHAR(50) NULL,
    `pet_ras` VARCHAR(100) NULL,
    `pet_berat` DECIMAL(6,2) NULL,
    `owner_nama` VARCHAR(150) NULL,
    `owner_telepon` VARCHAR(50) NULL,
    `owner_alamat` TEXT NULL,
    `tanggal_masuk` DATE NOT NULL,
    `tanggal_keluar` DATE NOT NULL,
    `lama_hari` INT NOT NULL CHECK (`lama_hari` > 0),
    `biaya_menginap` INT NOT NULL,
    `biaya_layanan` INT NOT NULL DEFAULT 0,
    `total_biaya` INT NOT NULL,
    `status` ENUM('Menginap', 'Siap Diambil', 'Selesai') NOT NULL DEFAULT 'Menginap',
    `status_layanan` ENUM('Tidak Ada', 'Belum Diproses', 'Dalam Proses', 'Selesai') NOT NULL DEFAULT 'Belum Diproses',
    `jumlah_bayar` INT NULL,
    `kembalian` INT NULL,
    `invoice_id` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_trans_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_trans_pets` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_trans_cages` FOREIGN KEY (`cage_id`) REFERENCES `cages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_trans_services` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Tabel Absensi Pegawai
CREATE TABLE IF NOT EXISTS `absensi` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `tanggal` DATE NOT NULL,
    `jam_masuk` TIME NULL,
    `jam_pulang` TIME NULL,
    `status` ENUM('Hadir', 'Izin', 'Sakit') NOT NULL DEFAULT 'Hadir',
    `catatan` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_user_tanggal` (`user_id`, `tanggal`),
    CONSTRAINT `fk_absensi_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =======================================================
-- Data Contoh / Initial Seed Data
-- =======================================================

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Administrator', 'admin', 'admin123', 'Admin'),
(2, 'Pegawai Contoh', 'pegawai', 'pegawai123', 'Pegawai')
ON DUPLICATE KEY UPDATE `id`=`id`;

INSERT INTO `owners` (`id`, `nama`, `telepon`, `alamat`) VALUES
(1, 'Ayu Lestari', '081234567890', 'Jl. Melati No. 10, Jakarta Selatan'),
(2, 'Budi Santoso', '082233445566', 'Jl. Kenanga No. 5, Bandung'),
(3, 'Citra Dewi', '085712349988', 'Jl. Flamboyan No. 21, Surabaya')
ON DUPLICATE KEY UPDATE `id`=`id`;

INSERT INTO `pets` (`id`, `owner_id`, `nama`, `jenis`, `ras`, `umur`, `berat_kg`) VALUES
(1, 1, 'Milo', 'Kucing', 'Domestik Shorthair', 2, 4.2),
(2, 2, 'Bruno', 'Anjing', 'Golden Retriever', 3, 18.0),
(3, 1, 'Mochi', 'Kelinci', 'Mini Rex', 1, 1.5),
(4, 3, 'Luna', 'Kucing', 'Persia Peaknose', 2, 3.8)
ON DUPLICATE KEY UPDATE `id`=`id`;

INSERT INTO `services` (`id`, `nama`, `kategori`, `harga`, `deskripsi`) VALUES
(1, 'Mandi & Sisir', 'Grooming', 50000, 'Mandi menggunakan shampoo aromaterapi, pengeringan higienis, dan sisir bulu anti gimbal.'),
(2, 'Potong Kuku', 'Perawatan', 20000, 'Perawatan dan pemotongan kuku higienis untuk kenyamanan hewan peliharaan.'),
(3, 'Paket Lengkap', 'Grooming', 85000, 'Mandi lengkap, pembersihan telinga, sikat gigi hewan, sisir bulu, dan potong kuku rapi.'),
(4, 'Treatment Kutu & Jamur', 'Kesehatan', 65000, 'Pemberian obat kutu dan shampoo anti jamur khusus untuk pemulihan kesehatan kulit bulu.')
ON DUPLICATE KEY UPDATE `id`=`id`;

INSERT INTO `cages` (`id`, `nomor`, `jenis_hewan`, `status`) VALUES
(1, 'K-01', 'Kucing', 'Kosong'),
(2, 'K-02', 'Kucing', 'Kosong'),
(3, 'K-03', 'Kucing', 'Kosong'),
(4, 'A-01', 'Anjing', 'Kosong'),
(5, 'A-02', 'Anjing', 'Kosong'),
(6, 'L-01', 'Kelinci', 'Kosong'),
(7, 'L-02', 'Kelinci', 'Kosong')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Tarif dasar harian yang dapat diedit melalui Paket Layanan.
INSERT INTO services (nama, kategori, harga, deskripsi)
SELECT 'Tarif Dasar Penitipan', 'Penitipan', 30000, 'Tarif dasar per hari sebelum penyesuaian jenis hewan.'
WHERE NOT EXISTS (SELECT 1 FROM services WHERE LOWER(TRIM(kategori)) = 'penitipan');
