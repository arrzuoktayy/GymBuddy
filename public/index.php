
<?php

require_once __DIR__ . "/../includes/auth.php";

$girisYapildi = isset($_SESSION["user_id"]);

?>

<!DOCTYPE html>
<html lang="tr">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GymBuddy | Ana Sayfa</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="home-page">

<header class="navbar">

    <a class="brand" href="index.php">GymBuddy</a>

    <nav>
        <a href="map.php">Spor Salonları</a>

        <?php if ($girisYapildi): ?>

            <span>
                Merhaba,
                <?= htmlspecialchars($_SESSION["user_name"] ?? "") ?>
            </span>

            <a href="my-listings.php">İlanlarım</a>

        <?php else: ?>

            <a href="login.php">Giriş Yap</a>

            <a class="nav-button" href="register.php">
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
       href="<?= $girisYapildi
           ? "my-listings.php"
           : "login.php" ?>">

        Antrenman İlanı Oluştur

    </a>

</section>

<main class="home-container">

    <section class="filter-panel">

        <h2>Antrenmanları Keşfet</h2>

        <p>Örnek ilanları istediğin özelliklere göre filtrele.</p>

        <form id="filterForm" class="filter-grid">

            <div>
                <label>Şehir</label>
                <input name="sehir" placeholder="Şehir">
            </div>

            <div>
                <label>İlçe</label>
                <input name="ilce" placeholder="İlçe">
            </div>

            <div>
                <label>Spor salonu</label>
                <input name="salon" placeholder="Salon adı">
            </div>

            <div>
                <label>Tarih</label>
                <input type="date" name="tarih">
            </div>

            <div>
                <label>Saat</label>
                <input type="time" name="saat">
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

            <button type="submit">İlanları Filtrele</button>

            <button type="reset" class="reset-button">
                Filtreleri Temizle
            </button>

        </form>

    </section>

    <section class="results-section">

        <div class="results-heading">

            <h2>Antrenman İlanları</h2>

            <span id="resultCount">Yükleniyor...</span>

        </div>

        <div id="listings" class="listings-grid"></div>

    </section>

</main>

<footer class="home-footer">

    GymBuddy © 2026 | Birlikte daha güçlü.

</footer>

<script src="assets/js/app.js"></script>

</body>
</html>
