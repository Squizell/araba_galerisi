<?php
declare(strict_types=1);
require_once __DIR__ . '/fonksiyonlar.php';
if (PHP_SAPI !== 'cli' && session_status() !== PHP_SESSION_ACTIVE) session_start();

$sonuclar = [];
$dene = static function (string $ad, callable $kontrol) use (&$sonuclar): void {
    try {
        if (!$kontrol()) throw new RuntimeException('Beklenen sonuç alınmadı.');
        $sonuclar[] = ['ad' => $ad, 'ok' => true];
    } catch (Throwable $e) {
        $sonuclar[] = ['ad' => $ad, 'ok' => false, 'hata' => $e->getMessage()];
    }
};

$dene('kullanici_adi_temizle boşlukları siler', static fn() => kullanici_adi_temizle('  AYSE34  ') === 'ayse34');
$dene('kullanici_adi_temizle Türkçe harfleri küçültür', static fn() => kullanici_adi_temizle(' IŞIK ') === 'işik');
$dene('eposta_gecerli_mi geçerli adresi kabul eder', static fn() => eposta_gecerli_mi('ayse@ornek.com'));
$dene('eposta_gecerli_mi hatalı adresi reddeder', static fn() => !eposta_gecerli_mi('ayse@'));
$dene('sifre_puani beş ölçütü sayar', static fn() => sifre_puani('Gizli2026!') === 5);
$dene('sifre_puani uzunluk ve küçük harf için iki puan verir', static fn() => sifre_puani('abcdefgh') === 2);
$dene('sifre_seviyesi düşük puanı Zayıf gösterir', static fn() => sifre_seviyesi(2) === 'Zayıf');
$dene('sifre_seviyesi orta puanı Orta gösterir', static fn() => sifre_seviyesi(4) === 'Orta');
$dene('sifre_guclu_mu beş puanı kabul eder', static fn() => sifre_guclu_mu('Gizli2026!'));
$dene('sifre_guclu_mu eksik ölçütü reddeder', static fn() => !sifre_guclu_mu('gizli2026'));
$dene('eposta_maskele uzun kullanıcı adını gizler', static fn() => eposta_maskele('ayse@example.com') === 'ay***@example.com');
$dene('eposta_maskele kısa kullanıcı adını gizler', static fn() => eposta_maskele('a@example.com') === 'a***@example.com');
$dene('kayit_hatalari geçerli kayıtta boş döner', static fn() => kayit_hatalari('ayse34', 'ayse@ornek.com', 'Gizli2026!') === []);
$dene('kayit_hatalari üç hatalı alanı bildirir', static fn() => count(kayit_hatalari(' ', 'yanlis', 'kisa')) === 3);
$dene('h metni korur', static fn() => h('Merhaba') === 'Merhaba');
$dene('h HTML karakterlerini kaçırır', static fn() => h('<b>') === '&lt;b&gt;');
$dene('arac_fiyat_karsilastir ucuz aracı öne alır', static fn() => arac_fiyat_karsilastir(['id'=>1,'fiyat'=>10], ['id'=>2,'fiyat'=>20]) < 0);
$dene('arac_fiyat_karsilastir eşit fiyatı ID ile ayırır', static fn() => arac_fiyat_karsilastir(['id'=>1,'fiyat'=>10], ['id'=>2,'fiyat'=>10]) < 0);
$dene('kabarcik_sirala fiyatları artan dizer', static fn() => array_column(kabarcik_sirala([
    ['id'=>3,'fiyat'=>30], ['id'=>1,'fiyat'=>10], ['id'=>2,'fiyat'=>20],
]), 'fiyat') === [10, 20, 30]);
$dene('kabarcik_sirala eşit fiyatlarda ID kullanır', static fn() => array_column(kabarcik_sirala([
    ['id'=>3,'fiyat'=>10], ['id'=>1,'fiyat'=>10],
]), 'id') === [1, 3]);

$probe = 'test_' . bin2hex(random_bytes(6));
$testDb = new PDO('sqlite::memory:');
$testDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$testDb->exec('CREATE TABLE uyeler (kullanici_adi TEXT UNIQUE NOT NULL)');
try {
    $dene('kullanici_adi_alinmis_mi yeni adı boş bulur', static fn() => !kullanici_adi_alinmis_mi($testDb, $probe));
    $stmt = $testDb->prepare('INSERT INTO uyeler (kullanici_adi) VALUES (?)');
    $stmt->execute([$probe]);
    $dene('kullanici_adi_alinmis_mi kayıtlı adı bulur', static fn() => kullanici_adi_alinmis_mi($testDb, strtoupper($probe)));
} catch (Throwable $e) {
    $dene('kullanici_adi_alinmis_mi yeni adı boş bulur', static fn() => throw $e);
    $dene('kullanici_adi_alinmis_mi kayıtlı adı bulur', static fn() => throw $e);
}

$basariliSayisi = count(array_filter($sonuclar, static fn($s) => $s['ok']));
?>
<!doctype html>
<html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Proje testleri</title><link rel="stylesheet" href="stil.css">
<style>.test-listesi{max-width:920px;margin:20px auto;padding:24px;background:#fff;border:1px solid #dce4ed;border-radius:14px}.test-listesi ul{list-style:none;padding:0}.test-listesi li{padding:9px 0;border-bottom:1px solid #edf1f5}.test-ok{color:#18834f;font-weight:800}.test-hata{color:#b3261e;font-weight:800}</style></head>
<body><header class="site-header"><a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a><nav><a href="index.php">Vitrin</a><?php if (isset($_SESSION['kullanici_adi'])): ?><a href="araba_ekle.php">Merhaba, <?= h((string)$_SESSION['kullanici_adi']) ?></a><a href="cikis.php">Çıkış yap</a><?php else: ?><a href="giris.php">Giriş yap</a><?php endif; ?></nav></header>
<main class="test-listesi"><h1>Fonksiyon testleri</h1><p><strong><?= $basariliSayisi ?>/<?= count($sonuclar) ?> test başarılı</strong></p><ul>
<?php foreach ($sonuclar as $sonuc): ?><li><span class="<?= $sonuc['ok'] ? 'test-ok' : 'test-hata' ?>"><?= $sonuc['ok'] ? '✓' : '✗' ?></span> <?= h($sonuc['ad']) ?><?php if (!$sonuc['ok']): ?> — <?= h($sonuc['hata'] ?? 'Test başarısız') ?><?php endif; ?></li><?php endforeach; ?>
</ul></main></body></html>
