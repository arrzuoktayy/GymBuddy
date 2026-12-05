
<?php

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/storage.php";
require_once __DIR__ . "/../includes/validation.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$dosya = __DIR__ . "/../data/listings.json";
$hata = "";
$basari = $_SESSION["ilan_mesaj"] ?? "";
unset($_SESSION["ilan_mesaj"]);

$duzenlenen = null;
$ilanlarim = [];

$bolgeler = [
    "Göğüs", "Sırt", "Bacak", "Kalça",
    "Omuz", "Kol", "Karın", "Full Body", "Kardiyo"
];

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function e($deger): string
{
    return htmlspecialchars((string)$deger, ENT_QUOTES, "UTF-8");
}

// EKLEME, DÜZENLEME VE SİLME

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {

        $hata = "Geçersiz form isteği.";

    } else {

        $kilit = null;

        try {

            $kilit = fopen($dosya . ".lock", "c");

            if (!$kilit || !flock($kilit, LOCK_EX)) {
                throw new RuntimeException("Kilit alınamadı.");
            }

            $ilanlar = veriOku($dosya);

            $islem = $_POST["islem"] ?? "";
            $id = $_POST["id"] ?? "";

            if (!in_array($islem, ["ekle", "duzenle", "sil"], true)) {
                throw new RuntimeException("Geçersiz işlem.");
            }

            // SİLME İŞLEMİ

            if ($islem === "sil") {

                $bulundu = false;

                foreach ($ilanlar as $i => $ilan) {

                    if ($ilan["id"] === $id &&
                        $ilan["user_id"] === $_SESSION["user_id"]) {

                        unset($ilanlar[$i]);
                        $bulundu = true;
                        break;
                    }
                }

                if (!$bulundu) {
                    throw new RuntimeException("İlan bulunamadı.");
                }

                veriYaz($dosya, array_values($ilanlar));

                $basari = "İlan başarıyla silindi.";

            } else {

                // FORM BİLGİLERİNİ AL

                $veri = [];

                foreach ([
                    "sehir", "ilce", "salon",
                    "tarih", "saat", "bolge", "aciklama"
                ] as $alan) {

                    $deger = $_POST[$alan] ?? "";

                    $veri[$alan] = is_string($deger)
                        ? trim($deger)
                        : "";
                }

                $hatalar = ilanDogrula($veri);

                if (strlen($veri["aciklama"]) > 1200) {
                    $hatalar[] = "Açıklama çok uzun.";
                }

                foreach (["sehir", "ilce", "salon"] as $alan) {
                    if (strlen($veri[$alan]) > 200) {
                        $hatalar[] = "Girilen bilgi çok uzun.";
                    }
                }

                if (!empty($hatalar)) {

                    $hata = implode(" ", $hatalar);

                } elseif ($islem === "ekle") {

                    // YENİ İLAN OLUŞTUR

                    $yeniIlan = array_merge($veri, [
                        "id" => bin2hex(random_bytes(16)),
                        "user_id" => $_SESSION["user_id"],
                        "created_at" => date("c")
                    ]);

                    $ilanlar[] = $yeniIlan;

                    veriYaz($dosya, $ilanlar);

                    $basari = "İlan başarıyla oluşturuldu.";

                } elseif ($islem === "duzenle") {

                    // MEVCUT İLANI GÜNCELLE

                    $bulundu = false;

                    foreach ($ilanlar as $i => $ilan) {

                        if ($ilan["id"] === $id &&
                            $ilan["user_id"] === $_SESSION["user_id"]) {

                            $ilanlar[$i] = array_merge(
                                $ilan,
                                $veri
                            );

                            $ilanlar[$i]["updated_at"] = date("c");

                            $bulundu = true;
                            break;
                        }
                    }

                    if (!$bulundu) {
                        throw new RuntimeException("İlan bulunamadı.");
                    }

                    veriYaz($dosya, $ilanlar);

                    $basari = "İlan başarıyla güncellendi.";
                }
            }

        } catch (Throwable $e) {

            error_log($e->getMessage());
            $hata = "İşlem sırasında hata oluştu.";

        } finally {

            if (is_resource($kilit)) {
                flock($kilit, LOCK_UN);
                fclose($kilit);
            }
        }

        if ($hata === "" && $basari !== "") {
            $_SESSION["ilan_mesaj"] = $basari;
            header("Location: my-listings.php");
            exit;
        }
    }
}

// KULLANICININ İLANLARINI GETİR

try {

    $tumIlanlar = veriOku($dosya);

    foreach ($tumIlanlar as $ilan) {

        if ($ilan["user_id"] === $_SESSION["user_id"]) {

            $ilanlarim[] = $ilan;

            if (isset($_GET["edit"]) &&
                $_GET["edit"] === $ilan["id"]) {

                $duzenlenen = $ilan;
            }
        }
    }

} catch (Throwable $e) {

    error_log($e->getMessage());
    $hata = "İlanlar yüklenemedi.";
}

?>

<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GymBuddy | İlanlarım</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="auth-page">

<main class="auth-card">

    <h1 class="logo">GymBuddy</h1>

    <p class="slogan">Birlikte daha güçlü.</p>

    <h2>
        <?= $duzenlenen
            ? "İlanı Düzenle"
            : "Antrenman İlanı Oluştur" ?>
    </h2>

    <?php if ($hata !== ""): ?>

        <div class="error-message">
            <?= e($hata) ?>
        </div>

    <?php endif; ?>

    <?php if ($basari !== ""): ?>

        <div class="success-message">
            <?= e($basari) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e($_SESSION["csrf_token"]) ?>">

        <input type="hidden"
               name="islem"
               value="<?= $duzenlenen ? "duzenle" : "ekle" ?>">

        <input type="hidden"
               name="id"
               value="<?= e($duzenlenen["id"] ?? "") ?>">

        <label>Şehir</label>

        <input type="text"
               name="sehir"
               placeholder="Örn. İzmir"
               value="<?= e($duzenlenen["sehir"] ?? "") ?>"
               required>

        <label>İlçe</label>

        <input type="text"
               name="ilce"
               placeholder="İlçe giriniz"
               value="<?= e($duzenlenen["ilce"] ?? "") ?>"
               required>

        <label>Spor salonu</label>

        <input type="text"
               name="salon"
               placeholder="Spor salonu adı"
               value="<?= e($duzenlenen["salon"] ?? "") ?>"
               required>

        <label>Tarih</label>

        <input type="date"
               name="tarih"
               value="<?= e($duzenlenen["tarih"] ?? "") ?>"
               required>

        <label>Saat</label>

        <input type="time"
               name="saat"
               value="<?= e($duzenlenen["saat"] ?? "") ?>"
               required>

        <label>Antrenman bölgesi</label>

        <select name="bolge" required>

            <option value="">Bölge seçiniz</option>

            <?php foreach ($bolgeler as $bolge): ?>

                <option value="<?= e($bolge) ?>"
                    <?= ($duzenlenen["bolge"] ?? "") === $bolge
                        ? "selected" : "" ?>>

                    <?= e($bolge) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label>Açıklama</label>

        <textarea name="aciklama"
                  maxlength="300"
                  placeholder="Antrenman planını yaz"><?= e($duzenlenen["aciklama"] ?? "") ?></textarea>

        <button type="submit">

            <?= $duzenlenen
                ? "Değişiklikleri Kaydet"
                : "İlan Oluştur" ?>

        </button>

        <?php if ($duzenlenen): ?>

            <a class="cancel-link" href="my-listings.php">
                Vazgeç
            </a>

        <?php endif; ?>

    </form>

    <h2>İlanlarım (<?= count($ilanlarim) ?>)</h2>

    <?php if (empty($ilanlarim)): ?>

        <p>Henüz ilan oluşturmadınız.</p>

    <?php else: ?>

        <?php foreach ($ilanlarim as $ilan): ?>

            <div class="listing-card">

                <h3>
                    <?= e($ilan["bolge"]) ?> Antrenmanı
                </h3>

                <p>
                    <strong>Şehir:</strong>
                    <?= e($ilan["sehir"]) ?>
                </p>

                <p>
                    <strong>İlçe:</strong>
                    <?= e($ilan["ilce"]) ?>
                </p>

                <p>
                    <strong>Spor salonu:</strong>
                    <?= e($ilan["salon"]) ?>
                </p>

                <p>
                    <strong>Tarih:</strong>
                    <?= e($ilan["tarih"]) ?>
                </p>

                <p>
                    <strong>Saat:</strong>
                    <?= e($ilan["saat"]) ?>
                </p>

                <p>
                    <strong>Açıklama:</strong>
                    <?= e($ilan["aciklama"]) ?>
                </p>

                <div class="listing-actions">

                    <a class="edit-btn"
                       href="?edit=<?= urlencode($ilan["id"]) ?>">
                        Düzenle
                    </a>

                    <form method="POST"
                          onsubmit="return confirm('İlan silinsin mi?');">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e($_SESSION["csrf_token"]) ?>">

                        <input type="hidden"
                               name="islem"
                               value="sil">

                        <input type="hidden"
                               name="id"
                               value="<?= e($ilan["id"]) ?>">

                        <button class="delete-btn"
                                type="submit">
                            Sil
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <p class="auth-link">
        <a href="index.php">Ana Sayfaya Dön</a>
    </p>

</main>

</body>
</html>
