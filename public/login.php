
<?php

require_once __DIR__ . "/../includes/storage.php";
require_once __DIR__ . "/../includes/auth.php";

$baseUrl = "/GymBuddy/public/";

$hata = "";
$kullaniciAdi = "";

$dosya = __DIR__ . "/../data/users.json";

// OTURUM ZATEN AÇIKSA ANA SAYFAYA DÖN

if (isset($_SESSION["user_id"])) {

    header("Location: " . $baseUrl . "index.php");
    exit;

}

// CSRF GÜVENLİK KONTROLÜ

if (!isset($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] =
        bin2hex(random_bytes(32));

}

// GİRİŞ İŞLEMLERİ

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kullaniciAdi = is_string($_POST["kullanici_adi"] ?? null)
        ? trim($_POST["kullanici_adi"]) : "";

    $parola = $_POST["parola"] ?? "";
    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {

        $hata = "Geçersiz form isteği.";

    } elseif ($kullaniciAdi === "" ||
              !is_string($parola) || $parola === "") {

        $hata = "Lütfen bütün alanları doldurun.";

    } else {

        try {

            $kullanicilar = veriOku($dosya);

            $bulunanKullanici = null;

            foreach ($kullanicilar as $kullanici) {

                if (strcasecmp(
                    $kullanici["username"],
                    $kullaniciAdi
                ) === 0) {

                    $bulunanKullanici = $kullanici;
                    break;

                }
            }

            if ($bulunanKullanici !== null &&
                password_verify(
                    $parola,
                    $bulunanKullanici["password_hash"]
                )) {

                oturumAc(
                    $bulunanKullanici["id"],
                    $bulunanKullanici["username"]
                );

                $_SESSION["csrf_token"] =
                    bin2hex(random_bytes(32));

                header("Location: " . $baseUrl . "index.php");
                exit;

            } else {

                $hata = "Kullanıcı adı veya parola hatalı.";

            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $hata = "Giriş sırasında bir hata oluştu.";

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

    <title>GymBuddy | Giriş Yap</title>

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

    </style>

</head>

<body class="auth-page">

    <main class="auth-card">

        <h1 class="logo">GymBuddy</h1>

        <p class="slogan">
            Birlikte daha güçlü.
        </p>

        <h2>Tekrar hoş geldin!</h2>

        <p>GymBuddy hesabına giriş yap.</p>

        <?php if ($hata !== ""): ?>

            <div class="error-message">

                <?= htmlspecialchars(
                    $hata,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>

            </div>

        <?php endif; ?>

        <form method="POST"
              action="<?= $baseUrl ?>login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
            >

            <label>Kullanıcı adı</label>

            <input
                type="text"
                name="kullanici_adi"
                placeholder="Kullanıcı adını gir"
                value="<?= htmlspecialchars($kullaniciAdi) ?>"
                autocomplete="username"
                required
            >

            <label>Parola</label>

            <input
                type="password"
                name="parola"
                placeholder="Parolanı gir"
                autocomplete="current-password"
                required
            >

            <button type="submit">
                Giriş Yap
            </button>

        </form>

        <p class="auth-link">

            Henüz hesabın yok mu?

            <a href="<?= $baseUrl ?>register.php">
                Üye Ol
            </a>

        </p>

        <a class="back-home"
           href="<?= $baseUrl ?>index.php">

            ← Ana Sayfaya Dön

        </a>

    </main>

</body>

</html>
