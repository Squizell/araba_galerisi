<?php
declare(strict_types=1);
require_once __DIR__ . '/baglanti.php';
require_once __DIR__ . '/fonksiyonlar.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (isset($_SESSION['kullanici_adi'])) {
    header('Location: araba_ekle.php');
    exit;
}
$hata = '';
$kadiGirilen = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kadiGirilen = (string)($_POST['kullanici_adi'] ?? '');
    $sifre = (string)($_POST['sifre'] ?? '');
    $kadi = kullanici_adi_temizle($kadiGirilen);
    $stmt = $db->prepare('SELECT kullanici_adi, sifre_hash FROM uyeler WHERE kullanici_adi = ? LIMIT 1');
    $stmt->execute([$kadi]);
    $uye = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($uye && password_verify($sifre, $uye['sifre_hash'])) {
        session_regenerate_id(true);
        $_SESSION['kullanici_adi'] = $uye['kullanici_adi'];
        header('Location: araba_ekle.php');
        exit;
    }
    $hata = 'Kullanıcı adı veya şifre hatalı.';
}
?>
<!doctype html>
<html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Giriş yap</title><link rel="stylesheet" href="stil.css"></head>
<body class="kayit-sayfasi">
<header class="site-header"><a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a><nav><a href="index.php">Vitrin</a><a class="nav-cta" href="kayit.php">Üye Ol</a></nav></header>
<main class="kayit-wrap"><section class="kayit-tanitim"><p class="ust-etiket">GALERİ ÜYELİĞİ</p><h1>Tekrar<br><span>hoş geldin.</span></h1><p>Hesabına giriş yaparak devam et.</p></section>
<section class="kayit-kart"><p class="ust-etiket">HESABINA ERİŞ</p><h2>Giriş yap</h2>
<?php if ($hata !== ''): ?><div class="hata-kutusu" role="alert"><?= h($hata) ?></div><?php endif; ?>
<form method="post" action="giris.php"><label for="kullanici_adi">Kullanıcı adı</label><input id="kullanici_adi" name="kullanici_adi" autocomplete="username" value="<?= h($kadiGirilen) ?>" required>
<label for="sifre">Şifre</label><input id="sifre" type="password" name="sifre" autocomplete="current-password" required>
<button class="form-dugme" type="submit">Giriş yap <span>→</span></button></form>
<p class="durum-metin">Hesabın yok mu? <a href="kayit.php">Üye ol</a></p></section></main>
<footer class="site-footer"><span>Araba Galerisi</span><a href="index.php">Vitrine dön</a></footer>
</body></html>
