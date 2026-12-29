# Dosya Tabanlı Araba Galerisi · Hafta 14

Araç ilanları MySQL yerine arabalar.json dosyasında saklanır. Proje PHP ile XAMPP/Apache üzerinde çalışır.

## Özellikler

- Araçları JSON dosyasından listeler.
- Marka, model ve ilan adına göre arama yapar.
- En yeni, fiyat artan ve fiyat azalan seçenekleri sunar.
- Araç ekleme ve silme işlemlerini JSON dosyasına kaydeder.

## Kurulum

1. Proje klasörünü XAMPP içindeki htdocs klasörüne kopyalayın.
2. XAMPP Control Panel'den Apache'yi başlatın.
3. Klasör adı araba-galerisi ise http://localhost/araba-galerisi/ adresini açın.

## Teslim kontrol listesi

- [x] PHP kaynakları, CSS, örnek arabalar.json ve README depoda bulunuyor.
- [x] Hafta 10–12 çalışmaları ve ekran görüntüleri arsiv/eski_mysql_surumu/ ve screenshots/ içinde bulunuyor.
- [x] XAMPP'te sayfa açılıyor; Toyota araması ve fiyat artan/azalan sıralaması denendi.
- [ ] Araç ekleme ve silme işlemleri ayrıca denenmeli.

## Dosyalar

- index.php: vitrin, arama, sıralama, ekleme ve silme.
- fonksiyonlar.php: JSON işlemleri ve yardımcı fonksiyonlar.
- arabalar.json: örnek araç ilanları.
- stil.css: sayfa tasarımı.
- arsiv/eski_mysql_surumu/: önceki haftaların MySQL tabanlı sürümü.
