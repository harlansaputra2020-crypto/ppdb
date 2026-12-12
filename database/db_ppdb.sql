-- Database PPDB (sesuai jobsheet) + tabel login
CREATE DATABASE IF NOT EXISTS db_ppdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_ppdb;

-- Tabel utama sesuai jobsheet
DROP TABLE IF EXISTS pendaftaran;
CREATE TABLE pendaftaran (
  id             INT NOT NULL AUTO_INCREMENT,
  nama_lengkap   VARCHAR(100) NOT NULL,
  nisn           VARCHAR(10)  NOT NULL,
  tempat_lahir   VARCHAR(50)  NOT NULL,
  tanggal_lahir  DATE NOT NULL,
  jenis_kelamin  VARCHAR(20)  NOT NULL,
  alamat         TEXT NOT NULL,
  asal_sekolah   VARCHAR(100) NOT NULL,
  no_hp          VARCHAR(15)  NOT NULL,
  jurusan        VARCHAR(10)  NOT NULL,
  tanggal_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_nisn (nisn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun login pendaftar (login memakai NISN + password)
DROP TABLE IF EXISTS akun_pendaftar;
CREATE TABLE akun_pendaftar (
  id         INT NOT NULL AUTO_INCREMENT,
  nama       VARCHAR(100) NOT NULL,
  nisn       VARCHAR(10)  NOT NULL,
  password   VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_akun_nisn (nisn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun admin
DROP TABLE IF EXISTS admin;
CREATE TABLE admin (
  id       INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(50)  NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama     VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin default: username = admin | password = admin123 (segera ganti setelah ujian/produksi)
INSERT INTO admin (username, password, nama) VALUES ('admin', '$2y$10$GP69bBvQ/rHVBr0.Vw3uw.5KKwDuHW2wpKVBna3kIcsFpTewLnO3W', 'Administrator PPDB');
