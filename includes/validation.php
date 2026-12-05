<?php

function ilanDogrula(array $veri): array
{
    $hatalar = [];

    $sehir = trim($veri["sehir"] ?? "");
    $ilce = trim($veri["ilce"] ?? "");
    $salon = trim($veri["salon"] ?? "");
    $tarih = $veri["tarih"] ?? "";
    $saat = $veri["saat"] ?? "";
    $bolge = $veri["bolge"] ?? "";

    $bolgeler = [
        "Göğüs",
        "Sırt",
        "Bacak",
        "Kalça",
        "Omuz",
        "Kol",
        "Karın",
        "Full Body",
        "Kardiyo"
    ];

    if ($sehir === "") {
        $hatalar[] = "Şehir seçmelisiniz.";
    }

    if ($ilce === "") {
        $hatalar[] = "İlçe seçmelisiniz.";
    }

    if ($salon === "") {
        $hatalar[] = "Spor salonu seçmelisiniz.";
    }

    $gecerliTarih = DateTime::createFromFormat(
        "!Y-m-d", $tarih
    );

    if (!$gecerliTarih ||
        $gecerliTarih->format("Y-m-d") !== $tarih) {
        $hatalar[] = "Geçerli bir tarih seçmelisiniz.";
    }

    if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $saat)) {
        $hatalar[] = "Geçerli bir saat seçmelisiniz.";
    }

    if (!in_array($bolge, $bolgeler, true)) {
        $hatalar[] = "Geçerli bir antrenman bölgesi seçmelisiniz.";
    }

    return $hatalar;
}