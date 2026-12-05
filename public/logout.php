<?php

require_once __DIR__ . "/../includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Geçersiz istek yöntemi.");
}

$token = $_POST["csrf_token"] ?? "";

if (!isset($_SESSION["csrf_token"]) ||
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token)) {

    http_response_code(403);
    exit("Geçersiz form isteği.");
}

oturumKapat();

header("Location: login.php");
exit;