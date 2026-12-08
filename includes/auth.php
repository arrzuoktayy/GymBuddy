
<?php

// OTURUM BAŞLATMA

if (session_status() === PHP_SESSION_NONE) {

    session_start([
        "use_strict_mode" => 1,
        "use_only_cookies" => 1,
        "cookie_httponly" => true,
        "cookie_samesite" => "Lax",
        "cookie_path" => "/GymBuddy/"
    ]);

}

// GİRİŞ KONTROLÜ

function girisYapildiMi(): bool
{
    return isset($_SESSION["user_id"]);
}

// AKTİF KULLANICININ ID BİLGİSİ

function aktifKullaniciId(): ?string
{
    return $_SESSION["user_id"] ?? null;
}

// AKTİF KULLANICININ ADI

function aktifKullaniciAdi(): ?string
{
    return $_SESSION["user_name"] ?? null;
}

// GİRİŞ ZORUNLULUĞU

function girisZorunlu(): void
{
    if (!girisYapildiMi()) {

        header("Location: /GymBuddy/public/login.php");
        exit;

    }
}

// OTURUM AÇMA

function oturumAc(string $id, string $ad): void
{
    session_regenerate_id(true);

    $_SESSION = [];

    $_SESSION["user_id"] = $id;
    $_SESSION["user_name"] = $ad;

    $_SESSION["csrf_token"] =
        bin2hex(random_bytes(32));
}

// OTURUM KAPATMA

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
