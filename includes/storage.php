<?php

function veriOku(string $dosya): array
{
    if (!is_file($dosya) || !is_readable($dosya)) {
        throw new RuntimeException("Veri dosyası okunamadı.");
    }

    $icerik = file_get_contents($dosya);

    if ($icerik === false) {
        throw new RuntimeException("Veri okuma hatası.");
    }

    $veriler = json_decode($icerik, true);

    if (!str_starts_with(ltrim($icerik), '[') || !is_array($veriler) || !array_is_list($veriler)) {
        throw new RuntimeException("JSON veri dosyası geçersiz.");
    }

    return $veriler;
}

function veriYaz(string $dosya, array $veriler): void
{
    veriOku($dosya);

    $json = json_encode(
        array_values($veriler),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    $gecici = tempnam(dirname($dosya), 'gym_');

    if ($gecici === false) {
        throw new RuntimeException("Geçici dosya oluşturulamadı.");
    }

    try {
        if (file_put_contents($gecici, $json) !== strlen($json)) {
            throw new RuntimeException("Veri yazma hatası.");
        }

        if (!rename($gecici, $dosya)) {
            throw new RuntimeException("Dosya güncellenemedi.");
        }
    } finally {
        if (is_file($gecici)) {
            unlink($gecici);
        }
    }
}