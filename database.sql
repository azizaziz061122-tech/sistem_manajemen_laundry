CREATE DATABASE IF NOT EXISTS db_laundry
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_laundry;

CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT
);

CREATE TABLE IF NOT EXISTS layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(80) NOT NULL,
    harga_per_kg DECIMAL(12,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(30) NOT NULL UNIQUE,
    pelanggan_id INT NOT NULL,
    layanan_id INT NOT NULL,
    berat DECIMAL(8,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    status ENUM('Menunggu','Diproses','Selesai','Diambil') DEFAULT 'Menunggu',
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id),
    FOREIGN KEY (layanan_id) REFERENCES layanan(id)
);

INSERT INTO layanan (nama_layanan, harga_per_kg)
SELECT 'Cuci Reguler', 7000
WHERE NOT EXISTS (SELECT 1 FROM layanan WHERE nama_layanan='Cuci Reguler');

INSERT INTO layanan (nama_layanan, harga_per_kg)
SELECT 'Cuci Express', 12000
WHERE NOT EXISTS (SELECT 1 FROM layanan WHERE nama_layanan='Cuci Express');

INSERT INTO layanan (nama_layanan, harga_per_kg)
SELECT 'Cuci + Setrika', 9000
WHERE NOT EXISTS (SELECT 1 FROM layanan WHERE nama_layanan='Cuci + Setrika');
