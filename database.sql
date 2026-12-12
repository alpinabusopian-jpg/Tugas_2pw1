CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit INT(4) NOT NULL,
    edisi VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit, edisi, stok) VALUES
('Algoritma dan Pemrograman', 'Rinaldi Munir', 'Informatika Bandung', 2021, 'Edisi Revisi', 12),
('Basis Data', 'Fathansyah', 'Informatika Bandung', 2020, 'Edisi 3', 8),
('Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 'Edisi 1', 5),
('Rekayasa Perangkat Lunak', 'Roger S. Pressman', 'Andi Offset', 2019, 'Edisi 8', 10);
