-- Membuat database coffee shop
CREATE DATABASE IF NOT EXISTS db_coffee;
USE db_coffee;

-- Membuat tabel testimoni
CREATE TABLE IF NOT EXISTS testimoni (
    ID int(11) NOT NULL AUTO_INCREMENT,
    Email varchar(255) NOT NULL,
    Pesan text NOT NULL,
    Foto varchar(255) DEFAULT NULL,
    Tanggal date NOT NULL,
    PRIMARY KEY (ID)
);

-- Membuat tabel transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id int(11) NOT NULL AUTO_INCREMENT,
    nama_pemesan varchar(255) NOT NULL,
    telp_pemesan varchar(20) NOT NULL,
    total_harga decimal(10,2) NOT NULL,
    tanggal datetime NOT NULL,
    PRIMARY KEY (id)
);

-- Membuat tabel transaksi_detail
CREATE TABLE IF NOT EXISTS transaksi_detail (
    id int(11) NOT NULL AUTO_INCREMENT,
    id_transaksi int(11) NOT NULL,
    id_menu int(11) NOT NULL,
    jumlah int(11) NOT NULL,
    harga_satuan decimal(10,2) NOT NULL,
    subtotal decimal(10,2) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id)
);

-- Insert data testimoni contoh
INSERT INTO testimoni (Email, Pesan, Foto, Tanggal) VALUES
('john@example.com', 'Kopi di sini sangat enak! Pelayanannya juga ramah.', NULL, '2024-01-10'),
('sarah@gmail.com', 'Tempat yang nyaman untuk nongkrong. Croissant-nya recommended!', NULL, '2024-01-11'),
('mike@yahoo.com', 'Americano terbaik di kota! Pasti akan kembali lagi.', NULL, '2024-01-12');