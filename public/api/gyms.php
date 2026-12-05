
<?php

header("Content-Type: application/json; charset=utf-8");

ini_set("serialize_precision", "-1");

$ilceler = [
    "Balçova" => [38.389, 27.045],
    "Konak" => [38.419, 27.128],
    "Bornova" => [38.466, 27.217],
    "Karşıyaka" => [38.455, 27.115],
    "Buca" => [38.388, 27.174],
    "Gaziemir" => [38.323, 27.129],
    "Karabağlar" => [38.380, 27.127]
];

$ilce = $_GET["ilce"] ?? "Konak";

if (!is_string($ilce) || !isset($ilceler[$ilce])) {
    $ilce = "Konak";
}

[$lat, $lon] = $ilceler[$ilce];

$salonlar = [];
$apiBasarili = false;
$veriler = null;

// 1. HARİCİ API BAĞLANTISI

$parametreler = [
    "q" => "gym, Izmir, Turkey",
    "format" => "jsonv2",
    "limit" => 10,
    "countrycodes" => "tr"
];

$url = "https://nominatim.openstreetmap.org/search?"
    . http_build_query($parametreler);

$cacheDosya = __DIR__
    . "/../../data/gyms-cache.json";

// ÖNBELLEK KONTROLÜ

if (is_readable($cacheDosya) &&
    time() - filemtime($cacheDosya) < 86400) {

    $veriler = json_decode(
        file_get_contents($cacheDosya),
        true
    );
}

if (!is_array($veriler) &&
    function_exists("curl_init")) {

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_USERAGENT =>
            "GymBuddy-Education-Project/1.0",
        CURLOPT_SSL_VERIFYPEER => true
    ]);

    $cevap = curl_exec($ch);

    $httpKod = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);

    if ($cevap !== false && $httpKod === 200) {

        $sonuc = json_decode($cevap, true);

        if (is_array($sonuc) &&
            array_is_list($sonuc)) {

            $veriler = $sonuc;

            @file_put_contents(
                $cacheDosya,
                $cevap,
                LOCK_EX
            );
        }
    }
}

// 2. API VERİLERİNİ İŞLE

if (is_array($veriler) &&
    array_is_list($veriler)) {

    $apiBasarili = true;

    foreach ($veriler as $yer) {

        if (($yer["type"] ?? "") !==
            "fitness_centre") {
            continue;
        }

        if (!isset($yer["lat"], $yer["lon"])) {
            continue;
        }

        $salonLat = (float)$yer["lat"];
        $salonLon = (float)$yer["lon"];

        $mesafe = sqrt(
            pow(($salonLat - $lat) * 111, 2) +
            pow(($salonLon - $lon) * 87, 2)
        );

        if ($mesafe > 5) {
            continue;
        }

        $salonlar[] = [
            "id" => "api-" . $yer["place_id"],
            "ad" => $yer["name"] ?? "Spor Salonu",
            "adres" => $yer["display_name"] ?? "",
            "lat" => $salonLat,
            "lon" => $salonLon,
            "kaynak" => "Nominatim API"
        ];
    }
}

$apiToplam = count($salonlar);

// 3. YEREL JSON VERİLERİNİ OKU

$yerelDosya = __DIR__
    . "/../../data/gyms.json";

if (is_readable($yerelDosya)) {

    $yerelVeriler = json_decode(
        file_get_contents($yerelDosya),
        true
    );

    if (is_array($yerelVeriler)) {

        foreach ($yerelVeriler as $salon) {

            if (($salon["ilce"] ?? "") !== $ilce) {
                continue;
            }

            $salonlar[] = [
                "id" => $salon["id"],
                "ad" => $salon["ad"] . " (Temsili)",
                "adres" => "Örnek veri - " . $ilce,
                "lat" => (float)$salon["lat"],
                "lon" => (float)$salon["lon"],
                "kaynak" => "Yerel örnek veri"
            ];
        }
    }
}

// 4. JSON ÇIKTISI

echo json_encode([
    "basarili" => true,
    "api_basarili" => $apiBasarili,
    "kaynak" => "Nominatim API + Yerel JSON",
    "mod" => "hibrit",
    "ilce" => $ilce,
    "merkez" => [
        "lat" => $lat,
        "lon" => $lon
    ],
    "api_toplam" => $apiToplam,
    "yerel_toplam" => count($salonlar) - $apiToplam,
    "toplam" => count($salonlar),
    "salonlar" => $salonlar
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

exit;
