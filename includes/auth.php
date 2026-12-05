<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax'
    ]);
}

function girisYapildiMi(): bool
{
    return isset($_SESSION["user_id"]);
}

function aktifKullaniciId(): ?string
{
    return $_SESSION["user_id"] ?? null;
}

function girisZorunlu(): void
{
    if (!girisYapildiMi()) {
        header("Location: login.php");
        exit;
    }
}

function oturumAc(string $id, string $ad): void
{
    session_regenerate_id(true);

    $_SESSION["user_id"] = $id;
    $_SESSION["user_name"] = $ad;
}

function oturumKapat(): void
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $ayarlar = session_get_cookie_params();

        setcookie(session_name(), "", [
            "expires" => time() - 3600,
            "path" => $ayarlar["path"],
            "domain" => $ayarlar["domain"],
            "secure" => $ayarlar["secure"],
            "httponly" => $ayarlar["httponly"],
            "samesite" => "Lax"
        ]);
    }

    session_destroy();
}