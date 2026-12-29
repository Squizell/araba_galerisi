<?php
include 'baglanti.php';

$aracId = filter_input(INPUT_GET, 'arac_id', FILTER_VALIDATE_INT);
if ($aracId === false || $aracId === null || $aracId < 1) {
    http_response_code(400);
    exit('Geçerli bir araç seçilmedi.');
}

$stmt = $db->prepare("SELECT id, marka, model, arac_adi FROM araclar WHERE id = ?");
$stmt->execute([$aracId]);
$arac = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$arac) {
    http_response_code(404);
    exit('Araç bulunamadı.');
}

$aciklama = '';
$hasarTarihi = date('Y-m-d');
$hata = '';

if (isset($_POST['hasar_ekle'])) {
    $gonderilenAciklama = $_POST['aciklama'] ?? '';
    $gonderilenTarih = $_POST['hasar_tarihi'] ?? '';
    $aciklama = is_string($gonderilenAciklama) ? trim($gonderilenAciklama) : '';
    $hasarTarihi = is_string($gonderilenTarih) ? trim($gonderilenTarih) : '';

    $tarihParcalari = explode('-', $hasarTarihi);
    $gecerliTarih = count($tarihParcalari) === 3
        && preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasarTarihi)
        && checkdate((int)$tarihParcalari[1], (int)$tarihParcalari[2], (int)$tarihParcalari[0]);

    if ($aciklama === '' || !preg_match('/^.{1,255}$/us', $aciklama)) {
        $hata = 'Hasar açıklaması boş olamaz ve en fazla 255 karakter olabilir.';
    } elseif (!$gecerliTarih) {
        $hata = 'Geçerli bir hasar tarihi girin.';
    } else {
        $stmt = $db->prepare("INSERT INTO hasarlar (arac_id, aciklama, hasar_tarihi) VALUES (?, ?, ?)");
        $stmt->execute([$aracId, $aciklama, $hasarTarihi]);

        header("Location: hasar_ekle.php?arac_id=" . $aracId . "&durum=eklendi");
        exit();
    }
}

$stmt = $db->prepare("SELECT aciklama, hasar_tarihi FROM hasarlar WHERE arac_id = ? ORDER BY hasar_tarihi DESC, id DESC");
$stmt->execute([$aracId]);
$hasarlar = $stmt->fetchAll(PDO::FETCH_ASSOC);

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasar Kaydı - <?= h($arac['arac_adi']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; color: #333; }
        h1, h2 { color: #1a252f; }
        .container { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
        .box { background: #fff; padding: 20px; border: 1px solid #ccc; border-radius: 6px; flex: 1; min-width: 280px; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 13px; }
        input, textarea { width: 100%; padding: 9px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font: inherit; }
        textarea { min-height: 110px; resize: vertical; }
        button { width: 100%; margin-top: 15px; padding: 10px 15px; border: 0; border-radius: 4px; background: #28a745; color: #fff; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; vertical-align: top; }
        th { background: #e9ecef; }
        .uyari { padding: 10px; margin-top: 15px; border-radius: 4px; background: #f8d7da; color: #721c24; }
        .basarili { padding: 10px; margin-top: 15px; border-radius: 4px; background: #d4edda; color: #155724; }
    </style>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <p><a href="index.php">&larr; Araç listesine dön</a></p>
    <h1>Hasar Kaydı</h1>
    <p>
        <strong><?= h($arac['arac_adi']) ?></strong>
        (<?= h($arac['marka']) ?> <?= h($arac['model']) ?>, Araç #<?= (int)$arac['id'] ?>)
    </p>

    <?php if (isset($_GET['durum']) && $_GET['durum'] === 'eklendi'): ?>
        <div class="basarili">Hasar kaydı başarıyla eklendi.</div>
    <?php endif; ?>
    <?php if ($hata !== ''): ?>
        <div class="uyari"><?= h($hata) ?></div>
    <?php endif; ?>

    <div class="container">
        <section class="box">
            <h2>Yeni Hasar Ekle</h2>
            <form method="POST" action="hasar_ekle.php?arac_id=<?= (int)$arac['id'] ?>">
                <label for="aciklama">Hasar Açıklaması</label>
                <textarea id="aciklama" name="aciklama" maxlength="255" required><?= h($aciklama) ?></textarea>

                <label for="hasar_tarihi">Hasar Tarihi</label>
                <input id="hasar_tarihi" type="date" name="hasar_tarihi" value="<?= h($hasarTarihi) ?>" required>

                <button type="submit" name="hasar_ekle">Hasar Kaydını Kaydet</button>
            </form>
        </section>

        <section class="box">
            <h2>Bu Araca Ait Hasarlar (<?= count($hasarlar) ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th>Açıklama</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($hasarlar): ?>
                        <?php foreach ($hasarlar as $hasar): ?>
                            <tr>
                                <td><?= h($hasar['hasar_tarihi']) ?></td>
                                <td><?= nl2br(h($hasar['aciklama'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2">Bu araç için henüz hasar kaydı yok.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
