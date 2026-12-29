# Dosya Tabanlı Araba Galerisi · Hafta 14

Bu proje araçları MySQL kullanmadan `arabalar.json` dosyasından okur ve aynı dosyaya yazar. PHP, XAMPP ve Apache ile çalışır; MySQL gerekmez.

## Özellikler

- Örnek araçları JSON dosyasından listeler.
- Marka, model ve ilan adına göre arar.
- En yeni, artan fiyat veya azalan fiyat sıralaması sunar.
- Araç ekler ve siler; değişiklikleri `arabalar.json` dosyasına kaydeder.

## Kurulum

1. Klasörü XAMPP `htdocs` içine kopyalayın.
2. XAMPP Control Panel'den Apache'yi başlatın.
3. `http://localhost/galeri-hafta14/` adresini açın.

## Teslim kontrol listesi

- [x] PHP, CSS, örnek JSON ve README depoda bulunuyor.
- [x] GitHub deposundaki dosya listesini ve README'yi kontrol ettim.
- XAMPP kontrolü bu ortamda yapılamadı: yerel Apache sayfasına erişilemedi. Arama, sıralama, ekleme ve silmeyi XAMPP'te ayrıca deneyin.

### XAMPP kontrol adımları

1. Aramada `Toyota` yazıp sonuçları görün.
2. Üç sıralama seçeneğini deneyin.
3. Bir deneme aracı ekleyin ve listede belirdiğini doğrulayın.
4. Deneme aracını silin ve `arabalar.json` içinde kalmadığını kontrol edin.

## Eski MySQL dosyaları

Hafta 10–12 sürümü, SQL dosyaları ve ekran görüntüleri `arsiv/eski_mysql_surumu/` içindedir.

## Dosyalar

- `index.php`: vitrin, arama, sıralama, ekleme ve silme.
- `fonksiyonlar.php`: JSON ve güvenli çıktı yardımcıları.
- `arabalar.json`: örnek ilanlar ve kayıtlar.
- `stil.css`: sayfa tasarımı.
