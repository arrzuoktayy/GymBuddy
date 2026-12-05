
<?php

header("Content-Type: application/json; charset=utf-8");

function yanit($veri, int $kod = 200): void
{
    http_response_code($kod);

    echo json_encode(
        $veri,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    yanit(["hata" => "Geçersiz HTTP yöntemi."], 405);
}

$ilanlar = [
    [
        "id" => "demo1",
        "sehir" => "İzmir",
        "ilce" => "Balçova",
        "salon" => "Demo Spor Salonu A",
        "tarih" => "2026-12-10",
        "saat" => "14:00",
        "bolge" => "Bacak",
        "aciklama" => "Örnek bacak antrenmanı."
    ],
    [
        "id" => "demo2",
        "sehir" => "İzmir",
        "ilce" => "Konak",
        "salon" => "Demo Spor Salonu B",
        "tarih" => "2026-12-11",
        "saat" => "16:00",
        "bolge" => "Sırt",
        "aciklama" => "Örnek sırt antrenmanı."
    ],
    [
        "id" => "demo3",
        "sehir" => "İzmir",
        "ilce" => "Bornova",
        "salon" => "Demo Spor Salonu C",
        "tarih" => "2026-12-12",
        "saat" => "15:00",
        "bolge" => "Full Body",
        "aciklama" => "Örnek genel antrenman."
    ]
];

$filtreler = [
    "sehir",
    "ilce",
    "salon",
    "tarih",
    "saat",
    "bolge"
];

$sonuclar = array_filter(
    $ilanlar,
    function ($ilan) use ($filtreler) {

        foreach ($filtreler as $alan) {

            $deger = $_GET[$alan] ?? "";

            if (!is_string($deger)) {
                return false;
            }

            $deger = trim($deger);

            if ($deger !== "" &&
                mb_stripos($ilan[$alan], $deger) === false) {

                return false;
            }
        }

        return true;
    }
);

$sonuclar = array_values($sonuclar);

yanit([
    "basarili" => true,
    "toplam" => count($sonuclar),
    "ilanlar" => $sonuclar
]);
