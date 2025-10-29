
-- Membuat database 
CREATE DATABASE IF NOT EXISTS listriklsp;
USE listriklsp;

-- Tabel Level
CREATE TABLE IF NOT EXISTS level (
    id_level INT PRIMARY KEY,
    nama_level VARCHAR(50)
);

-- Tabel User
CREATE TABLE IF NOT EXISTS user (
    id_user INT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    id_level INT,
    FOREIGN KEY (id_level) REFERENCES level(id_level)
);

-- Tabel Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT PRIMARY KEY,
    nama VARCHAR(100),
    alamat TEXT,
    daya INT
);

-- Tabel Penggunaan
CREATE TABLE IF NOT EXISTS penggunaan (
    id_penggunaan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    bulan VARCHAR(10),
    tahun INT,
    meter_awal INT,
    meter_akhir INT,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

-- Tabel Tagihan
CREATE TABLE IF NOT EXISTS tagihan (
    id_tagihan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    bulan VARCHAR(10),
    tahun INT,
    jumlah_tagihan INT,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

-- View Penggunaan
DROP VIEW IF EXISTS view_penggunaan;
CREATE VIEW view_penggunaan AS
SELECT p.nama, pg.bulan, pg.tahun, pg.meter_awal, pg.meter_akhir
FROM pelanggan p JOIN penggunaan pg ON p.id_pelanggan = pg.id_pelanggan;

-- Stored Procedure pelanggan daya 900
DROP PROCEDURE IF EXISTS pelanggan_daya_900;
DELIMITER //
CREATE PROCEDURE pelanggan_daya_900()
BEGIN
    SELECT * FROM pelanggan WHERE daya = 900;
END //
DELIMITER ;

-- Function untuk total pemakaian pelanggan
DROP FUNCTION IF EXISTS total_pemakaian;
DELIMITER //
CREATE FUNCTION total_pemakaian(id INT) RETURNS INT
BEGIN
    DECLARE total INT;
    SELECT SUM(meter_akhir - meter_awal) INTO total
    FROM penggunaan WHERE id_pelanggan = id;
    RETURN total;
END //
DELIMITER ;

-- Trigger untuk input tagihan otomatis
DROP TRIGGER IF EXISTS after_insert_penggunaan;
DELIMITER //
CREATE TRIGGER after_insert_penggunaan
AFTER INSERT ON penggunaan
FOR EACH ROW
BEGIN
    INSERT INTO tagihan (id_pelanggan, bulan, tahun, jumlah_tagihan)
    VALUES (NEW.id_pelanggan, NEW.bulan, NEW.tahun, 
    (NEW.meter_akhir - NEW.meter_awal) * 1352);
END //
DELIMITER ;
-- Tambahkan data tarif untuk testing COMMIT
CREATE TABLE IF NOT EXISTS tarif (
    id_tarif INT PRIMARY KEY AUTO_INCREMENT,
    daya INT,
    harga_per_kwh INT
);

START TRANSACTION;
INSERT INTO tarif (daya, harga_per_kwh) VALUES (900, 1500);
COMMIT;

--ROLLBACK: hapus 1 data pelanggan
START TRANSACTION;
DELETE FROM pelanggan WHERE id_pelanggan = 1;
ROLLBACK;

CREATE INDEX idx_penggunaan_pelanggan ON penggunaan(id_pelanggan);
CREATE INDEX idx_tagihan_pelanggan ON tagihan(id_pelanggan);