# Araba Galerisi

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
- `fonksiyonlar.php`: Kullanıcı adı, e-posta ve şifre işlemleri.
- `stil.css`: Galeri ve kayıt ekranlarının stilleri.
- `galeri_db.sql`: `araclar` ve `hasarlar` tabloları.

Kayıt formu bu ödev kapsamında bilgileri doğrular ve karşılama mesajını gösterir; üyelikleri veritabanına kaydetmez.

## GitHub teslimi

Bu klasörü GitHub deponuza yükleyip depo bağlantısını ders sayfasına gönderin. Depo: **(GitHub depo bağlantınızı buraya ekleyin.)**
