
<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GymBuddy | Spor Salonları</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

</head>

<body class="home-page">

<header class="navbar">

    <a class="brand" href="index.php">GymBuddy</a>

    <nav>
        <a href="index.php">Ana Sayfa</a>
    </nav>

</header>

<section class="map-hero">

    <h1>Spor Salonlarını Keşfet</h1>

    <p>Seçtiğin bölgedeki spor salonlarını haritada incele.</p>

</section>

<main class="map-container">

    <section class="map-filter">

        <div>
            <label>Şehir</label>

            <select id="sehir">
                <option>İzmir</option>
            </select>
        </div>

        <div>

            <label>İlçe</label>

            <select id="ilce">

                <option>Konak</option>
                <option>Balçova</option>
                <option>Bornova</option>
                <option>Karşıyaka</option>
                <option>Buca</option>
                <option>Gaziemir</option>
                <option>Karabağlar</option>

            </select>

        </div>

        <button id="araButton">
            Spor Salonlarını Göster
        </button>

    </section>

    <p id="durum">Bir ilçe seçerek arama yapabilirsin.</p>

    <div class="map-layout">

        <div id="map"></div>

        <section class="gym-results">

            <h2>Spor Salonları</h2>

            <div id="gymList"></div>

        </section>

    </div>

</main>

<footer class="home-footer">

    GymBuddy © 2026 | Birlikte daha güçlü.

</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

const map = L.map("map").setView(
    [38.419, 27.128],
    12
);

L.tileLayer(
    "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }
).addTo(map);

const markers = L.layerGroup().addTo(map);

const gymList = document.getElementById("gymList");

const durum = document.getElementById("durum");

const araButton = document.getElementById("araButton");

async function salonlariGetir() {

    const ilce = document.getElementById("ilce").value;

    durum.textContent = "Spor salonları aranıyor...";

    araButton.disabled = true;

    markers.clearLayers();

    gymList.replaceChildren();

    try {

        const response = await fetch(
            "api/gyms.php?ilce=" + encodeURIComponent(ilce)
        );

        const veri = await response.json();

        if (!response.ok) {
            throw new Error(veri.hata || "API hatası.");
        }

        map.setView(
            [veri.merkez.lat, veri.merkez.lon],
            13
        );

        durum.textContent =
            veri.toplam + " spor salonu bulundu.";

        if (veri.toplam === 0) {

            gymList.textContent =
                "Bu bölgede kayıtlı spor salonu bulunamadı.";

        }

        veri.salonlar.forEach(salon => {

            const marker = L.marker([
                salon.lat,
                salon.lon
            ]).addTo(markers);

            const popup = document.createElement("strong");

            popup.textContent = salon.ad;

            marker.bindPopup(popup);

            const kart = document.createElement("div");

            kart.className = "gym-result-card";

            const baslik = document.createElement("h3");

            baslik.textContent = salon.ad;

            const konum = document.createElement("p");

            konum.textContent = "İzmir / " + ilce + " çevresi";

            const buton = document.createElement("button");

            buton.textContent = "Haritada Göster";

            buton.addEventListener("click", () => {

                map.setView(
                    [salon.lat, salon.lon],
                    17
                );

                marker.openPopup();

            });

            kart.append(baslik, konum, buton);

            gymList.appendChild(kart);

        });

    } catch (hata) {

        durum.textContent = hata.message;

    } finally {

        araButton.disabled = false;

    }

}

araButton.addEventListener("click", salonlariGetir);

</script>

</body>
</html>
