
<?php

require_once __DIR__ . "/../includes/auth.php";

$girisYapildi = isset($_SESSION["user_id"]);

$baseUrl = "/GymBuddy/public/";

// CSRF GÜVENLİK ANAHTARI

if (!isset($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] =
        bin2hex(random_bytes(32));

}

?>

<!DOCTYPE html>
<html lang="tr">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GymBuddy | Ana Sayfa</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        .profile-menu {
            position: relative;
        }

        .profile-button {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8e3ed;
            color: #a84373;
            border: 1px solid #efc9dc;
            border-radius: 12px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 600;
            list-style: none;
        }

        .profile-button::-webkit-details-marker {
            display: none;
        }

        .profile-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #c56893;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 230px;
            background: white;
            border: 1px solid #efd1df;
            border-radius: 15px;
            padding: 12px;
            box-shadow: 0 8px 25px rgba(100, 40, 70, 0.12);
            z-index: 9999;
        }

        .profile-info {
            padding: 12px;
            color: #753b58;
        }

        .profile-info small {
            display: block;
            color: #99808d;
            margin-top: 5px;
        }

        .profile-dropdown a {
            display: block;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #753b58;
            font-size: 14px;
        }

        .profile-dropdown a:hover {
            background: #fcebf3;
        }

        .profile-dropdown hr {
            border: none;
            border-top: 1px solid #f1dce6;
            margin: 8px 0;
        }

        .profile-dropdown form {
            display: block;
            margin: 0;
            padding: 0;
        }

        .profile-dropdown .profile-action {
            display: block;
            width: 100%;
            padding: 12px;
            background: transparent;
            border: none;
            border-radius: 8px;
            text-align: left;
            color: #753b58;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: none;
        }

        .profile-dropdown .profile-action:hover {
            background: #fcebf3;
        }

        .profile-dropdown .logout-link {
            color: #c04470;
        }

        .navbar {
            position: relative;
            z-index: 1000;
            overflow: visible;
        }

        .navbar nav {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        @media (max-width: 600px) {

            .navbar nav {
                gap: 8px;
                flex-wrap: wrap;
            }

            .profile-button {
                padding: 7px 10px;
                font-size: 12px;
            }

            .profile-dropdown {
                width: 200px;
            }

        }

    </style>

</head>

<body class="home-page">

<header class="navbar">

    <a class="brand"
       href="<?= $baseUrl ?>index.php">

        GymBuddy

    </a>

    <nav>

        <a href="<?= $baseUrl ?>map.php">

            Spor Salonları

        </a>

        <?php if ($girisYapildi): ?>

            <details class="profile-menu"
                     id="profileMenu">

                <summary class="profile-button">

                    <span class="profile-avatar">
                        👤
                    </span>

                    <span>

                        <?= htmlspecialchars(
                            $_SESSION["user_name"] ?? "Kullanıcı",
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </span>

                    <span>▾</span>

                </summary>

                <div class="profile-dropdown">

                    <div class="profile-info">

                        <strong>

                            <?= htmlspecialchars(
                                $_SESSION["user_name"] ?? "Kullanıcı",
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>

                        </strong>

                        <small>GymBuddy hesabım</small>

                    </div>

                    <hr>

                    <a href="<?= $baseUrl ?>my-listings.php">

                        📋 İlanlarım

                    </a>

                    <!-- HESAP DEĞİŞTİRME VE ÇIKIŞ FORMU -->

                    <form method="POST"
                          action="<?= $baseUrl ?>logout.php">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION["csrf_token"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                        >

                        <button
                            type="submit"
                            name="islem"
                            value="hesap_degistir"
                            class="profile-action">

                            🔄 Hesap Değiştir

                        </button>

                        <hr>

                        <button
                            type="submit"
                            name="islem"
                            value="cikis"
                            class="profile-action logout-link">

                            🚪 Çıkış Yap

                        </button>

                    </form>

                </div>

            </details>

        <?php else: ?>

            <a href="<?= $baseUrl ?>login.php">

                Giriş Yap

            </a>

            <a class="nav-button"
               href="<?= $baseUrl ?>register.php">

                Üye Ol

            </a>

        <?php endif; ?>

    </nav>

</header>

<section class="hero">

    <span class="hero-tag">GYMBUDDY</span>

    <h1>Birlikte daha güçlü.</h1>

    <p>
        Antrenman planlarını keşfet,
        spor hedeflerini belirle.
    </p>

    <a class="hero-button"
       href="<?= $baseUrl . (
           $girisYapildi
               ? "my-listings.php"
               : "login.php"
       ) ?>">

        Antrenman İlanı Oluştur

    </a>

</section>

<main class="home-container">

    <section class="filter-panel">

        <h2>Antrenmanları Keşfet</h2>

        <p>
            Örnek ilanları istediğin özelliklere göre filtrele.
        </p>

        <form id="filterForm" class="filter-grid">

            <div>

                <label>Şehir</label>

                <input name="sehir"
                       placeholder="Şehir">

            </div>

            <div>

                <label>İlçe</label>

                <input name="ilce"
                       placeholder="İlçe">

            </div>

            <div>

                <label>Spor salonu</label>

                <input name="salon"
                       placeholder="Salon adı">

            </div>

            <div>

                <label>Tarih</label>

                <input type="date"
                       name="tarih">

            </div>

            <div>

                <label>Saat</label>

                <input type="time"
                       name="saat">

            </div>

            <div>

                <label>Antrenman bölgesi</label>

                <select name="bolge">

                    <option value="">Tüm bölgeler</option>
                    <option>Göğüs</option>
                    <option>Sırt</option>
                    <option>Bacak</option>
                    <option>Kalça</option>
                    <option>Omuz</option>
                    <option>Kol</option>
                    <option>Karın</option>
                    <option>Full Body</option>
                    <option>Kardiyo</option>

                </select>

            </div>

            <button type="submit">

                İlanları Filtrele

            </button>

            <button type="reset"
                    class="reset-button">

                Filtreleri Temizle

            </button>

        </form>

    </section>

    <section class="results-section">

        <div class="results-heading">

            <h2>Antrenman İlanları</h2>

            <span id="resultCount">

                Yükleniyor...

            </span>

        </div>

        <div id="listings"
             class="listings-grid">
        </div>

    </section>

</main>

<footer class="home-footer">

    GymBuddy © 2026 | Birlikte daha güçlü.

</footer>

<script src="assets/js/app.js"></script>

<script>

    const profileMenu =
        document.getElementById("profileMenu");

    // MENÜ DIŞINA TIKLANDIĞINDA KAPAT

    document.addEventListener("click", function(event) {

        if (profileMenu &&
            !profileMenu.contains(event.target)) {

            profileMenu.removeAttribute("open");

        }

    });

    // ESC TUŞUNA BASILDIĞINDA KAPAT

    document.addEventListener("keydown", function(event) {

        if (event.key === "Escape" && profileMenu) {

            profileMenu.removeAttribute("open");

        }

    });

</script>

</body>
</html>
