-- ============================================================
--  PROJECT   : SoundSphere Inventory System
--  DEVELOPER : MUHAMMAD NUR FACHRYAN ANSHORY
--  KELAS     : 4IA13
--  NPM       : 51422102
--  SESI      : -1
-- ============================================================
--  Database  : db_soundsphere_inventory
--  Engine    : MySQL 5.7+ / MariaDB 10.3+
--  Charset   : utf8mb4 / utf8mb4_unicode_ci
-- ============================================================
--  CARA IMPORT:
--    1. Buka http://localhost/phpmyadmin
--    2. Klik tab "Import" > pilih file ini > klik "Go"
-- ============================================================

SET SQL_MODE  = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `db_soundsphere_inventory`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_soundsphere_inventory`;

-- ============================================================
-- TABEL 1 : users
-- Fungsi   : Menyimpan data admin pengguna sistem
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT  COMMENT 'Primary key',
  `name`       VARCHAR(100)    NOT NULL                 COMMENT 'Nama lengkap pengguna',
  `email`      VARCHAR(150)    NOT NULL                 COMMENT 'Email untuk login',
  `password`   VARCHAR(255)    NOT NULL                 COMMENT 'Password (bcrypt hash)',
  `created_at` TIMESTAMP       NULL DEFAULT NULL        COMMENT 'Waktu data dibuat',
  `updated_at` TIMESTAMP       NULL DEFAULT NULL        COMMENT 'Waktu data diperbarui',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Data admin pengguna sistem';

-- ============================================================
-- TABEL 2 : categories
-- Fungsi   : Menyimpan kategori alat musik
-- ============================================================
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT  COMMENT 'Primary key',
  `name`        VARCHAR(100)    NOT NULL                 COMMENT 'Nama kategori alat musik',
  `description` TEXT            NULL DEFAULT NULL        COMMENT 'Keterangan kategori',
  `created_at`  TIMESTAMP       NULL DEFAULT NULL        COMMENT 'Waktu data dibuat',
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL        COMMENT 'Waktu data diperbarui',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Kategori alat musik';

-- ============================================================
-- TABEL 3 : instruments
-- Fungsi   : Menyimpan data alat musik, kategori,
--            harga, stok, dan informasi barang
-- ============================================================
DROP TABLE IF EXISTS `instruments`;
CREATE TABLE `instruments` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT  COMMENT 'Primary key',
  `category_id` BIGINT UNSIGNED NOT NULL                 COMMENT 'Relasi ke tabel categories',
  `name`        VARCHAR(150)    NOT NULL                 COMMENT 'Nama alat musik',
  `brand`       VARCHAR(100)    NOT NULL DEFAULT ''      COMMENT 'Merk alat musik',
  `price`       DECIMAL(15,2)   NOT NULL DEFAULT 0.00    COMMENT 'Harga alat musik',
  `stock`       INT             NOT NULL DEFAULT 0       COMMENT 'Jumlah stok alat musik',
  `description` TEXT            NULL DEFAULT NULL        COMMENT 'Deskripsi alat musik',
  `created_at`  TIMESTAMP       NULL DEFAULT NULL        COMMENT 'Waktu data dibuat',
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL        COMMENT 'Waktu data diperbarui',
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_instruments_category`
    FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Data alat musik beserta stok tersedia';

-- ============================================================
-- TABEL 4 : stock_transactions
-- Fungsi   : Menyimpan riwayat transaksi alat musik
--            masuk dan keluar
-- ============================================================
DROP TABLE IF EXISTS `stock_transactions`;
CREATE TABLE `stock_transactions` (
  `id`               BIGINT UNSIGNED        NOT NULL AUTO_INCREMENT  COMMENT 'Primary key',
  `instrument_id`    BIGINT UNSIGNED        NOT NULL                 COMMENT 'Relasi ke tabel instruments',
  `transaction_type` ENUM('masuk','keluar') NOT NULL                 COMMENT 'Jenis transaksi masuk/keluar',
  `quantity`         INT                    NOT NULL DEFAULT 0       COMMENT 'Jumlah barang',
  `transaction_date` DATE                   NOT NULL                 COMMENT 'Tanggal transaksi',
  `description`      TEXT                   NULL DEFAULT NULL        COMMENT 'Keterangan transaksi',
  `created_at`       TIMESTAMP              NULL DEFAULT NULL        COMMENT 'Waktu data dibuat',
  `updated_at`       TIMESTAMP              NULL DEFAULT NULL        COMMENT 'Waktu data diperbarui',
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_transactions_instrument`
    FOREIGN KEY (`instrument_id`)
    REFERENCES `instruments` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Riwayat transaksi stok masuk dan keluar';

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- DATA SEED : users
-- Password semua akun : password
-- ============================================================
INSERT INTO `users` (`id`,`name`,`email`,`password`,`created_at`,`updated_at`) VALUES
(1,'Administrator','admin@soundsphere.id','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-01-01 00:00:00','2026-01-01 00:00:00'),
(2,'Budi Santoso',  'budi@soundsphere.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-01-05 00:00:00','2026-01-05 00:00:00'),
(3,'Siti Rahayu',   'siti@soundsphere.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-01-10 00:00:00','2026-01-10 00:00:00');

-- ============================================================
-- DATA SEED : categories
-- ============================================================
INSERT INTO `categories` (`id`,`name`,`description`,`created_at`,`updated_at`) VALUES
(1,'Alat Musik Petik',   'Alat musik yang dimainkan dengan cara dipetik, seperti gitar, ukulele, bass, dan harpa.',        '2026-01-01 00:00:00','2026-01-01 00:00:00'),
(2,'Alat Musik Perkusi', 'Alat musik yang dimainkan dengan cara dipukul, seperti drum, marimba, dan xylophone.',           '2026-01-01 00:00:00','2026-01-01 00:00:00'),
(3,'Alat Musik Keyboard','Alat musik yang menggunakan tuts, seperti piano, keyboard, organ, dan synthesizer.',             '2026-01-01 00:00:00','2026-01-01 00:00:00'),
(4,'Alat Musik Gesek',   'Alat musik yang dimainkan dengan cara digesek, seperti biola, cello, viola, dan contrabass.',    '2026-01-01 00:00:00','2026-01-01 00:00:00'),
(5,'Alat Musik Tiup',    'Alat musik yang dimainkan dengan cara ditiup, seperti terompet, flute, klarinet, dan saksofon.', '2026-01-01 00:00:00','2026-01-01 00:00:00');

-- ============================================================
-- DATA SEED : instruments
-- ============================================================
INSERT INTO `instruments` (`id`,`category_id`,`name`,`brand`,`price`,`stock`,`description`,`created_at`,`updated_at`) VALUES
( 1,1,'Gitar Akustik F-310',        'Yamaha',  1250000.00,24,'Gitar akustik steel string, cocok untuk pemula hingga menengah.',                '2026-01-10 00:00:00','2026-06-02 00:00:00'),
( 2,1,'Gitar Elektrik Stratocaster','Fender',  8500000.00, 7,'Gitar elektrik seri Player Series, body alder, neck maple.',                   '2026-01-10 00:00:00','2026-01-10 00:00:00'),
( 3,1,'Bass Aktif SR300E',          'Ibanez',  3200000.00, 9,'Bass elektrik 4 senar dengan pickup aktif Quantum.',                            '2026-01-12 00:00:00','2026-01-12 00:00:00'),
( 4,1,'Ukulele Concert Mahogany',   'Kala',     850000.00,12,'Ukulele concert ukuran standar berbahan mahogany solid.',                       '2026-01-15 00:00:00','2026-01-15 00:00:00'),
( 5,2,'Drum Kit DW-5 Piece',        'DW',     15000000.00, 3,'Drum akustik 5 piece profesional, shell maple, hardware chrome.',               '2026-01-08 00:00:00','2026-03-20 00:00:00'),
( 6,2,'Electronic Drum TD-07KV',    'Roland',  8500000.00, 5,'Drum elektrik mesh head, senyap untuk latihan di rumah atau studio.',           '2026-02-01 00:00:00','2026-05-01 00:00:00'),
( 7,2,'Cajon Snare Flamenco',       'Meinl',   2100000.00,14,'Cajon kayu birch dengan snare internal, cocok untuk akustik dan outdoor.',      '2026-01-20 00:00:00','2026-01-20 00:00:00'),
( 8,3,'Keyboard CT-X700',           'Casio',   2100000.00,11,'Keyboard 61 tuts, 600 suara built-in, USB MIDI.',                               '2026-01-12 00:00:00','2026-04-10 00:00:00'),
( 9,3,'Digital Piano P-45B',        'Yamaha',  4500000.00, 6,'Piano digital 88 weighted keys, suara Yamaha CFX Grand.',                       '2026-01-18 00:00:00','2026-01-18 00:00:00'),
(10,3,'Synthesizer Minilogue XD',   'Korg',    7800000.00, 4,'Synthesizer analog 4 suara dengan efek digital multi engine.',                  '2026-02-05 00:00:00','2026-02-05 00:00:00'),
(11,4,'Biola 4/4 SV-180 Premier',  'Cremona',  950000.00, 2,'Biola ukuran penuh untuk pemula, set lengkap dengan bow dan case.',              '2026-01-15 00:00:00','2026-05-20 00:00:00'),
(12,4,'Cello 4/4 Student Series',  'Stentor', 5200000.00, 4,'Cello ukuran penuh seri student, spruce top, maple back & sides.',               '2026-01-22 00:00:00','2026-01-22 00:00:00'),
(13,5,'Terompet JTR-500Q',          'Jupiter', 4200000.00, 8,'Terompet Bb student lacquer gold, valve monel, sudah termasuk case.',           '2026-01-20 00:00:00','2026-06-01 00:00:00'),
(14,5,'Flute 211 Silver Plated',    'Yamaha',  3800000.00, 6,'Seruling/flute silver plated, closed hole, cocok untuk pemula.',                '2026-01-25 00:00:00','2026-01-25 00:00:00'),
(15,5,'Klarinet YCL-255',           'Yamaha',  3200000.00,10,'Klarinet Bb body ABS, cocok untuk band sekolah dan pemula.',                    '2026-01-28 00:00:00','2026-01-28 00:00:00');

-- ============================================================
-- DATA SEED : stock_transactions
-- ============================================================
INSERT INTO `stock_transactions` (`id`,`instrument_id`,`transaction_type`,`quantity`,`transaction_date`,`description`,`created_at`,`updated_at`) VALUES
( 1, 1,'masuk', 30,'2026-01-10','Pembelian awal stok dari distributor Yamaha',       '2026-01-10 08:00:00','2026-01-10 08:00:00'),
( 2, 1,'keluar', 3,'2026-01-20','Penjualan retail ke pelanggan walk-in',              '2026-01-20 10:00:00','2026-01-20 10:00:00'),
( 3, 1,'keluar', 2,'2026-02-05','Penjualan via toko online',                          '2026-02-05 11:00:00','2026-02-05 11:00:00'),
( 4, 1,'keluar', 1,'2026-03-12','Penjualan langsung',                                 '2026-03-12 09:00:00','2026-03-12 09:00:00'),
( 5, 1,'masuk', 10,'2026-06-02','Restok dari distributor utama',                      '2026-06-02 08:30:00','2026-06-02 08:30:00'),
( 6, 2,'masuk', 10,'2026-01-10','Pembelian awal stok Fender',                        '2026-01-10 08:00:00','2026-01-10 08:00:00'),
( 7, 2,'keluar', 3,'2026-02-18','Penjualan ke musisi lokal',                          '2026-02-18 14:00:00','2026-02-18 14:00:00'),
( 8, 3,'masuk', 12,'2026-01-12','Pembelian awal stok Ibanez',                        '2026-01-12 08:00:00','2026-01-12 08:00:00'),
( 9, 3,'keluar', 3,'2026-03-08','Penjualan ke band komunitas',                        '2026-03-08 13:00:00','2026-03-08 13:00:00'),
(10, 5,'masuk',  5,'2026-01-08','Pembelian awal drum kit DW',                        '2026-01-08 08:00:00','2026-01-08 08:00:00'),
(11, 5,'keluar', 2,'2026-03-20','Penjualan ke studio rekaman',                        '2026-03-20 10:00:00','2026-03-20 10:00:00'),
(12, 6,'masuk',  8,'2026-02-01','Pembelian awal Roland TD-07',                       '2026-02-01 08:00:00','2026-02-01 08:00:00'),
(13, 6,'keluar', 3,'2026-05-01','Penjualan ke komunitas band',                        '2026-05-01 11:00:00','2026-05-01 11:00:00'),
(14, 8,'masuk', 15,'2026-01-12','Pembelian awal Casio CT-X700',                      '2026-01-12 08:00:00','2026-01-12 08:00:00'),
(15, 8,'keluar', 4,'2026-04-10','Penjualan ke sekolah musik',                         '2026-04-10 09:00:00','2026-04-10 09:00:00'),
(16, 9,'masuk',  8,'2026-01-18','Pembelian awal Yamaha P-45B',                       '2026-01-18 08:00:00','2026-01-18 08:00:00'),
(17, 9,'keluar', 2,'2026-04-22','Penjualan retail piano digital',                     '2026-04-22 11:00:00','2026-04-22 11:00:00'),
(18,11,'masuk',  5,'2026-01-15','Pembelian awal biola student',                      '2026-01-15 08:00:00','2026-01-15 08:00:00'),
(19,11,'keluar', 3,'2026-05-20','Penjualan paket pemula biola',                       '2026-05-20 10:00:00','2026-05-20 10:00:00'),
(20,13,'masuk', 10,'2026-01-20','Pembelian awal terompet Jupiter',                   '2026-01-20 08:00:00','2026-01-20 08:00:00'),
(21,13,'keluar', 2,'2026-06-01','Penjualan ke band sekolah',                          '2026-06-01 10:00:00','2026-06-01 10:00:00'),
(22,15,'masuk', 12,'2026-01-28','Pembelian awal klarinet YCL-255',                   '2026-01-28 08:00:00','2026-01-28 08:00:00'),
(23,15,'keluar', 2,'2026-05-14','Penjualan ke marching band sekolah',                 '2026-05-14 09:00:00','2026-05-14 09:00:00');

-- ============================================================
-- LOGIN DEFAULT
--   Email    : admin@soundsphere.id
--   Password : password
-- ============================================================
