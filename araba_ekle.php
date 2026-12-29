<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['kullanici_adi'])) {
    header('Location: giris.php');
    exit;
}
require_once __DIR__ . '/fonksiyonlar.php';
$kadi = (string)$_SESSION['kullanici_adi'];
?>
<!doctype html>
<html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Korumalı galeri sayfası</title><link rel="stylesheet" href="stil.css"></head>
<body>
<header class="site-header"><a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a><nav><a href="index.php">Vitrin</a><a href="cikis.php">Çıkış yap</a></nav></header>
<main class="table-box" style="max-width:850px;margin:30px auto"><h1>Merhaba <?= h($kadi) ?></h1><p>Bu sayfa yalnızca giriş yapmış üyeler tarafından görüntülenebilir.</p></main>
</body></html>
