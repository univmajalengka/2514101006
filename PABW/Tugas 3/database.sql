-- Script Database & Tabel Pendaftaran Siswa Baru
-- Perbaikan sesuai Guidelines dan Best Practices:
-- 1. Menambahkan CREATE DATABASE dan USE agar tidak muncul error "#1046 - No database selected"
-- 2. Menggunakan charset utf8mb4 (best practice modern) menggantikan latin1_swedish_ci
-- 3. Mengatur AUTO_INCREMENT=1 agar ID siswa baru dimulai dari 1 (bukan 13)

CREATE DATABASE IF NOT EXISTS `pendaftaran_siswa`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `pendaftaran_siswa`;

CREATE TABLE IF NOT EXISTS `calon_siswa` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(64) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `jenis_kelamin` VARCHAR(16) NOT NULL,
  `agama` VARCHAR(16) NOT NULL,
  `sekolah_asal` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;
