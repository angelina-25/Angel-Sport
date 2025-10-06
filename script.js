document.addEventListener("DOMContentLoaded", () => {
    // 🌙 Dark Mode
    const toggleBtn = document.createElement("button");
    toggleBtn.textContent = "🌙 Dark Mode";
    toggleBtn.classList.add("btn", "btn-primary");
    document.querySelector("header").appendChild(toggleBtn);

    toggleBtn.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        toggleBtn.textContent = document.body.classList.contains("dark-mode")
            ? "☀️ Light Mode" : "🌙 Dark Mode";
    });

    // 🔍 Pencarian Produk
    const searchInput = document.getElementById("searchInput");
    const produkCards = document.querySelectorAll(".card");

    // Buat elemen pesan "tidak ditemukan"
    const noResultMsg = document.createElement("p");
    noResultMsg.textContent = "Produk tidak ditemukan";
    noResultMsg.style.display = "none";
    noResultMsg.style.fontWeight = "bold";
    noResultMsg.style.color = "red";

    // Tambahkan pesan ke bawah search box
    if (searchInput) {
        searchInput.insertAdjacentElement("afterend", noResultMsg);

        searchInput.addEventListener("input", () => {
            const keyword = searchInput.value.toLowerCase();
            let adaHasil = false;

            produkCards.forEach(card => {
                const nama = card.querySelector("h3").textContent.toLowerCase();
                if (nama.includes(keyword)) {
                    card.style.display = "";
                    adaHasil = true;
                } else {
                    card.style.display = "none";
                }
            });

            noResultMsg.style.display = adaHasil ? "none" : "block";
        });
    }

    // 💬 Testimoni Pelanggan (DOM Manipulation)
    const testimoniList = document.getElementById("testimoni-list");
    if (testimoniList) {
        const testimoniData = [
            { nama: "Dewi", pesan: "Sepatunya nyaman banget dipakai lari!" },
            { nama: "Ayu", pesan: "Pengiriman cepat, barang sesuai gambar." },
            { nama: "Intan", pesan: "Jersey volinya keren dan adem dipakai." }
        ];

        testimoniData.forEach(testi => {
            const div = document.createElement("div");
            div.classList.add("card");
            div.innerHTML = `<h4>${testi.nama}</h4><p>"${testi.pesan}"</p>`;
            testimoniList.appendChild(div);
        });
    }
});
