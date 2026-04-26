-- ===================================================
-- SISTEM AKADEMIK SEDERHANA - DATABASE SCHEMA
-- Laravel 12 + MySQL
-- ===================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS akademik;
USE akademik;

-- ===================================================
-- TABLE: users (for authentication)
-- ===================================================
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================================
-- TABLE: jurusan
-- Deskripsi: Menyimpan data departemen/jurusan
-- ===================================================
CREATE TABLE IF NOT EXISTS jurusan (
  id_jurusan BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama_jurusan VARCHAR(100) UNIQUE NOT NULL,
  akreditasi VARCHAR(10) NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_nama_jurusan (nama_jurusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================================
-- TABLE: mahasiswa
-- Deskripsi: Menyimpan data mahasiswa
-- Relasi: Belongs To Jurusan (many to one)
-- ===================================================
CREATE TABLE IF NOT EXISTS mahasiswa (
  id_mahasiswa BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nim VARCHAR(20) UNIQUE NOT NULL,
  nama VARCHAR(100) NOT NULL,
  id_jurusan BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_nim (nim),
  INDEX idx_nama (nama),
  INDEX idx_id_jurusan (id_jurusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================================
-- TABLE: matakuliah
-- Deskripsi: Menyimpan data mata kuliah
-- Relasi: Belongs To Jurusan (many to one)
-- ===================================================
CREATE TABLE IF NOT EXISTS matakuliah (
  id_matakuliah BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama_matakuliah VARCHAR(100) NOT NULL,
  sks INT NOT NULL CHECK (sks >= 1 AND sks <= 6),
  id_jurusan BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_nama_matakuliah (nama_matakuliah),
  INDEX idx_sks (sks),
  INDEX idx_id_jurusan (id_jurusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================================
-- Sample Data - Jurusan
-- ===================================================
INSERT INTO jurusan (nama_jurusan, akreditasi) VALUES
('Teknik Informatika', 'A'),
('Teknik Elektro', 'A'),
('Teknik Mesin', 'B'),
('Teknik Sipil', 'A'),
('Teknologi Industri', 'B');

-- ===================================================
-- Sample Data - Users (for testing)
-- ===================================================
INSERT INTO users (name, email, password, created_at, updated_at) VALUES
('Admin User', 'admin@example.com', '$2y$12$26tOZT8lJVz3MZQ6OZYF.OLDJZQv/0r6nJLLK0CMJvOQLOy5c6X5a', NOW(), NOW()),
('Test User', 'test@example.com', '$2y$12$26tOZT8lJVz3MZQ6OZYF.OLDJZQv/0r6nJLLK0CMJvOQLOy5c6X5a', NOW(), NOW());

-- Password: 'password' hashed with bcrypt

-- ===================================================
-- Sample Data - Mahasiswa
-- ===================================================
INSERT INTO mahasiswa (nim, nama, id_jurusan) VALUES
('23552011067', 'Muhammad Alphin', 1),
('23552011068', 'Siti Nurhaliza', 1),
('23552011069', 'Ahmad Rizki', 2),
('23552011070', 'Eka Putri', 2),
('23552011071', 'Dedi Gunawan', 3),
('23552011072', 'Rini Handayani', 4),
('23552011073', 'Budi Santoso', 1),
('23552011074', 'Windi Pratama', 5);

-- ===================================================
-- Sample Data - Matakuliah
-- ===================================================
INSERT INTO matakuliah (nama_matakuliah, sks, id_jurusan) VALUES
-- Teknik Informatika (id_jurusan = 1)
('Pemrograman Web 1', 3, 1),
('Pemrograman Web 2', 3, 1),
('Database Design', 3, 1),
('Algoritma dan Struktur Data', 3, 1),

-- Teknik Elektro (id_jurusan = 2)
('Elektronika Digital', 3, 2),
('Sistem Daya', 4, 2),

-- Teknik Mesin (id_jurusan = 3)
('Mekanika Teknik', 3, 3),
('Termodinamika', 3, 3),

-- Teknik Sipil (id_jurusan = 4)
('Struktur Bangunan', 3, 4),
('Rekayasa Lalu Lintas', 3, 4),

-- Teknologi Industri (id_jurusan = 5)
('Optimasi Produksi', 3, 5),
('Manajemen Operasi', 3, 5);

-- ===================================================
-- VIEWS - Useful Queries
-- ===================================================

-- View: Mahasiswa dengan Jurusan
CREATE OR REPLACE VIEW v_mahasiswa_jurusan AS
SELECT 
  m.id_mahasiswa,
  m.nim,
  m.nama AS nama_mahasiswa,
  j.id_jurusan,
  j.nama_jurusan,
  j.akreditasi
FROM mahasiswa m
INNER JOIN jurusan j ON m.id_jurusan = j.id_jurusan
ORDER BY m.nim;

-- View: Matakuliah dengan Jurusan
CREATE OR REPLACE VIEW v_matakuliah_jurusan AS
SELECT 
  mk.id_matakuliah,
  mk.nama_matakuliah,
  mk.sks,
  j.id_jurusan,
  j.nama_jurusan
FROM matakuliah mk
INNER JOIN jurusan j ON mk.id_jurusan = j.id_jurusan
ORDER BY mk.nama_matakuliah;

-- View: Statistik Jurusan
CREATE OR REPLACE VIEW v_statistik_jurusan AS
SELECT 
  j.id_jurusan,
  j.nama_jurusan,
  COUNT(DISTINCT m.id_mahasiswa) AS total_mahasiswa,
  COUNT(DISTINCT mk.id_matakuliah) AS total_matakuliah
FROM jurusan j
LEFT JOIN mahasiswa m ON j.id_jurusan = m.id_jurusan
LEFT JOIN matakuliah mk ON j.id_jurusan = mk.id_jurusan
GROUP BY j.id_jurusan, j.nama_jurusan;

-- ===================================================
-- END OF SQL SCRIPT
-- ===================================================

-- Query untuk testing:
-- SELECT * FROM v_mahasiswa_jurusan;
-- SELECT * FROM v_matakuliah_jurusan;
-- SELECT * FROM v_statistik_jurusan;
