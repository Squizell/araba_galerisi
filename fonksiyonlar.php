<?php
declare(strict_types=1);

function arabalar_yukle(string $dosya): array
{
    if (!is_file($dosya)) {
        return [];
    }

    $icerik = file_get_contents($dosya);
    if ($icerik === false || trim($icerik) === '') {
        return [];
    }

    $arabalar = json_decode($icerik, true);
    return is_array($arabalar) ? $arabalar : [];
}

function arabalar_kaydet(string $dosya, array $arabalar): bool
{
    $json = json_encode($arabalar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents($dosya, $json . PHP_EOL, LOCK_EX) !== false;
}

function h(string $deger): string
{
    return htmlspecialchars($deger, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
