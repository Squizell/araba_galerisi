<?php
declare(strict_types=1);
require_once __DIR__ . '/baglanti.php';
require_once __DIR__ . '/fonksiyonlar.php';

$araclar = $db->query('SELECT id, arac_adi, fiyat FROM araclar ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
$kabarcik = kabarcik_sirala($araclar);
$hazir = $araclar;
usort($hazir, 'arac_fiyat_karsilastir');
$ayni = $kabarcik === $hazir;
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sıralama karşılaştırması</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <header class="site-header">
        <a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a>
        <nav><a href="index.php">Vitrine dön</a></nav>
    </header>
    <main class="table-box" style="margin:20px auto; max-width:850px">
        <h1>Fiyata göre sıralama karşılaştırması</h1>
        <p>Aynı araç listesi önce kabarcık sıralama, sonra PHP'nin usort fonksiyonu ile artan fiyata göre sıralanır. Eşit fiyatlarda küçük ID önce gelir.</p>
        <p><strong><?= $ayni ? 'Sonuçlar aynı.' : 'Sonuçlar farklı.' ?></strong></p>
        <?php if (!$araclar): ?>
            <p>Karşılaştırmak için önce vitrine araç ekleyin.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Sıra</th><th>Kabarcık sıralama</th><th>usort</th></tr></thead>
                <tbody>
                <?php foreach ($kabarcik as $i => $arac): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <?php foreach ([$arac, $hazir[$i]] as $sonuc): ?>
                            <td><?= h($sonuc['arac_adi']) ?> · <?= number_format((float)$sonuc['fiyat'], 2, ',', '.') ?> ₺</td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
