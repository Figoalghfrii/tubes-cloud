-- Membuat database, tabel, dan data awal.
-- GANTI nama, NIM, dan username di bagian bawah sebelum dijalankan.

CREATE DATABASE tubes_cloud CHARACTER SET utf8mb4;
USE tubes_cloud;

CREATE TABLE anggota (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  nama     VARCHAR(100) NOT NULL,
  nim      VARCHAR(20)  NOT NULL,
  peran    VARCHAR(100) NOT NULL,
  username VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NULL          -- diisi lewat alat/atur_password.php
);

CREATE TABLE sesi_login (
  tiket          CHAR(64) PRIMARY KEY,
  anggota_id     INT NOT NULL,
  berlaku_sampai DATETIME NOT NULL,
  FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);

CREATE TABLE buku_tamu (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nama   VARCHAR(100) NOT NULL,
  isi    VARCHAR(255) NOT NULL,
  server INT NOT NULL,
  waktu  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO anggota (nama, nim, peran, username) VALUES
('Nama Anggota 1', 'NIM 1', 'Anggota', 'anggota1'),
('Nama Anggota 2', 'NIM 2', 'Anggota', 'anggota2'),
('Nama Anggota 3', 'NIM 3', 'Anggota', 'anggota3'),
('Nama Anggota 4', 'NIM 4', 'Anggota', 'anggota4'),
('Nama Anggota 5', 'NIM 5', 'Anggota', 'anggota5'),
('Nama Anggota 6', 'NIM 6', 'Anggota', 'anggota6');
