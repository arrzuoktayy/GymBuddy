<?php

require_once __DIR__ . "/../includes/storage.php";
require_once __DIR__ . "/../includes/auth.php";

$hata = "";
$basari = "";
$kullaniciAdi = "";

$dosya = __DIR__ . "/../data/users.json";

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kullaniciAdi = trim($_POST["kullanici_adi"] ?? "");
    $parola = $_POST["parola"] ?? "";
    $parolaTekrar = $_POST["parola_tekrar"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        $hata = "Geçersiz form isteği.";
    }
    elseif ($kullaniciAdi === "" || $parola === "" || $parolaTekrar === "") {
        $hata = "Lütfen bütün alanları doldurun.";
    }
    elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $kullaniciAdi)) {
        $hata = "Kullanıcı adı 3-30 karakter olmalı ve yalnızca harf, rakam veya alt çizgi içermelidir.";
    }
    elseif (strlen($parola) < 8 || strlen($parola) > 72) {
        $hata = "Parola 8-72 bayt uzunluğunda olmalıdır.";
    }
    elseif ($parola !== $parolaTekrar) {
        $hata = "Parolalar birbiriyle eşleşmiyor.";
    }
    else {
        $kilit = null;

        try {
            $kilit = fopen($dosya . ".lock", "c");

            if ($kilit === false || !flock($kilit, LOCK_EX)) {
                throw new RuntimeException("Kayıt kilidi alınamadı.");
            }

            $kullanicilar = veriOku($dosya);

            foreach ($kullanicilar as $kullanici) {
                if (strcasecmp($kullanici["username"], $kullaniciAdi) === 0) {
                    $hata = "Bu kullanıcı adı zaten kullanılıyor.";
                    break;
                }
            }

            if ($hata === "") {

                $yeniKullanici = [
                    "id" => bin2hex(random_bytes(16)),
                    "username" => $kullaniciAdi,
                    "password_hash" => password_hash($parola, PASSWORD_DEFAULT),
                    "created_at" => date("c")
                ];

                $kullanicilar[] = $yeniKullanici;

                veriYaz($dosya, $kullanicilar);

                $basari = "Hesabınız başarıyla oluşturuldu!";
                $kullaniciAdi = "";
            }

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $hata = "Kayıt sırasında bir hata oluştu.";
        } finally {
            if (is_resource($kilit)) {
                flock($kilit, LOCK_UN);
                fclose($kilit);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gym Buddy | Üyelik Oluştur</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-page">

    <main class="auth-card">

        <h1 class="logo">Gym Buddy</h1>

        <p class="slogan">Birlikte daha güçlü.</p>

        <h2>Aramıza katıl!</h2>

        <p>Gym Buddy hesabını oluştur.</p>

        <?php if ($hata !== ""): ?>
            <div class="error-message">
                <?= htmlspecialchars($hata) ?>
            </div>
        <?php endif; ?>

        <?php if ($basari !== ""): ?>
            <div class="success-message">
                <?= htmlspecialchars($basari) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label>Kullanıcı adı</label>

            <input
                type="text"
                name="kullanici_adi"
                placeholder="Örn. DemoSporcu"
                value="<?= htmlspecialchars($kullaniciAdi) ?>"
                minlength="3"
                maxlength="30"
                required
            >

            <label>Parola</label>

            <input
                type="password"
                name="parola"
                placeholder="En az 8 karakter"
                minlength="8"
                required
            >

            <label>Parola tekrarı</label>

            <input
                type="password"
                name="parola_tekrar"
                placeholder="Parolanı tekrar gir"
                required
            >

            <button type="submit">
                Hesap Oluştur
            </button>

        </form>

        <p class="auth-link">
            Zaten hesabın var mı?
            <a href="login.php">Giriş Yap</a>
        </p>

    </main>

</body>
</html>