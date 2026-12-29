<?php
declare(strict_types=1);
require_once __DIR__ . '/fonksiyonlar.php';

$veriDosyasi = __DIR__ . '/arabalar.json';
$hata = '';
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['islem'] ?? '') === 'ekle') {
    $arabalar = arabalar_yukle($veriDosyasi);
    $marka = trim((string)($_POST['marka'] ?? ''));
    $model = trim((string)($_POST['model'] ?? ''));
    $aracAdi = trim((string)($_POST['arac_adi'] ?? ''));
    $yil = filter_var($_POST['model_yili'] ?? null, FILTER_VALIDATE_INT);
    $km = filter_var($_POST['kilometre'] ?? null, FILTER_VALIDATE_INT);
    $fiyat = filter_var($_POST['fiyat'] ?? null, FILTER_VALIDATE_FLOAT);
    $yakit = trim((string)($_POST['yakit_turu'] ?? ''));
    $vites = trim((string)($_POST['vites_turu'] ?? ''));

    if ($marka === '' || $model === '' || $aracAdi === '' || $yil === false || $km === false || $fiyat === false || $yil < 1900 || $yil > (int)date('Y') + 1 || $km < 0 || $fiyat <= 0 || $yakit === '' || $vites === '') {
        $hata = 'Lütfen tüm alanları geçerli bilgilerle doldurun.';
    } else {
        $yeniId = 1;
        foreach ($arabalar as $araba) {
            $yeniId = max($yeniId, (int)($araba['id'] ?? 0) + 1);
        }
        $arabalar[] = [
            'id' => $yeniId,
            'marka' => $marka,
            'model' => $model,
            'arac_adi' => $aracAdi,
            'model_yili' => $yil,
            'kilometre' => $km,
            'yakit_turu' => $yakit,
            'vites_turu' => $vites,
            'fiyat' => (float)$fiyat,
            'durum' => 'Satışta'
        ];
        if (arabalar_kaydet($veriDosyasi, $arabalar)) {
            header('Location: index.php?durum=eklendi');
            exit;
        }
        $hata = 'arabalar.json dosyasına yazılamadı. Klasör yazma iznini kontrol edin.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['islem'] ?? '') === 'sil') {
    $silId = (int)($_POST['id'] ?? 0);
    $arabalar = array_values(array_filter(
        arabalar_yukle($veriDosyasi),
        static fn(array $araba): bool => (int)($araba['id'] ?? 0) !== $silId
    ));
    if (arabalar_kaydet($veriDosyasi, $arabalar)) {
        header('Location: index.php?durum=silindi');
        exit;
    }
    $hata = 'Araç silinemedi; arabalar.json dosyasının yazılabilir olduğunu kontrol edin.';
}

if (($_GET['durum'] ?? '') === 'eklendi') $mesaj = 'Araç başarıyla eklendi.';
if (($_GET['durum'] ?? '') === 'silindi') $mesaj = 'Araç silindi.';

$arama = trim((string)($_GET['arama'] ?? ''));
$siralama = (string)($_GET['siralama'] ?? 'yeni');
if (!in_array($siralama, ['yeni', 'fiyat_artan', 'fiyat_azalan'], true)) $siralama = 'yeni';
$arabalar = arabalar_yukle($veriDosyasi);
if ($arama !== '') {
    $aranan = mb_strtolower($arama, 'UTF-8');
    $arabalar = array_values(array_filter($arabalar, static function (array $araba) use ($aranan): bool {
        $metin = mb_strtolower(($araba['marka'] ?? '') . ' ' . ($araba['model'] ?? '') . ' ' . ($araba['arac_adi'] ?? ''), 'UTF-8');
        return mb_strpos($metin, $aranan, 0, 'UTF-8') !== false;
    }));
}
if ($siralama === 'fiyat_artan') {
    usort($arabalar, static fn(array $a, array $b): int => ((float)$a['fiyat'] <=> (float)$b['fiyat']) ?: ((int)$a['id'] <=> (int)$b['id']));
} elseif ($siralama === 'fiyat_azalan') {
    usort($arabalar, static fn(array $a, array $b): int => ((float)$b['fiyat'] <=> (float)$a['fiyat']) ?: ((int)$a['id'] <=> (int)$b['id']));
} else {
    usort($arabalar, static fn(array $a, array $b): int => (int)$b['id'] <=> (int)$a['id']);
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dosya Tabanlı Araba Galerisi</title>
    <link rel="stylesheet" href="stil.css">
    <style>
        .page { max-width: 1180px; margin: 34px auto; padding: 0 20px; }
        .layout { display:grid; grid-template-columns: minmax(250px, 330px) 1fr; gap:22px; align-items:start; }
        .panel { background:#fff; border:1px solid #d8e1ec; border-radius:16px; padding:22px; }
        .panel h1,.panel h2 { margin-top:0; color:#193657; }
        label { display:block; margin:12px 0 5px; font-weight:600; }
        input,select { width:100%; box-sizing:border-box; border:1px solid #cbd7e5; border-radius:8px; padding:10px; font:inherit; }
        button,.button { display:inline-block; border:0; border-radius:8px; background:#193657; color:white; padding:10px 14px; font:inherit; cursor:pointer; text-decoration:none; }
        .full { width:100%; margin-top:14px; }
        .filters { display:flex; gap:10px; align-items:center; margin-bottom:16px; }
        .filters input { flex:1; }
        .filters select { width:180px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; min-width:700px; }
        th,td { padding:11px 9px; border-bottom:1px solid #e4eaf1; text-align:left; }
        th { color:#193657; background:#f2f6fa; }
        .notice { border-radius:9px; padding:12px; margin:0 0 15px; }
        .ok { color:#145b3d; background:#e8f7ef; }
        .error { color:#8a2424; background:#fff0f0; }
        .delete { background:#a52a2a; padding:7px 10px; }
        .muted { color:#64748b; }
        @media(max-width:850px) { .layout { grid-template-columns:1fr; } .filters { flex-wrap:wrap; } .filters input,.filters select { width:100%; } }
    </style>
</head>
<body>
<header class="site-header">
    <a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a>
    <nav><a class="nav-current" href="index.php">Vitrin</a></nav>
</header>
<main class="page">
    <h1>Dosya Tabanlı Araba Galerisi</h1>
    <p class="muted">Araç kayıtları MySQL yerine <code>arabalar.json</code> dosyasında tutulur.</p>
    <?php if ($mesaj !== ''): ?><p class="notice ok"><?= h($mesaj) ?></p><?php endif; ?>
    <?php if ($hata !== ''): ?><p class="notice error"><?= h($hata) ?></p><?php endif; ?>
    <div class="layout">
        <section class="panel">
            <h2>Yeni araç ekle</h2>
            <form method="post">
                <input type="hidden" name="islem" value="ekle">
                <label for="marka">Marka</label><input id="marka" name="marka" required>
                <label for="model">Model</label><input id="model" name="model" required>
                <label for="arac_adi">İlan adı</label><input id="arac_adi" name="arac_adi" required>
                <label for="model_yili">Model yılı</label><input id="model_yili" name="model_yili" type="number" min="1900" max="<?= (int)date('Y') + 1 ?>" required>
                <label for="kilometre">Kilometre</label><input id="kilometre" name="kilometre" type="number" min="0" required>
                <label for="yakit_turu">Yakıt türü</label><select id="yakit_turu" name="yakit_turu"><option>Benzin</option><option>Dizel</option><option>Hibrit</option><option>Elektrik</option><option>LPG</option></select>
                <label for="vites_turu">Vites türü</label><select id="vites_turu" name="vites_turu"><option>Otomatik</option><option>Manuel</option><option>Yarı Otomatik</option></select>
                <label for="fiyat">Fiyat (TL)</label><input id="fiyat" name="fiyat" type="number" min="1" step="0.01" required>
                <button class="full" type="submit">Aracı kaydet</button>
            </form>
        </section>
        <section class="panel">
            <h2>Galerideki araçlar (<?= count($arabalar) ?>)</h2>
            <form class="filters" method="get">
                <input name="arama" value="<?= h($arama) ?>" placeholder="Marka, model veya ilan adı ara">
                <select name="siralama" aria-label="Sıralama">
                    <option value="yeni" <?= $siralama === 'yeni' ? 'selected' : '' ?>>En yeni</option>
                    <option value="fiyat_artan" <?= $siralama === 'fiyat_artan' ? 'selected' : '' ?>>Fiyat artan</option>
                    <option value="fiyat_azalan" <?= $siralama === 'fiyat_azalan' ? 'selected' : '' ?>>Fiyat azalan</option>
                </select>
                <button type="submit">Uygula</button>
            </form>
            <div class="table-wrap"><table>
                <thead><tr><th>Marka / model</th><th>İlan</th><th>Yıl</th><th>KM</th><th>Yakıt / vites</th><th>Fiyat</th><th>İşlem</th></tr></thead>
                <tbody>
                <?php if ($arabalar === []): ?>
                    <tr><td colspan="7">Arama ölçütüne uygun araç bulunamadı.</td></tr>
                <?php else: foreach ($arabalar as $araba): ?>
                    <tr>
                        <td><?= h((string)$araba['marka']) ?> <?= h((string)$araba['model']) ?></td>
                        <td><?= h((string)$araba['arac_adi']) ?></td>
                        <td><?= (int)$araba['model_yili'] ?></td>
                        <td><?= number_format((int)$araba['kilometre'], 0, ',', '.') ?></td>
                        <td><?= h((string)$araba['yakit_turu']) ?> / <?= h((string)$araba['vites_turu']) ?></td>
                        <td><?= number_format((float)$araba['fiyat'], 0, ',', '.') ?> ₺</td>
                        <td><form method="post" onsubmit="return confirm('Bu aracı silmek istiyor musunuz?')"><input type="hidden" name="islem" value="sil"><input type="hidden" name="id" value="<?= (int)$araba['id'] ?>"><button class="delete" type="submit">Sil</button></form></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table></div>
        </section>
    </div>
</main>
</body>
</html>
