document.addEventListener("DOMContentLoaded", function () {

    // NOMOR WHATSAPP WARUNG
    const nomorWA = "6285158700238";

    // FILTER KATEGORI MENU
    const tombolKategori = document.querySelectorAll(".kategori-btn");
    const semuaMenu = document.querySelectorAll(".menu-card");

    tombolKategori.forEach(function (tombol) {
        tombol.addEventListener("click", function () {

            tombolKategori.forEach(function (btn) {
                btn.classList.remove("active");
            });

            tombol.classList.add("active");

            const kategori = tombol.dataset.kategori;

            semuaMenu.forEach(function (menu) {
                if (
                    kategori === "Semua" ||
                    menu.dataset.kategori === kategori
                ) {
                    menu.style.display = "";
                } else {
                    menu.style.display = "none";
                }
            });
        });
    });

    // KERANJANG PESANAN
    let keranjang = [];
    try {
        keranjang = JSON.parse(localStorage.getItem("keranjangAGZ")) || [];
    } catch (error) {
        keranjang = [];
    }

    const isiKeranjang = document.getElementById("isi-keranjang");
    const totalElement = document.getElementById("total");
    const subtotalElement = document.getElementById("subtotal");
    const jumlahNav = document.getElementById("jumlah-nav");

    // KUPON DISKON WARUNG AGZ
    let kodeKuponAktif = "";
    let nilaiDiskon = 0;

    const daftarKupon = {
        "AGZ10": {
            persen: 50,
            minimal: 5000,
            maksimal: 10000,
        },
        "HEMAT5": {
            persen: 5,
            minimal: 15000,
            maksimal: 5000,
        }
    };

    function rupiah(angka) {
        return "Rp" + angka.toLocaleString("id-ID");
    }

    function hitungSubtotal() {
        return keranjang.reduce(function (total, item) {
            return total + item.harga * item.jumlah;
        }, 0);
    }

    function hitungDiskon(subtotal) {
        if (!kodeKuponAktif) return 0;

        const kupon = daftarKupon[kodeKuponAktif];

        if (!kupon || subtotal < kupon.minimal) return 0;

        return Math.min(
            subtotal * kupon.persen / 100,
            kupon.maksimal
        );
    }

    function tampilkanKeranjang() {

        isiKeranjang.innerHTML = "";

        let total = 0;
        let jumlah = 0;

        if (keranjang.length === 0) {
            kodeKuponAktif = "";
            nilaiDiskon = 0;

            isiKeranjang.innerHTML = `
                <div class="cart-empty">
                    <h3>Keranjang masih kosong</h3>
                    <p>Yuk, pilih menu makanan favoritmu!</p>
                    <a href="#menu" class="btn-primary">Pilih Menu</a>
                </div>
            `;
        }

        keranjang.forEach(function (item, index) {

            total += item.harga * item.jumlah;
            jumlah += item.jumlah;

            isiKeranjang.innerHTML += `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <h3>${item.nama}</h3>
                        <p>${rupiah(item.harga)}</p>
                    </div>

                    <div class="jumlah-menu">
                        <button class="kurang" data-index="${index}">-</button>
                        <span>${item.jumlah}</span>
                        <button class="tambah" data-index="${index}">+</button>
                    </div>

                    <button class="hapus-menu" data-index="${index}">
                        Hapus
                    </button>
                </div>
            `;
        });

        nilaiDiskon = hitungDiskon(total);

        const totalBayar = total - nilaiDiskon;

        if (subtotalElement) {
            subtotalElement.textContent = rupiah(total);
        }

        if (totalElement) {
            totalElement.textContent = rupiah(totalBayar);
        }

        if (jumlahNav) {
            jumlahNav.textContent = jumlah;
        }

        const elemenDiskon = document.getElementById("diskon");

        if (elemenDiskon) {
            elemenDiskon.textContent = rupiah(nilaiDiskon);
        }
    }

    // TAMBAH MENU
    document.querySelectorAll(".btn-tambah").forEach(function (tombol) {

        tombol.addEventListener("click", function () {

            const kartu = tombol.closest(".menu-card");

            const nama = kartu.querySelector("h3").textContent;
            const hargaTeks = kartu.querySelector(".harga").textContent;
            const harga = Number(hargaTeks.replace(/[^0-9]/g, ""));

            const menuAda = keranjang.find(function (item) {
                return item.nama === nama;
            });

            if (menuAda) {
                menuAda.jumlah++;
            } else {
                keranjang.push({
                    id: Number(tombol.dataset.id),
                    nama: nama,
                    harga: harga,
                    jumlah: 1
                });
            }

            tampilkanKeranjang();
        });
    });

    // TAMBAH, KURANG, DAN HAPUS MENU
    if (isiKeranjang) {
        isiKeranjang.addEventListener("click", function (e) {

            const index = Number(e.target.dataset.index);

            if (e.target.classList.contains("tambah")) {
                keranjang[index].jumlah++;
            }

            else if (e.target.classList.contains("kurang")) {
                keranjang[index].jumlah--;

                if (keranjang[index].jumlah <= 0) {
                    keranjang.splice(index, 1);
                }
            }

            else if (e.target.classList.contains("hapus-menu")) {
                keranjang.splice(index, 1);
            }

            tampilkanKeranjang();
        });
    }

    // TAMPILKAN DAFTAR KUPON YANG TERSEDIA
    function tampilkanDaftarKupon() {
        const wadah = document.getElementById("daftar-kupon");
        const inputKupon = document.getElementById("kode-kupon");

        if (!wadah) return;

        wadah.innerHTML = "";

        Object.keys(daftarKupon).forEach(function (kode) {
            const k = daftarKupon[kode];

            const kartu = document.createElement("div");
            kartu.className = "kupon-item";
            kartu.innerHTML = `
                <div class="kupon-info">
                    <strong>${kode}</strong>
                    <span>Diskon ${k.persen}% (maks. ${rupiah(k.maksimal)})</span>
                    <small>Min. belanja ${rupiah(k.minimal)}</small>
                </div>
                <button type="button" class="kupon-pakai">Pakai</button>
            `;

            kartu.querySelector(".kupon-pakai").addEventListener("click", function () {
                if (inputKupon) inputKupon.value = kode;
                gunakanKupon();
            });

            wadah.appendChild(kartu);
        });
    }

    // GUNAKAN KUPON
    function gunakanKupon() {

        const input = document.getElementById("kode-kupon");
        const pesanKupon = document.getElementById("pesan-kupon");

        if (!input || !pesanKupon) return;

        const kode = input.value.trim().toUpperCase();

        if (!daftarKupon[kode]) {
            pesanKupon.textContent = "Kode kupon tidak valid!";
            pesanKupon.style.color = "red";
            return;
        }

        const subtotal = hitungSubtotal();

        if (subtotal < daftarKupon[kode].minimal) {
            pesanKupon.textContent =
                "Minimal belanja " +
                rupiah(daftarKupon[kode].minimal);

            pesanKupon.style.color = "red";
            return;
        }

        kodeKuponAktif = kode;

        tampilkanKeranjang();

        pesanKupon.textContent =
            "Kupon berhasil digunakan! Diskon " +
            rupiah(nilaiDiskon);

        pesanKupon.style.color = "green";
    }

    // tampilkan daftar kupon saat halaman dibuka
    tampilkanDaftarKupon();

    const tombolKupon = document.getElementById("btn-kupon");

    if (tombolKupon) {
        tombolKupon.addEventListener("click", gunakanKupon);
    }

    // PESAN MELALUI WHATSAPP
    async function pesanWhatsApp() {
        if (keranjang.length === 0) {
            alert("Keranjang kamu masih kosong!");
            return;
        }

        const namaPembeli = document.getElementById("nama-pembeli").value.trim();
        const noHp = document.getElementById("hp-pembeli").value.trim();

        if (!namaPembeli || !noHp) {
            alert("Isi nama dan nomor HP dulu ya.");
            return;
        }

        let pesan = "Halo, saya ingin memesan:\n\n";
        let total = 0;

        keranjang.forEach(function (item) {
            const subtotal = item.harga * item.jumlah;
            pesan += item.nama + " x" + item.jumlah + " = " + rupiah(subtotal) + "\n";
            total += subtotal;
        });

        nilaiDiskon = hitungDiskon(total);
        pesan += "\nSubtotal: " + rupiah(total);

        if (kodeKuponAktif) {
            pesan += "\nKode Kupon: " + kodeKuponAktif;
            pesan += "\nDiskon: " + rupiah(nilaiDiskon);
        }

        pesan += "\nTotal Pembayaran: " + rupiah(total - nilaiDiskon);
        pesan += "\nTerima kasih.";

        const tombol = document.getElementById("btn-checkout");
        const tabWA = window.open("", "_blank");
        tombol.disabled = true;

        try {
            const respon = await fetch("pesan.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    nama: namaPembeli,
                    no_hp: noHp,
                    kupon: kodeKuponAktif,
                    items: keranjang
                })
            });
            const hasil = await respon.json();

            if (!hasil.ok) throw new Error(hasil.message);

            const teks = "Pesanan #" + hasil.pesanan_id + " - " + namaPembeli + "\n" + pesan;
            const url = "https://wa.me/" + nomorWA + "?text=" + encodeURIComponent(teks);

            if (tabWA) tabWA.location.href = url;
            else window.location.href = url;

            keranjang = [];
            tampilkanKeranjang();
        } catch (error) {
            if (tabWA) tabWA.close();
            alert("Pesanan gagal disimpan: " + error.message);
        } finally {
            tombol.disabled = false;
        }
    }

    // TOMBOL PESAN
    const tombolCheckout = document.getElementById("btn-checkout");

    if (tombolCheckout) {
        tombolCheckout.addEventListener("click", pesanWhatsApp);
    }

    // TOMBOL HUBUNGI WHATSAPP
    const kontakWA = document.getElementById("kontak-wa");

    if (kontakWA) {
        kontakWA.addEventListener("click", function (e) {
            e.preventDefault();

            const pesan =
                "Halo, saya ingin bertanya tentang menu Warung Makan AGZ.";

            window.open(
                "https://wa.me/" + nomorWA +
                "?text=" + encodeURIComponent(pesan),
                "_blank"
            );
        });
    }

    // STATUS JAM OPERASIONAL
    const statusWarung = document.getElementById("status-warung");

    function cekJamWarung() {

        if (!statusWarung) return;

        const sekarang = new Date();
        const jam = sekarang.getHours();

        if (jam >= 8 && jam < 22) {
            statusWarung.textContent = "Warung Sedang Buka";
        } else {
            statusWarung.textContent = "Warung Sedang Tutup";
        }
    }

    cekJamWarung();

    // ANIMASI SCROLL
    const elemenReveal = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {

        const observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("tampil");
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.15
        });

        elemenReveal.forEach(function (elemen) {
            observer.observe(elemen);
        });

    } else {

        elemenReveal.forEach(function (elemen) {
            elemen.classList.add("tampil");
        });
    }

    // TOMBOL KEMBALI KE ATAS
    const tombolAtas = document.getElementById("back-top");

    if (tombolAtas) {

        window.addEventListener("scroll", function () {

            if (window.scrollY > 300) {
                tombolAtas.classList.add("show");
            } else {
                tombolAtas.classList.remove("show");
            }

        });

        tombolAtas.addEventListener("click", function () {

            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });

        });
    }

    // MENU NAVBAR HP
    const tombolToggle = document.getElementById("menu-toggle");
    const navMenu = document.getElementById("nav-menu");

    if (tombolToggle && navMenu) {

        tombolToggle.addEventListener("click", function () {
            navMenu.classList.toggle("active");
        });

        navMenu.querySelectorAll("a").forEach(function (link) {

            link.addEventListener("click", function () {
                navMenu.classList.remove("active");
            });

        });
    }

    // TAMPILKAN KERANJANG AWAL
    tampilkanKeranjang();

});