# Dosya Tabanlı Araba Galerisi · Hafta 14

Bu proje araçları MySQL kullanmadan `arabalar.json` dosyasından okur ve aynı dosyaya yazar. Uygulama PHP ile çalışır; veritabanı bağlantısı, kullanıcı hesabı veya gerçek şifre gerektirmez.

## Özellikler

- Örnek araçları `arabalar.json` içinden listeler.
- Marka, model ve ilan adına göre arama yapar.
- Araçları en yeni, fiyat artan veya fiyat azalan sırada gösterir.
- Formdan araç ekler ve listeden araç siler; değişiklikleri JSON dosyasına kaydeder.
- Form alanlarını denetler ve sayfaya basılan metinleri HTML için güvenli biçimde kaçırır.

## Kurulum

1. Proje klasörünü XAMPP içindeki `htdocs` klasörüne kopyalayın.
2. XAMPP Control Panel'den Apache'yi başlatın. MySQL gerekmez.
3. `http://localhost/galeri-hafta14/` adresini tarayıcıda açın.
4. Ekleme ve silme çalışmazsa `arabalar.json` dosyasının PHP tarafından yazılabilir olduğundan emin olun.

## Teslim kontrol listesi

- [x] Projenin gerekli PHP, CSS ve JSON dosyaları depoda bulunuyor.
- [x] Örnek araç kayıtları `arabalar.json` dosyasında bulunuyor.
- [x] Proje herhangi bir gerçek veritabanı şifresi veya hesap parolası içermiyor.
- [x] README kurulum adımlarını, proje özelliklerini ve eski MySQL dosyalarının arşiv konumunu açıklıyor.
- [ ] GitHub'a yükledikten sonra README'deki bağlantıları ve dosya listesini kontrol ettim.
- [ ] XAMPP'te vitrini açıp arama, sıralama, ekleme ve silmeyi denedim.

## Eski MySQL dosyaları

Önceki haftalardan kalan veritabanı bağlantısı, SQL, üyelik ve test dosyaları `arsiv/eski_mysql_surumu/` klasöründe saklanır. Hafta 14 uygulaması bu arşiv dosyalarını kullanmaz.

## Dosyalar

- `index.php`: vitrin, arama, sıralama, araç ekleme ve silme.
- `fonksiyonlar.php`: JSON okuma/yazma ve HTML güvenli çıktı yardımcıları.
- `arabalar.json`: örnek araçlar ve uygulamanın kayıt dosyası.
- `stil.css`: galeri görünümü.

## Güvenlik notu

Bu eğitim projesinde gerçek kullanıcı parolası veya veritabanı bilgisi yoktur. `arabalar.json` herkese açık örnek ilan verileri ve uygulamanın kayıtlarını tutar.
