CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    kategori VARCHAR(50),
    stok INT DEFAULT 0,
    status ENUM('Tersedia', 'Dipinjam') DEFAULT 'Tersedia'
);

INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, stok) VALUES
('Atomic Habits', 'James Clear', 'Gramedia', 2018, 'Self Improvement', 15),
('Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 'Technology', 5),
('The Psychology of Money', 'Morgan Housel', 'Bentang', 2020, 'Finance', 8);