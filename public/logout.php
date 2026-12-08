
<?php

require_once __DIR__ . "/../includes/auth.php";

$baseUrl = "/GymBuddy/public/";

// İSTEK YÖNTEMİ KONTROLÜ

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);
    exit("Geçersiz istek yöntemi.");

}

// CSRF GÜVENLİK KONTROLÜ

$token = $_POST["csrf_token"] ?? "";

if (!isset($_SESSION["csrf_token"]) ||
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token)) {

    http_response_code(403);
    exit("Geçersiz form isteği.");

}

// İŞLEM TÜRÜ

$islem = $_POST["islem"] ?? "cikis";

// OTURUMU KAPAT

oturumKapat();

// YÖNLENDİRME

if ($islem === "hesap_degistir") {

    header("Location: " . $baseUrl . "login.php");

} else {

    header("Location: " . $baseUrl . "index.php");

}

exit;
