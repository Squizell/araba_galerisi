-- Mevcut galeri_db veritabanına hafta 11 üye tablosunu ekler.
USE galeri_db;

CREATE TABLE IF NOT EXISTS uyeler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(100) COLLATE utf8mb4_bin NOT NULL UNIQUE,
    eposta VARCHAR(254) NOT NULL,
    sifre_hash VARCHAR(255) NOT NULL,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
