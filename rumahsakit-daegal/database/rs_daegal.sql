-- ============================================================
-- FILE   : rs_daegal.sql
-- PROJECT: Web Sistem Informasi Rumah Sakit Daegal
-- AUTHOR : Kadek Daegal Agusta
-- CARA IMPORT:
--   mysql -u root -p < rs_daegal.sql
--   ATAU buka di phpMyAdmin → Import → pilih file ini
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Buat & pilih database
CREATE DATABASE IF NOT EXISTS rs_daegal
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE rs_daegal;

-- ============================================================
-- 1. tb_user — akun admin / petugas RS
-- ============================================================
DROP TABLE IF EXISTS tb_session;
DROP TABLE IF EXISTS tb_user;

CREATE TABLE tb_user (
    id         INT            AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100)   NOT NULL,
    email      VARCHAR(150)   NOT NULL UNIQUE,
    password   VARCHAR(255)   NOT NULL,
    role       ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 2. tb_session — sesi login aktif
-- ============================================================
CREATE TABLE tb_session (
    id         VARCHAR(128)   PRIMARY KEY,
    user_id    INT            NOT NULL,
    payload    TEXT           NOT NULL,
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES tb_user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 3. tb_guest — data tamu / pengunjung RS
-- ============================================================
DROP TABLE IF EXISTS tb_guest;

CREATE TABLE tb_guest (
    id         INT            AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100)   NOT NULL,
    nik        VARCHAR(16)    NOT NULL,
    no_hp      VARCHAR(15)    DEFAULT NULL,
    alamat     TEXT           DEFAULT NULL,
    keperluan  VARCHAR(255)   DEFAULT NULL,
    status     ENUM('masuk','keluar') NOT NULL DEFAULT 'masuk',
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 4. tb_kunjungan — kunjungan pasien ke poli
-- ============================================================
DROP TABLE IF EXISTS tb_kunjungan;

CREATE TABLE tb_kunjungan (
    id           INT           AUTO_INCREMENT PRIMARY KEY,
    nama_pasien  VARCHAR(100)  NOT NULL,
    no_rm        VARCHAR(20)   DEFAULT NULL,
    poli_tujuan  VARCHAR(100)  NOT NULL,
    keluhan      TEXT          DEFAULT NULL,
    no_antrian   INT           NOT NULL,
    tanggal      DATE          NOT NULL,
    status       ENUM('menunggu','dipanggil','selesai') NOT NULL DEFAULT 'menunggu',
    created_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DATA AWAL
-- ============================================================

-- Akun admin — password: admin123
-- Hash dibuat dengan: password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO tb_user (nama, email, password, role) VALUES
('Admin RS Daegal', 'admin@rsdaegal.com',
 '$2y$12$YK7J.7JFWAqPT3nLt3Q.suNH7Q4kH/lTmjV3pAJOm3xY1BmNHMlOu',
 'admin');

-- Akun petugas — password: petugas123
INSERT INTO tb_user (nama, email, password, role) VALUES
('Budi Santoso', 'petugas@rsdaegal.com',
 '$2y$12$YK7J.7JFWAqPT3nLt3Q.suNH7Q4kH/lTmjV3pAJOm3xY1BmNHMlOu',
 'petugas');

-- Contoh data tamu
INSERT INTO tb_guest (nama, nik, no_hp, alamat, keperluan, status) VALUES
('Wayan Sudarsana',  '5101011234567890', '081234567890', 'Jl. Kuta No. 1, Badung',    'Menjenguk pasien',       'masuk'),
('Made Suriantini',  '5101025678901234', '082345678901', 'Jl. Raya Denpasar No. 5',   'Administrasi rawat inap', 'masuk'),
('Ketut Agus Bawa',  '5171031111222233', '083456789012', 'Br. Tegallalang, Gianyar',  'Ambil hasil lab',        'keluar'),
('Ni Putu Ayu Sari', '5171044444555566', '084567890123', 'Jl. Sunset Road No. 22',   'Konsultasi dokter',      'masuk'),
('I Nyoman Wijaya',  '5102057777888899', '085678901234', 'Jl. Gatot Subroto No. 10', 'Menjenguk keluarga',     'keluar');

-- Contoh data kunjungan hari ini
INSERT INTO tb_kunjungan (nama_pasien, no_rm, poli_tujuan, keluhan, no_antrian, tanggal, status) VALUES
('I Made Dharma',      'RM-0001', 'Poli Umum',          'Demam dan batuk',          1, CURDATE(), 'selesai'),
('Ni Luh Ayu Putri',   'RM-0002', 'Poli Kandungan',     'Kontrol kehamilan',        1, CURDATE(), 'dipanggil'),
('Komang Adi Putra',   NULL,      'Poli Gigi',           'Sakit gigi geraham',       2, CURDATE(), 'menunggu'),
('Desak Putu Widiasih','RM-0045', 'Poli Penyakit Dalam','Tekanan darah tinggi',     1, CURDATE(), 'menunggu'),
('I Wayan Bagiarta',   NULL,      'Poli Umum',           'Pusing dan mual',          2, CURDATE(), 'menunggu');

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SELESAI
-- Login dengan:
--   Email   : admin@rsdaegal.com
--   Password: admin123
-- ============================================================
