-- Buat database
CREATE DATABASE IF NOT EXISTS zahra;
USE zahra;

-- Tabel users (untuk login/register)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori (3 kategori dasar)
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  deskripsi TEXT DEFAULT NULL
);

-- Isi data kategori contoh
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Surat Masuk', 'Dokumen surat yang diterima oleh instansi'),
('Surat Keluar', 'Dokumen surat yang dikirim oleh instansi'),
('Arsip Penting', 'Dokumen penting yang perlu disimpan jangka panjang');

-- Tabel dokumen (upload PDF)
CREATE TABLE dokumen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_dokumen VARCHAR(255) NOT NULL,
  kategori_id INT NOT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT,
  file_path VARCHAR(255) NOT NULL,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
);

-- Contoh data dummy (opsional, boleh dihapus)
INSERT INTO dokumen (nama_dokumen, kategori_id, tanggal, keterangan, file_path) VALUES
('Surat Undangan Rapat', 1, CURDATE(), 'Undangan rapat mingguan', 'uploads/undangan_rapat.pdf'),
('Surat Balasan Instansi', 2, CURDATE(), 'Surat balasan dari instansi A', 'uploads/balasan.pdf'),
('Dokumen Arsip Lama', 3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Arsip lama tahun sebelumnya', 'uploads/arsip_lama.pdf');