-- =====================================================
-- DATABASE: katalogku
-- Sistem Informasi Inventaris & E-Katalog Tekstil
-- DBMS    : MySQL / MariaDB
-- =====================================================

-- PERINGATAN: Jangan jalankan DROP DATABASE pada lingkungan produksi
-- yang telah berisi data aktif!
-- DROP DATABASE IF EXISTS katalogku;
-- CREATE DATABASE IF NOT EXISTS katalogku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE katalogku;

-- -----------------------------------------------------
-- 1. USERS (login.html)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id_user     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,              -- simpan hash (password_hash di PHP)
    role        ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 2. KATEGORI (Katun, Rayon, Linen)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 3. SUPPLIER (transaksi-form.html)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS supplier (
    id_supplier   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    telepon       VARCHAR(20),
    alamat        TEXT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 4. PRODUK (master kain; produk-form.html & katalog)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
    id_produk       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_kain       VARCHAR(30)  NOT NULL UNIQUE,
    nama_kain       VARCHAR(150) NOT NULL,
    id_kategori     INT UNSIGNED NOT NULL,
    warna           VARCHAR(80),
    lebar_cm        SMALLINT UNSIGNED,
    gramasi         SMALLINT UNSIGNED,
    harga_per_meter DECIMAL(12,2) NOT NULL,
    deskripsi       TEXT,
    foto            VARCHAR(255),
    tampil_katalog  TINYINT(1) NOT NULL DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 5. ROLL (stok gulungan kain; roll-list.html)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS roll (
    id_roll        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_roll      VARCHAR(30) NOT NULL UNIQUE,
    id_produk      INT UNSIGNED NOT NULL,
    lokasi_rak     VARCHAR(50),
    panjang_awal_m DECIMAL(8,2) NOT NULL DEFAULT 0,
    sisa_m         DECIMAL(8,2) NOT NULL DEFAULT 0,
    status         ENUM('tersedia','habis','rusak') NOT NULL DEFAULT 'tersedia',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_roll_produk FOREIGN KEY (id_produk)
        REFERENCES produk(id_produk) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_sisa CHECK (sisa_m >= 0)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 6. TRANSAKSI (barang masuk / keluar; transaksi-form.html)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_transaksi  VARCHAR(30) NOT NULL UNIQUE,      -- contoh: TRX-YYYYMMDD-001
    tipe          ENUM('masuk','keluar') NOT NULL,
    tanggal       DATETIME NOT NULL,
    id_roll       INT UNSIGNED NOT NULL,
    id_supplier   INT UNSIGNED NULL,                -- hanya untuk tipe 'masuk'
    id_user       INT UNSIGNED NOT NULL,
    panjang_m     DECIMAL(8,2) NOT NULL,
    keterangan    TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trx_roll     FOREIGN KEY (id_roll)     REFERENCES roll(id_roll)         ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_trx_supplier FOREIGN KEY (id_supplier) REFERENCES supplier(id_supplier) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_trx_user     FOREIGN KEY (id_user)     REFERENCES users(id_user)        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_panjang CHECK (panjang_m > 0)
) ENGINE=InnoDB;

CREATE INDEX IF NOT EXISTS idx_trx_tanggal ON transaksi(tanggal);
CREATE INDEX IF NOT EXISTS idx_roll_status ON roll(status);

-- =====================================================
-- TRIGGER: validasi & update stok otomatis
-- =====================================================
DELIMITER $$

DROP TRIGGER IF EXISTS trg_transaksi_before_insert$$
CREATE TRIGGER trg_transaksi_before_insert
BEFORE INSERT ON transaksi
FOR EACH ROW
BEGIN
    DECLARE v_sisa DECIMAL(8,2);
    SELECT sisa_m INTO v_sisa FROM roll WHERE id_roll = NEW.id_roll;

    IF NEW.tipe = 'keluar' AND NEW.panjang_m > v_sisa THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Panjang pemotongan melebihi sisa meter pada roll';
    END IF;

    IF NEW.tipe = 'masuk' AND NEW.id_supplier IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Supplier wajib diisi untuk barang masuk';
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_transaksi_after_insert$$
CREATE TRIGGER trg_transaksi_after_insert
AFTER INSERT ON transaksi
FOR EACH ROW
BEGIN
    UPDATE roll
    SET sisa_m = sisa_m + IF(NEW.tipe = 'masuk', NEW.panjang_m, -NEW.panjang_m),
        status = CASE
                    WHEN status = 'rusak' THEN 'rusak'
                    WHEN sisa_m <= 0      THEN 'habis'
                    ELSE 'tersedia'
                 END
    WHERE id_roll = NEW.id_roll;
END$$

DELIMITER ;

-- =====================================================
-- VIEW
-- =====================================================

-- E-Katalog: produk tampil + total stok
CREATE OR REPLACE VIEW v_katalog AS
SELECT p.id_produk, p.kode_kain, p.nama_kain, k.nama_kategori, p.warna,
       p.lebar_cm, p.gramasi, p.harga_per_meter, p.deskripsi, p.foto,
       COALESCE(SUM(CASE WHEN r.status = 'tersedia' THEN r.sisa_m END), 0) AS total_stok_m,
       CASE WHEN COALESCE(SUM(CASE WHEN r.status = 'tersedia' THEN r.sisa_m END), 0) > 0
            THEN 'Tersedia' ELSE 'Habis' END AS status_stok
FROM produk p
JOIN kategori k ON k.id_kategori = p.id_kategori
LEFT JOIN roll r ON r.id_produk = p.id_produk
WHERE p.tampil_katalog = 1
GROUP BY p.id_produk;

-- Daftar roll lengkap (roll-list.html)
CREATE OR REPLACE VIEW v_roll_detail AS
SELECT r.id_roll, r.kode_roll, r.id_produk, p.kode_kain, p.nama_kain, p.warna,
       r.lokasi_rak, r.panjang_awal_m, r.sisa_m, r.status
FROM roll r
JOIN produk p ON p.id_produk = r.id_produk;

-- Dashboard: roll butuh perhatian (habis / rusak / sisa <= 10 m)
CREATE OR REPLACE VIEW v_roll_perhatian AS
SELECT * FROM v_roll_detail
WHERE status IN ('habis','rusak') OR sisa_m <= 10;

-- Dashboard: ringkasan statistik (roll aktif = status tersedia)
CREATE OR REPLACE VIEW v_dashboard_stat AS
SELECT
    (SELECT COUNT(*) FROM produk)                                         AS total_produk,
    (SELECT COUNT(*) FROM roll WHERE status = 'tersedia')                 AS total_roll_aktif,
    (SELECT COUNT(*) FROM roll WHERE status IN ('habis','rusak'))         AS roll_kritis,
    (SELECT COUNT(*) FROM transaksi
      WHERE YEAR(tanggal) = YEAR(CURDATE())
        AND MONTH(tanggal) = MONTH(CURDATE()))                            AS transaksi_bulan_ini;

-- =====================================================
-- DATA CONTOH (Password di-hash dengan password_hash() PHP)
-- Password demo admin: admin123
-- Password demo staff: staff123
-- =====================================================
INSERT INTO users (nama, email, password, role) VALUES
('Admin Gudang', 'admin@katalogku.com', '$2y$10$wEkgK2JjPZkEa00c6d7E4.0wE18eYkHqU3Xq5s2v1B9mN0u9zLd6W', 'admin'),
('Staff Gudang', 'staff@katalogku.com', '$2y$10$tZmgG7UjOZlFa11d7e8F5.1xF29fZlIrV4Yr6t3w2C0nO1v0aMe7X', 'staff')
ON DUPLICATE KEY UPDATE nama=VALUES(nama);

INSERT INTO kategori (nama_kategori) VALUES ('Katun'), ('Rayon'), ('Linen')
ON DUPLICATE KEY UPDATE nama_kategori=VALUES(nama_kategori);

INSERT INTO supplier (nama_supplier) VALUES
('PT Dunia Sandang Abadi'),
('CV Makmur Tekstil Prima'),
('PT Surya Tekstil Mandiri');

INSERT INTO produk (kode_kain, nama_kain, id_kategori, warna, lebar_cm, gramasi, harga_per_meter, deskripsi, tampil_katalog) VALUES
('KTN-TYB-01', 'Katun Toyobo Fodu Premium', 1, 'Navy Blue',   150, 180, 35000, 'Serat rapat, adem & lembut', 1),
('RYN-VSC-05', 'Rayon Viscose Motif Bunga', 2, 'Hitam / Floral', 115, 120, 28500, 'Jatuh, sejuk & menyerap keringat', 1),
('LNN-RAM-02', 'Linen Rami Pure Import',    3, 'Putih Tulang', 140, 200, 42000, 'Tekstur serat alami mewah', 1),
('KTN-JPG-03', 'Katun Jepang Superfine Grade A', 1, 'Sage Green', 150, 160, 38000, 'Katun Jepang 100% serat alami halus, adem maksimal, warna awet tahan cuci.', 1)
ON DUPLICATE KEY UPDATE nama_kain=VALUES(nama_kain);

INSERT INTO roll (kode_roll, id_produk, lokasi_rak, panjang_awal_m, sisa_m, status) VALUES
('RLL-KTN-001', 1, 'A-01 (Rak Atas)',   100.00, 85.50, 'tersedia'),
('RLL-RYN-012', 2, 'B-03 (Rak Tengah)',  80.00,  0.00, 'habis'),
('RLL-LNN-005', 3, 'C-02 (Rak Bawah)',   60.00, 45.00, 'rusak')
ON DUPLICATE KEY UPDATE lokasi_rak=VALUES(lokasi_rak);
