CREATE DATABASE IF NOT EXISTS galeri_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE galeri_db;

CREATE TABLE IF NOT EXISTS araclar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marka VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    arac_adi VARCHAR(255) NOT NULL,
    model_yili SMALLINT UNSIGNED NOT NULL,
    kilometre INT UNSIGNED NOT NULL,
    yakit_turu VARCHAR(50) NOT NULL,
    vites_turu VARCHAR(50) NOT NULL,
    fiyat DECIMAL(12, 2) NOT NULL,
    durum VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS hasarlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    arac_id INT NOT NULL,
    aciklama VARCHAR(255) NOT NULL,
    hasar_tarihi DATE NOT NULL,
    INDEX idx_hasarlar_arac_tarihi (arac_id, hasar_tarihi),
    CONSTRAINT fk_hasarlar_arac
        FOREIGN KEY (arac_id) REFERENCES araclar (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mevcut veritabanına da güvenle eklenebilir.
CREATE TABLE IF NOT EXISTS uyeler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(100) COLLATE utf8mb4_bin NOT NULL UNIQUE,
    eposta VARCHAR(254) NOT NULL,
    sifre_hash VARCHAR(255) NOT NULL,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
