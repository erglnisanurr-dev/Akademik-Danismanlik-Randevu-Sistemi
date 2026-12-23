# Akademik Danışmanlık Randevu Sistemi
Öğrencilerin hocalardan görüşme saati aldığı, hocaların talepleri onaylayıp görüşme notu tuttuğu PHP (PDO) ve MySQL uygulaması.

## Özellikler
| Rol | Yapabildikleri |
|---|---|
| Öğrenci | Kayıt olur; randevu ekler, listeler, filtreler; bekleyen randevusunu günceller veya siler; notu okur |
| Hoca | Randevuyu onaylar veya reddeder; görüşme notu ekler, günceller, siler (boş kaydederek) |
| Admin | Kullanıcı ekler, listeler, günceller, siler; tüm randevuları görür ve siler |

**Tablolar:** `kullanicilar`, `randevular`, `gorusme_notlari`

**Güvenlik:** `password_hash()`, PDO prepared statements, `htmlspecialchars()`, CSRF belirteci, sunucu tarafı doğrulama, rol ve kayıt sahipliği kontrolü.

## Kurulum (XAMPP, PHP 8.0+)
1. Klasörü `htdocs/randevu-sistemi` içine kopyalayın, Apache ve MySQL'i başlatın.
2. `http://localhost/phpmyadmin` adresinde **İçe aktar** ile `database.sql` dosyasını yükleyin.
3. Veritabanı kullanıcınız farklıysa `ortak.php` dosyasının başını düzenleyin.
4. `http://localhost/randevu-sistemi/` adresini açın.

## Deneme hesapları (yalnızca yerel test için)
Şifre: `Demo1234!`
E-postalar: `admin@ornek.com`, `hoca@ornek.com`, `ogrenci@ornek.com`

## Ekran görüntüleri
![Giriş](ekran-giris.png)
![Öğrenci paneli](ekran-ogrenci.png)
![Hoca paneli](ekran-hoca.png)
![Admin paneli](ekran-admin.png)

## HTML önizleme
`giris.html`, `ogrenci.html`, `hoca.html` ve `admin.html` ekranların statik kopyalarıdır (`style.css` ile aynı klasörde açın). Çalışan uygulama `.php` dosyalarındadır.
