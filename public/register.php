
<?php

require_once __DIR__ . "/../includes/storage.php";
require_once __DIR__ . "/../includes/auth.php";

$baseUrl = "/GymBuddy/public/";

$hata = "";
$basari = "";
$kullaniciAdi = "";

$dosya = __DIR__ . "/../data/users.json";

// OTURUM AÇIKSA ANA SAYFAYA YÖNLENDİR

if (isset($_SESSION["user_id"])) {

    header("Location: " . $baseUrl . "index.php");
    exit;

}

// CSRF GÜVENLİK ANAHTARI

if (!isset($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] =
        bin2hex(random_bytes(32));

}

// ÜYELİK OLUŞTURMA İŞLEMLERİ

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kullaniciAdi = is_string($_POST["kullanici_adi"] ?? null)
        ? trim($_POST["kullanici_adi"]) : "";

    $parola = $_POST["parola"] ?? "";
    $parolaTekrar = $_POST["parola_tekrar"] ?? "";
    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {

        $hata = "Geçersiz form isteği.";

    } elseif (
        $kullaniciAdi === "" ||
        !is_string($parola) ||
        !is_string($parolaTekrar) ||
        $parola === "" ||
        $parolaTekrar === ""
    ) {

        $hata = "Lütfen bütün alanları doldurun.";

    } elseif (
        !preg_match('/^[a-zA-Z0-9_]{3,30}$/', $kullaniciAdi)
    ) {

        $hata = "Kullanıcı adı 3-30 karakter olmalı ve yalnızca harf, rakam veya alt çizgi içermelidir.";

    } elseif (
        strlen($parola) < 8 ||
        strlen($parola) > 72 ||
        str_contains($parola, "\0")
    ) {

        $hata = "Geçerli bir parola giriniz. Parola 8-72 bayt uzunluğunda olmalıdır.";

    } elseif ($parola !== $parolaTekrar) {

        $hata = "Parolalar birbiriyle eşleşmiyor.";

    } else {

        $kilit = null;

        try {

            $kilit = fopen($dosya . ".lock", "c");

            if ($kilit === false ||
                !flock($kilit, LOCK_EX)) {

                throw new RuntimeException(
                    "Kayıt kilidi alınamadı."
                );

            }

            $kullanicilar = veriOku($dosya);

            // KULLANICI ADI KONTROLÜ

            foreach ($kullanicilar as $kullanici) {

                if (strcasecmp(
                    $kullanici["username"],
                    $kullaniciAdi
                ) === 0) {

                    $hata = "Bu kullanıcı adı zaten kullanılıyor.";
                    break;

                }

            }

            // YENİ KULLANICI OLUŞTUR

            if ($hata === "") {

                $yeniKullanici = [

                    "id" => bin2hex(random_bytes(16)),

                    "username" => $kullaniciAdi,

                    "password_hash" => password_hash(
                        $parola,
                        PASSWORD_DEFAULT
                    ),

                    "created_at" => date("c")

                ];

                $kullanicilar[] = $yeniKullanici;

                veriYaz($dosya, $kullanicilar);

                $basari = "Hesabınız başarıyla oluşturuldu!";

                $kullaniciAdi = "";

                $_SESSION["csrf_token"] =
                    bin2hex(random_bytes(32));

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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GymBuddy | Üyelik Oluştur</title>

    <link rel="stylesheet"
          href="<?= $baseUrl ?>assets/css/style.css">

    <style>

        .back-home {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #c56893;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-home:hover {
            color: #a84373;
            text-decoration: underline;
        }

        .register-success-button {
            display: block;
            background: #c56893;
            color: white;
            padding: 13px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            margin-top: 15px;
        }

        .register-success-button:hover {
            background: #a84373;
        }

    </style>

</head>

<body class="auth-page">

    <main class="auth-card">

        <h1 class="logo">GymBuddy</h1>

        <p class="slogan">

            Birlikte daha güçlü.

        </p>

        <h2>Aramıza katıl!</h2>

        <p>GymBuddy test hesabını oluştur.</p>

        <?php if ($hata !== ""): ?>

            <div class="error-message">

                <?= htmlspecialchars(
                    $hata,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>

            </div>

        <?php endif; ?>

        <?php if ($basari !== ""): ?>

            <div class="success-message">

                <?= htmlspecialchars(
                    $basari,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>

            </div>

            <a class="register-success-button"
               href="<?= $baseUrl ?>login.php">

                Giriş Ekranına Git →

            </a>

        <?php else: ?>

            <form method="POST"
                  action="<?= $baseUrl ?>register.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION["csrf_token"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                >

                <label>Kullanıcı adı</label>

                <input
                    type="text"
                    name="kullanici_adi"
                    placeholder="Örn. DemoSporcu2"
                    value="<?= htmlspecialchars(
                        $kullaniciAdi,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                    minlength="3"
                    maxlength="30"
                    autocomplete="username"
                    required
                >

                <label>Parola</label>

                <input
                    type="password"
                    name="parola"
                    placeholder="En az 8 karakter"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >

                <label>Parola tekrarı</label>

                <input
                    type="password"
                    name="parola_tekrar"
                    placeholder="Parolanı tekrar gir"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >

                <button type="submit">

                    Hesap Oluştur

                </button>

            </form>

            <p class="auth-link">

                Zaten hesabın var mı?

                <a href="<?= $baseUrl ?>login.php">

                    Giriş Yap

                </a>

            </p>

        <?php endif; ?>

        <a class="back-home"
           href="<?= $baseUrl ?>index.php">

            ← Ana Sayfaya Dön

        </a>

    </main>

</body>

</html>
