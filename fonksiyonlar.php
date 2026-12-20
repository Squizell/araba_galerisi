<?php
declare(strict_types=1);

function kullanici_adi_temizle(string $kadi): string
{
    return mb_strtolower(trim($kadi), 'UTF-8');
}

function eposta_gecerli_mi(string $eposta): bool
{
    return filter_var(trim($eposta), FILTER_VALIDATE_EMAIL) !== false;
}

function sifre_puani(string $s): int
{
    $puan = 0;
    if (mb_strlen($s, 'UTF-8') >= 8) $puan++;
    if (preg_match('/\p{Lu}/u', $s)) $puan++;
    if (preg_match('/\p{Ll}/u', $s)) $puan++;
    if (preg_match('/\p{N}/u', $s)) $puan++;
    if (preg_match('/[^\p{L}\p{N}\s]/u', $s)) $puan++;
    return $puan;
}

function sifre_seviyesi(int $puan): string
{
    if ($puan <= 2) return 'Zayıf';
    if ($puan <= 4) return 'Orta';
    return 'Güçlü';
}

function sifre_guclu_mu(string $s): bool
{
    return sifre_puani($s) === 5;
}

function eposta_maskele(string $eposta): string
{
    $at = strpos($eposta, '@');
    if ($at === false) return 'Geçersiz';

    $kullanici = substr($eposta, 0, $at);
    $alan = substr($eposta, $at);
    $gorunen = mb_substr($kullanici, 0, 2, 'UTF-8');
    $yildiz = max(3, mb_strlen($kullanici, 'UTF-8') - mb_strlen($gorunen, 'UTF-8'));
    return $gorunen . str_repeat('*', $yildiz) . $alan;
}

function kayit_hatalari(string $kadi, string $eposta, string $sifre): array
{
    $hatalar = [];
    if (kullanici_adi_temizle($kadi) === '') {
        $hatalar[] = 'Kullanıcı adı boş bırakılamaz.';
    }
    if (!eposta_gecerli_mi($eposta)) {
        $hatalar[] = 'Geçerli bir e-posta adresi yazın.';
    }
    if (!sifre_guclu_mu($sifre)) {
        $hatalar[] = 'Şifre en az 8 karakter olmalı ve büyük harf, küçük harf, rakam ve özel karakter içermeli.';
    }
    return $hatalar;
}

function h(string $deger): string
{
    return htmlspecialchars($deger, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Fiyatlar eşitse ID ile tutarlı bir sıra oluşturur.
function arac_fiyat_karsilastir(array $a, array $b): int
{
    return ((float)$a['fiyat'] <=> (float)$b['fiyat'])
        ?: ((int)$a['id'] <=> (int)$b['id']);
}

function kabarcik_sirala(array $araclar): array
{
    for ($i = 0, $n = count($araclar); $i < $n - 1; $i++) {
        $degisti = false;
        for ($j = 0; $j < $n - 1 - $i; $j++) {
            if (arac_fiyat_karsilastir($araclar[$j], $araclar[$j + 1]) > 0) {
                [$araclar[$j], $araclar[$j + 1]] = [$araclar[$j + 1], $araclar[$j]];
                $degisti = true;
            }
        }
        if (!$degisti) break;
    }
    return $araclar;
}

function kullanici_adi_alinmis_mi(PDO $db, string $kadi): bool
{
    $stmt = $db->prepare('SELECT 1 FROM uyeler WHERE kullanici_adi = ? LIMIT 1');
    $stmt->execute([kullanici_adi_temizle($kadi)]);
    return $stmt->fetchColumn() !== false;
}
