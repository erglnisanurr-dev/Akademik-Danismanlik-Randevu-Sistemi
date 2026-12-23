SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS danismanlik CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE danismanlik;

CREATE TABLE kullanicilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad_soyad VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  sifre VARCHAR(255) NOT NULL,
  rol ENUM('admin','hoca','ogrenci') NOT NULL DEFAULT 'ogrenci'
) ENGINE=InnoDB;

CREATE TABLE randevular (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ogrenci_id INT NOT NULL,
  hoca_id INT NOT NULL,
  tarih DATETIME NOT NULL,
  konu VARCHAR(200) NOT NULL,
  durum ENUM('beklemede','onaylandi','reddedildi','tamamlandi') NOT NULL DEFAULT 'beklemede',
  FOREIGN KEY (ogrenci_id) REFERENCES kullanicilar(id) ON DELETE CASCADE,
  FOREIGN KEY (hoca_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE gorusme_notlari (
  id INT AUTO_INCREMENT PRIMARY KEY,
  randevu_id INT NOT NULL,
  yazan_id INT NOT NULL,
  not_metni TEXT NOT NULL,
  olusturma TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (randevu_id) REFERENCES randevular(id) ON DELETE CASCADE,
  FOREIGN KEY (yazan_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo hesapları, hepsinin şifresi: Demo1234!
INSERT INTO kullanicilar (ad_soyad,email,sifre,rol) VALUES
('Sistem Yöneticisi','admin@ornek.com','$2y$12$0mULLlkcBsc5bRxpq.9EZ.dP6gAnOjpnn767fIbJBohF3wQxw5aOu','admin'),
('Dr. Ayşe Demir','hoca@ornek.com','$2y$12$0mULLlkcBsc5bRxpq.9EZ.dP6gAnOjpnn767fIbJBohF3wQxw5aOu','hoca'),
('Mehmet Kaya','ogrenci@ornek.com','$2y$12$0mULLlkcBsc5bRxpq.9EZ.dP6gAnOjpnn767fIbJBohF3wQxw5aOu','ogrenci');

-- Örnek randevular ve görüşme notları
INSERT INTO randevular (id,ogrenci_id,hoca_id,tarih,konu,durum) VALUES
(1,3,2,'2026-12-15 10:00:00','Ders seçimi danışmanlığı','tamamlandi'),
(2,3,2,'2027-01-12 14:00:00','Staj başvurusu hakkında görüşme','onaylandi'),
(3,3,2,'2027-01-19 11:30:00','Bitirme projesi konu seçimi','beklemede');
INSERT INTO gorusme_notlari (randevu_id,yazan_id,not_metni) VALUES
(1,2,'Bahar dönemi için seçmeli dersler konuşuldu. Veri tabanı dersi önerildi.'),
(2,2,'Öğrenci görüşmeye özgeçmişini getirecek.');
