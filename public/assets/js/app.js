
const form = document.getElementById("filterForm");
const listings = document.getElementById("listings");
const resultCount = document.getElementById("resultCount");

async function ilanlariGetir() {

    listings.textContent = "İlanlar yükleniyor...";

    try {

        const formData = new FormData(form);
        const parametreler = new URLSearchParams(formData);

        const response = await fetch(
            "api/listings.php?" + parametreler.toString()
        );

        if (!response.ok) {
            throw new Error("API bağlantı hatası.");
        }

        const veri = await response.json();

        listings.replaceChildren();

        resultCount.textContent =
            veri.toplam + " ilan bulundu";

        if (veri.ilanlar.length === 0) {

            listings.textContent =
                "Aramanıza uygun ilan bulunamadı.";

            return;
        }

        veri.ilanlar.forEach(ilan => {

            const kart = document.createElement("article");

            kart.className = "gym-listing";

            const baslik = document.createElement("h3");

            baslik.textContent =
                ilan.bolge + " Antrenmanı";

            kart.appendChild(baslik);

            const bilgiler = [
                "📍 " + ilan.sehir + " / " + ilan.ilce,
                "🏋️ " + ilan.salon,
                "📅 " + ilan.tarih,
                "🕒 " + ilan.saat,
                ilan.aciklama
            ];

            bilgiler.forEach(bilgi => {

                const p = document.createElement("p");

                p.textContent = bilgi;

                kart.appendChild(p);

            });

            const etiket = document.createElement("span");

            etiket.className = "demo-tag";
            etiket.textContent = "Örnek ilan";

            kart.appendChild(etiket);

            listings.appendChild(kart);

        });

    } catch (hata) {

        listings.textContent =
            "İlanlar yüklenirken hata oluştu.";

        resultCount.textContent = "Bağlantı hatası";

        console.error(hata);

    }
}

form.addEventListener("submit", function (event) {

    event.preventDefault();

    ilanlariGetir();

});

form.addEventListener("reset", function () {

    setTimeout(ilanlariGetir, 0);

});

ilanlariGetir();
