CREATE DATABASE IF NOT EXISTS db_uap_simlab;
USE db_uap_simlab;
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(50) UNIQUE,
  email VARCHAR(100),
  password VARCHAR(255)
);
CREATE TABLE IF NOT EXISTS peminjaman (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_alat VARCHAR(20),
  nama_alat VARCHAR(100),
  kategori VARCHAR(50),
  jumlah INT,
  kondisi VARCHAR(30),
  perlengkapan VARCHAR(150),
  tanggal_pinjam DATE,
  jam_pinjam TIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO peminjaman (kode_alat,nama_alat,kategori,jumlah,kondisi,perlengkapan,tanggal_pinjam,jam_pinjam) VALUES
('LAB-PRJ-01','Proyektor Epson','Proyektor',1,'Baik','Kabel Power, Tas/Case','2026-12-10','09:00:00'),
('LAB-RTR-02','Router Mikrotik','Jaringan',2,'Perlu Kalibrasi','Manual Book','2026-12-11','13:30:00');
