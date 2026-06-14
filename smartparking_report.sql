-- ============================================
-- SmartParking Report Database
-- Database: smartparking_report
-- ============================================

CREATE DATABASE IF NOT EXISTS `smartparking_report` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smartparking_report`;

-- Tabel users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel laporan
CREATE TABLE IF NOT EXISTS `laporan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `lokasi` VARCHAR(200) NOT NULL,
  `waktu_laporan` DATETIME NOT NULL,
  `jumlah_kendaraan` INT NOT NULL,
  `status_pelanggaran` ENUM('Ringan','Sedang','Berat') NOT NULL,
  `deskripsi` TEXT,
  `foto_bukti` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample user (password: password)
INSERT INTO `users` (`nama`, `email`, `password`) VALUES
('Admin Operator', 'admin@smartparking.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
