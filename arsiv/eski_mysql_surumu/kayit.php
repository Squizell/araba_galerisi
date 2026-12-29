<?php
declare(strict_types=1);
require_once __DIR__ . '/fonksiyonlar.php';
require_once __DIR__ . '/baglanti.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$kadiGirilen = '';
$eposta = '';
$sifre = '';
$hatalar = [];
$basarili = false;
$puan = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kadiGirilen = (string)($_POST['kullanici_adi'] ?? '');
    $eposta = trim((string)($_POST['eposta'] ?? ''));
    $sifre = (string)($_POST['sifre'] ?? '');
    $puan = sifre_puani($sifre);
    $hatalar = kayit_hatalari($kadiGirilen, $eposta, $sifre);
    $temizKadi = kullanici_adi_temizle($kadiGirilen);
    if (mb_strlen($temizKadi, 'UTF-8') > 100) {
        $hatalar[] = 'Kullanıcı adı en fazla 100 karakter olabilir.';
    } elseif ($temizKadi !== '' && kullanici_adi_alinmis_mi($db, $temizKadi)) {
        $hatalar[] = 'Kullanıcı adı alınmış.';
    }
    if ($hatalar === []) {
        try {
            $stmt = $db->prepare('INSERT INTO uyeler (kullanici_adi, eposta, sifre_hash) VALUES (?, ?, ?)');
            $stmt->execute([$temizKadi, $eposta, password_hash($sifre, PASSWORD_DEFAULT)]);
            $basarili = true;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            $hatalar[] = 'Kullanıcı adı alınmış.';
        }
    }
}

$kadi = kullanici_adi_temizle($kadiGirilen);
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galerimize Katıl</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body class="kayit-sayfasi">
    <header class="site-header">
        <a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a>
        <nav>
            <a href="index.php">Vitrin</a><a href="testler.php">Testler</a>
            <?php if (isset($_SESSION['kullanici_adi'])): ?>
                <a href="araba_ekle.php">Merhaba, <?= h((string)$_SESSION['kullanici_adi']) ?></a>
                <a class="nav-cta" href="cikis.php">Çıkış yap</a>
            <?php else: ?>
                <a href="giris.php">Giriş yap</a><a class="nav-cta" href="kayit.php">Üye Ol</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="kayit-wrap">
        <section class="kayit-tanitim">
            <p class="ust-etiket">GALERİ AİLESİNE KATIL</p>
            <h1>Yeni favori aracın<br><span>bir tık uzağında.</span></h1>
            <p>Üye ol, galerideki araçları keşfet ve yeni ilanlardan haberdar ol.</p>
            <a class="geri-link" href="index.php">← Araç galerisine dön</a>
        </section>
        <section class="kayit-kart" aria-labelledby="form-baslik">
            <?php if ($basarili): ?>
                <div class="basari-isaret">✓</div>
                <p class="ust-etiket">KAYIT BAŞARILI</p>
                <h2 id="form-baslik">Hoş geldin, <?= h($kadi) ?>!</h2>
                <p class="durum-metin">Galeri haberlerini <strong><?= h(eposta_maskele($eposta)) ?></strong> adresine göndereceğiz.</p>
                <a class="form-dugme link-dugme" href="index.php">Galeriyi gez</a>
            <?php else: ?>
                <p class="ust-etiket">HESABINI OLUŞTUR</p>
                <h2 id="form-baslik">Aramıza katıl</h2>
                <p class="form-alt-baslik">Bilgilerini girerek ücretsiz üye ol.</p>
                <?php if ($hatalar): ?>
                    <div class="hata-kutusu" role="alert">
                        <strong>Kayıt tamamlanamadı:</strong>
                        <ul><?php foreach ($hatalar as $hata): ?><li><?= h($hata) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="kayit.php" novalidate>
                    <label for="kullanici_adi">Kullanıcı adı</label>
                    <input id="kullanici_adi" name="kullanici_adi" type="text" autocomplete="username" placeholder="Örn. ayse34" value="<?= h($kadiGirilen) ?>" required>
                    <small>Baş ve sondaki boşluklar temizlenir, harfler küçültülür.</small>

                    <label for="eposta">E-posta adresi</label>
                    <input id="eposta" name="eposta" type="email" autocomplete="email" placeholder="ornek@mail.com" value="<?= h($eposta) ?>" required>

                    <label for="sifre">Şifre</label>
                    <input id="sifre" name="sifre" type="password" autocomplete="new-password" placeholder="Güçlü bir şifre belirle" required>
                    <div class="puan-baslik"><span>Şifre gücü</span><strong id="seviye" class="seviye <?= $puan <= 2 ? 'zayif' : ($puan <= 4 ? 'orta' : 'guclu') ?>"><?= h(sifre_seviyesi($puan)) ?></strong></div>
                    <div class="puan-cubuk"><span id="cubuk" style="width: <?= $puan * 20 ?>%"></span></div>
                    <small class="sifre-ipucu">8+ karakter · büyük/küçük harf · rakam · özel karakter</small>
                    <button class="form-dugme" type="submit">Üyeliği tamamla <span>→</span></button>
                </form>
            <?php endif; ?>
        </section>
    </main>
    <footer class="site-footer"><span>Araba Galerisi</span><span>Güvenli ve keyifli yolculuklar.</span></footer>
<script>
const sifreAlani = document.querySelector('#sifre');
if (sifreAlani) {
    sifreAlani.addEventListener('input', () => {
        const sifre = sifreAlani.value;
        const kosullar = [Array.from(sifre).length >= 8, /\p{Lu}/u.test(sifre), /\p{Ll}/u.test(sifre), /\p{N}/u.test(sifre), /[^\p{L}\p{N}\s]/u.test(sifre)];
        const puan = kosullar.filter(Boolean).length;
        const seviye = puan <= 2 ? 'Zayıf' : (puan <= 4 ? 'Orta' : 'Güçlü');
        const etiket = document.querySelector('#seviye');
        etiket.textContent = seviye;
        etiket.className = 'seviye ' + (puan <= 2 ? 'zayif' : (puan <= 4 ? 'orta' : 'guclu'));
        document.querySelector('#cubuk').style.width = (puan * 20) + '%';
    });
}
</script>
</body>
</html>
