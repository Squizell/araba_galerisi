<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
include 'baglanti.php';
require_once 'fonksiyonlar.php';

// --- ARAÇ EKLEME İŞLEMİ ---
if (isset($_POST['arac_ekle'])) {
    $marka = trim($_POST['marka']);
    $model = trim($_POST['model']);
    $arac_adi = trim($_POST['arac_adi']);
    $model_yili = (int)$_POST['model_yili'];
    $kilometre = (int)$_POST['kilometre'];
    $yakit_turu = trim($_POST['yakit_turu']);
    $vites_turu = trim($_POST['vites_turu']);
    $fiyat = (float)$_POST['fiyat'];
    $durum = trim($_POST['durum']);

    $sql = "INSERT INTO araclar (marka, model, arac_adi, model_yili, kilometre, yakit_turu, vites_turu, fiyat, durum) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$marka, $model, $arac_adi, $model_yili, $kilometre, $yakit_turu, $vites_turu, $fiyat, $durum]);
    
    header("Location: index.php?durum=eklendi");
    exit();
}

// --- ARAÇ SİLME İŞLEMİ ---
if (isset($_GET['sil'])) {
    $sil_id = (int)$_GET['sil'];
    $stmt = $db->prepare("DELETE FROM araclar WHERE id = ?");
    $stmt->execute([$sil_id]);
    
    header("Location: index.php?durum=silindi");
    exit();
}

// --- ARAÇ ARAMA / FİLTRELEME ---
$arama = isset($_GET['arama']) ? trim($_GET['arama']) : '';
$siralama = $_GET['siralama'] ?? 'yeni';
if (!in_array($siralama, ['yeni', 'fiyat_artan', 'fiyat_azalan'], true)) $siralama = 'yeni';
if ($arama !== '') {
    $stmt = $db->prepare("SELECT * FROM araclar WHERE arac_adi LIKE ? OR marka LIKE ? OR model LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$arama%", "%$arama%", "%$arama%"]);
    $araclar = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $araclar = $db->query("SELECT * FROM araclar ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}
if ($siralama === 'fiyat_artan') {
    $araclar = kabarcik_sirala($araclar);
} elseif ($siralama === 'fiyat_azalan') {
    $araclar = array_reverse(kabarcik_sirala($araclar));
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araba Galerisi Stok ve İlan Yönetimi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; color: #333; }
        h1, h2, h3 { color: #1a252f; }
        .container { display: flex; gap: 20px; margin-top: 20px; }
        .form-box { background: #fff; padding: 20px; border-radius: 6px; border: 1px solid #ccc; flex: 1; max-width: 350px; }
        .table-box { background: #fff; padding: 20px; border-radius: 6px; border: 1px solid #ccc; flex: 2; }
        label { font-weight: bold; font-size: 13px; display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 15px; margin-top: 15px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #218838; }
        .search-box { background: #fff; padding: 15px; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 20px; }
        .search-form { display: flex; gap: 10px; }
        .search-form input { margin-top: 0; }
        .search-form button { margin-top: 0; width: auto; background-color: #007bff; }
        .search-form button:hover { background-color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #e9ecef; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-sil { color: #dc3545; text-decoration: none; font-weight: bold; }
        .btn-sil:hover { text-decoration: underline; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-satista { background-color: #d4edda; color: #155724; }
        .badge-satildi { background-color: #f8d7da; color: #721c24; }
    </style>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <header class="site-header">
        <a class="site-mark" href="index.php">🚘 <span>Araba Galerisi</span></a>
        <nav>
            <a class="nav-current" href="index.php">Vitrin</a>
            <a href="testler.php">Testler</a>
            <?php if (isset($_SESSION['kullanici_adi'])): ?>
                <a href="araba_ekle.php">Merhaba, <?= h((string)$_SESSION['kullanici_adi']) ?></a>
                <a class="nav-cta" href="cikis.php">Çıkış yap</a>
            <?php else: ?>
                <a href="giris.php">Giriş yap</a><a class="nav-cta" href="kayit.php">Üye Ol</a>
            <?php endif; ?>
        </nav>
    </header>

    <h1>Araba Galerisi Yönetim Paneli</h1>

    <!-- 1. ARAÇ ARAMA -->
    <div class="search-box">
        <h3>🔍 Araç Ara</h3>
        <form method="GET" class="search-form">
            <input type="text" name="arama" placeholder="Marka, model veya araç adı yazın..." value="<?= htmlspecialchars($arama) ?>">
            <select name="siralama" aria-label="Araçları sırala" style="width:auto; margin-top:0">
                <option value="yeni" <?= $siralama === 'yeni' ? 'selected' : '' ?>>En yeni</option>
                <option value="fiyat_artan" <?= $siralama === 'fiyat_artan' ? 'selected' : '' ?>>Fiyat artan</option>
                <option value="fiyat_azalan" <?= $siralama === 'fiyat_azalan' ? 'selected' : '' ?>>Fiyat azalan</option>
            </select>
            <button type="submit">Ara</button>
            <?php if($arama !== ''): ?>
                <a href="index.php"><button type="button" style="background-color:#6c757d;">Temizle</button></a>
            <?php endif; ?>
        </form>
        <p><a href="siralama_karsilastir.php">Kabarcık sıralama ve usort sonuçlarını karşılaştır</a></p>
    </div>

    <div class="container">
        <!-- 2. ARAÇ EKLEME FORMU -->
        <div class="form-box">
            <h3>➕ Yeni Araç Ekle</h3>
            <form method="POST">
                <label>Marka:</label>
                <input type="text" name="marka" placeholder="Örn: BMW" required>

                <label>Model:</label>
                <input type="text" name="model" placeholder="Örn: 320i" required>

                <label>Araç Adı / İlan Başlığı:</label>
                <input type="text" name="arac_adi" placeholder="Örn: BMW 320i Sport Line" required>

                <label>Model Yılı:</label>
                <input type="number" name="model_yili" placeholder="2020" required>

                <label>Kilometre (KM):</label>
                <input type="number" name="kilometre" placeholder="50000" required>

                <label>Yakıt Türü:</label>
                <select name="yakit_turu">
                    <option value="Benzin">Benzin</option>
                    <option value="Dizel">Dizel</option>
                    <option value="LPG">LPG</option>
                    <option value="Hibrit">Hibrit</option>
                    <option value="Elektrik">Elektrik</option>
                </select>

                <label>Vites Türü:</label>
                <select name="vites_turu">
                    <option value="Manuel">Manuel</option>
                    <option value="Otomatik">Otomatik</option>
                    <option value="Yarı Otomatik">Yarı Otomatik</option>
                </select>

                <label>Fiyat (TL):</label>
                <input type="number" step="0.01" name="fiyat" placeholder="1250000" required>

                <label>Durum:</label>
                <select name="durum">
                    <option value="Satışta">Satışta</option>
                    <option value="Satıldı">Satıldı</option>
                    <option value="Kiralık">Kiralık</option>
                </select>

                <button type="submit" name="arac_ekle">Aracı Kaydet</button>
            </form>
        </div>

        <!-- 3. ARAÇ LİSTESİ -->
        <div class="table-box">
            <h3>📋 Galerideki Araçlar Listesi (Toplam: <?= count($araclar) ?>)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Marka / Model</th>
                        <th>Araç Adı</th>
                        <th>Yıl</th>
                        <th>KM</th>
                        <th>Yakıt / Vites</th>
                        <th>Fiyat</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($araclar) > 0): ?>
                        <?php foreach ($araclar as $arac): ?>
                            <tr>
                                <td><?= $arac['id'] ?></td>
                                <td><?= htmlspecialchars($arac['marka']) ?> <?= htmlspecialchars($arac['model']) ?></td>
                                <td><strong><?= htmlspecialchars($arac['arac_adi']) ?></strong></td>
                                <td><?= $arac['model_yili'] ?></td>
                                <td><?= number_format($arac['kilometre'], 0, ',', '.') ?> km</td>
                                <td><?= htmlspecialchars($arac['yakit_turu']) ?> / <?= htmlspecialchars($arac['vites_turu']) ?></td>
                                <td><strong><?= number_format($arac['fiyat'], 2, ',', '.') ?> ₺</strong></td>
                                <td>
                                    <span class="badge <?= $arac['durum'] == 'Satışta' ? 'badge-satista' : 'badge-satildi' ?>">
                                        <?= htmlspecialchars($arac['durum']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="hasar_ekle.php?arac_id=<?= (int)$arac['id'] ?>">Hasar Kaydı</a>
                                    &nbsp;|&nbsp;
                                    <a href="index.php?sil=<?= $arac['id'] ?>" class="btn-sil" onclick="return confirm('Bu aracı silmek istediğinize emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Kayıtlı araç bulunamadı.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
