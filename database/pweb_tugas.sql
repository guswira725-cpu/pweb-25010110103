DROP TABLE IF EXISTS `produk`;

CREATE TABLE `produk` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_produk` VARCHAR(20) NOT NULL,
  `nama_produk` VARCHAR(120) NOT NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `stok` INT NOT NULL DEFAULT 0,
  `deskripsi` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kode_produk` (`kode_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produk` (`kode_produk`, `nama_produk`, `kategori`, `harga`, `stok`, `deskripsi`) VALUES
('SPR-001', 'Sepatu Lari Pro Run', 'Sepatu', 650000.00, 15, 'Sepatu lari ringan dengan bantalan empuk.'),
('SPR-002', 'Raket Badminton Carbon', 'Raket', 480000.00, 10, 'Raket ringan untuk latihan dan turnamen.'),
('SPR-003', 'Jersey Latihan Dry-Fit', 'Pakaian', 145000.00, 30, 'Bahan adem dan cepat menyerap keringat.');