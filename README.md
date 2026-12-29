# Araba Galerisi

## Hafta 12 · Giriş, koruma ve testler

- `giris.php` kullanıcı adı ve şifreyle giriş yapar. `cikis.php` oturumu kapatır.
- Menü, ziyaretçi ve giriş yapmış üyeye farklı bağlantılar gösterir.
- `araba_ekle.php` oturum açmamış kişiyi giriş sayfasına yönlendirir. Giriş yapan üyeye “Merhaba” mesajı gösterir.
- `testler.php` proje fonksiyonlarının her birini en az iki örnekle kontrol eder. Kullanıcı adı sorgusu geçici bir SQLite tablosunda sınanır ve galeri verilerini değiştirmez.
- Testleri görmek için tabloları içe aktardıktan sonra `http://localhost/Araba-Galerisi-Odev/testler.php` adresini açın.

## Hafta 11 · Arama ve sıralama

- Vitrinde marka, model ve ilan adıyla arama yapılabilir. Üç sıralama seçeneği en yeni, fiyat artan ve fiyat azalandır.
- `kabarcik_sirala()` araçları fiyatlarına göre sıralar. Eşit fiyatlarda ID kullanılır.
- Vitrindeki karşılaştırma bağlantısı aynı araçları `usort()` ile de sıralar ve iki sonucu yan yana gösterir.
- Kayıt formu kullanıcı adını temizleyip `uyeler` tablosunda arar. Ad alınmışsa uyarı verir. Başarılı kayıtta şifre özetlenerek saklanır.

### Mevcut kurulumda güncelleme

phpMyAdmin'de `hafta11_guncelleme.sql` dosyasını içe aktarın. Bu dosya mevcut `galeri_db` içine `uyeler` tablosunu ekler. Ardından proje dosyalarını güncelleyin. Yeni kurulumda `galeri_db.sql` gerekli tabloları oluşturur.

Kullanıcı adı kontrolünü görmek için kayıt formunda güçlü bir şifreyle bir ad kaydedin. Aynı adı tekrar gönderdiğinizde uyarı çıkar. Sıralamayı görmek için vitrin bağlantısından karşılaştırma sayfasını açın.

PHP ve MySQL ile hazırlanmış araç galerisi yönetim uygulaması. Mevcut araç ekleme, arama, listeleme, silme ve hasar kaydı özelliklerine üyelik formu ve şifre gücü ölçeri eklendi.

## Kurulum (XAMPP)

1. Proje dosyalarını `C:\xampp\htdocs\Araba-Galerisi-Odev\` içine kopyalayın (bu klasör yoksa oluşturun).
2. XAMPP Control Panel'den **Apache** ve **MySQL** servislerini başlatın.
3. `http://localhost/phpmyadmin` sayfasını açın. **İçe aktar** bölümünden `galeri_db.sql` dosyasını seçip çalıştırın.
4. `baglanti.php` içindeki veritabanı bilgilerini kendi ortamınıza göre ayarlayın. XAMPP varsayılanları `localhost`, `root`, boş şifre ve `galeri_db` şeklindedir.
5. Galeri için `http://localhost/Araba-Galerisi-Odev/`, kayıt formu için `http://localhost/Araba-Galerisi-Odev/kayit.php` adresini açın.

## Kayıt formu ve şifre ölçer

- `kullanici_adi_temizle()` baştaki ve sondaki boşlukları temizler, kullanıcı adını küçük harfe çevirir.
- `eposta_gecerli_mi()` adresi PHP'nin `FILTER_VALIDATE_EMAIL` filtresiyle denetler.
- `sifre_puani($s)` uzunluk (en az 8), büyük harf, küçük harf, rakam ve özel karakter ölçütlerinin her biri için bir puan verir.
- 0–2 puan **Zayıf**, 3–4 puan **Orta**, 5 puan **Güçlü** olarak gösterilir. Kayıt için beş ölçütün tümü karşılanmalıdır.
- `eposta_maskele()` karşılama mesajında e-postanın yalnızca ilk iki harfini ve alan adını gösterir (örnek: `ay***@ornek.com`).
- Denetimler sunucuda PHP ile yapılır; şifre hata durumunda forma geri yazılmaz.

## Ekran görüntüleri

Bu dört deneme, uygulama tarayıcıda çalışırken kaydedildi:

### 1. Boş alanlarla gönderim

![Boş alanlarda doğrulama uyarıları](screenshots/01-bos-form-ve-hatalar.png)

### 2. Geçersiz e-posta

![Geçersiz e-posta uyarısı](screenshots/02-gecersiz-eposta.png)

### 3. Zayıf şifre

![Zayıf şifre uyarısı](screenshots/03-zayif-sifre.png)

### 4. Başarılı kayıt

![Başarılı kayıt ve maskeli e-posta](screenshots/04-basarili-kayit.png)

## Dosyalar

- `index.php`: Araç ekleme, listeleme, arama ve silme ekranı.
- `hasar_ekle.php`: Seçilen araç için hasar kaydı ekleme ve görüntüleme.
- `kayit.php`: Kayıt formu, sunucu tarafı doğrulama ve karşılama mesajı.
- `giris.php`, `cikis.php`, `araba_ekle.php`: Oturum açma, kapatma ve korumalı karşılama sayfası.
- `testler.php`: Fonksiyonların iki veya daha fazla örnekle kontrolü.
- `siralama_karsilastir.php`: Kabarcık sıralama ve `usort()` sonuçlarını gösterir.
- `fonksiyonlar.php`: Kullanıcı adı, e-posta ve şifre işlemleri.
- `stil.css`: Galeri ve kayıt ekranlarının stilleri.
- `galeri_db.sql`: `araclar` ve `hasarlar` tabloları.

Hafta 11 ile kayıt formu üyelikleri `uyeler` tablosuna kaydeder.

## GitHub teslimi

[Araba Galerisi deposu](https://github.com/Squizell/araba_galerisi)

## Hafta 12 test ekran görüntüsü

Testler `testler.php` üzerinden çalıştırılabilir; son çalıştırmada 22/22 test başarılı oldu.

![22/22 test başarılı](screenshots/05-testler-22-22.png)

