CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4;
USE perpustakaan;

CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  tahun YEAR NULL
) ENGINE=InnoDB;

CREATE TABLE anggota (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  buku_id INT NOT NULL,
  anggota_id INT NOT NULL,
  tgl_pinjam DATE NOT NULL,
  FOREIGN KEY (buku_id) REFERENCES buku(id),
  FOREIGN KEY (anggota_id) REFERENCES anggota(id)
) ENGINE=InnoDB;

INSERT INTO buku (judul, penulis, tahun) VALUES
('Laskar Pelangi', 'Andrea Hirata', 2005),
('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
('Filosofi Teras', 'Henry Manampiring', 2018);

INSERT INTO anggota (nama, email) VALUES
('Andi', 'andi@mail.com'),
('Budi', 'budi@mail.com');

INSERT INTO peminjaman (buku_id, anggota_id, tgl_pinjam) VALUES
(1, 1, '2026-11-01'),
(3, 1, '2026-11-15'),
(2, 2, '2026-11-20');
