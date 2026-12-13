
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Makan AGZ | Makanan Enak</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- NAVBAR -->
    <header class="header">
        <nav class="navbar">
            <a href="#beranda" class="logo">
                Warung <span>Makan AGZ.</span>
            </a>

            <ul class="nav-menu" id="nav-menu">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><a href="admin/login.php">Admin</a></li>
            </ul>

            <a href="#keranjang" class="nav-cart">
                <span>Keranjang</span>
                <span id="jumlah-nav">0</span>
            </a>

            <button class="menu-toggle" id="menu-toggle"
                aria-label="Buka menu"></button>
        </nav>
    </header>

    <!-- BERANDA -->
    <section id="beranda" class="hero">
        <div class="hero-content reveal">
            <span class="label">Selamat Datang di Warung makan AGZ</span>
           

            <h1 style="text-align: right;">
                Makanan <span>Enak,Lezat</span> dan view pemandangan yang indah
               
            </h1>

            <p>
                Berbagai menu makanan dan minuman dengan
                rasa nikmat serta harga yang bersahabat.
            </p>

            <div class="hero-buttons">
                <a href="#menu" class="btn-primary">Lihat Menu</a>
                <a href="#tentang" class="btn-outline">Tentang Kami</a>
            </div>

            <div class="hero-info">
                <div>
                    <h3>Enak</h3>
                    <p>Rasa nikmat</p>
                </div>
                <div>
                    <h3>Hemat</h3>
                    <p>Harga bersahabat</p>
                </div>
                <div>
                    <h3>Mudah</h3>
                    <p>Pesan online</p>
                </div>
            </div>
        </div>

        <div class="hero-image reveal">
            <img src="assets/images/Suasana Warung.jpeg"
                alt="Hidangan makanan Warung Makan AGZ">

            <div class="image-caption">
                <strong>Warung Makan AGZ</strong>
                <span>Enak, Hemat, dan Mengenyangkan</span>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="features">
        <div class="feature-card reveal">   
            <h3>Banyak Pilihan Loh!</h3>
            <p>Tersedia berbagai makanan dan minuman favorit.</p>
        </div>

        <div class="feature-card reveal">
            <h3>Harga Sangat Terjangkau</h3>
            <p style="text-align: left;">Makanan enak dengan harga ramah di kantong.</p>
        </div>

        <div class="feature-card reveal">
            <h3>Pesan Lebih Mudah</h3>
            <p>Pemesanan praktis langsung melalui WhatsApp.</p>
        </div>
    </section>

    <!-- PROMO -->
    <section class="promo reveal">
        <div class="promo-text">
            <span>SPESIAL UNTUK KAMU</span>
            <h2>Lapar? Yuk, Makan Enak!</h2>
            <p>
                Pilih makanan favoritmu dan nikmati
                hidangan lezat dari Warung AGZ.
            </p>
            <a href="#menu" class="btn-light">Lihat Pilihan Menu</a>
        </div>

        <div class="promo-image">
            <img src="assets/images/WhatsApp Image 2026-10-31 at 09.23.17.jpeg"
                alt="Menu makanan spesial">
        </div>
    </section>

    <!-- MENU -->
    <section id="menu" class="menu-section">
        <div class="section-heading reveal">
            <span>MENU PILIHAN</span>
            <h2>Daftar Menu Kami</h2>
            <p>Pilih makanan dan minuman favoritmu.</p>
        </div>

        <div class="kategori reveal">
            <button class="kategori-btn active"
                data-kategori="Semua">Semua</button>
            <button class="kategori-btn"
                data-kategori="Aneka Nasi">Aneka Nasi</button>
            <button class="kategori-btn"
                data-kategori="Aneka Mie">Aneka Mie</button>
            <button class="kategori-btn"
                data-kategori="Camilan">Camilan</button>
            <button class="kategori-btn"
                data-kategori="Minuman">Minuman</button>
        </div>

        <div id="daftar-menu" class="daftar-menu">
            <?php
            require 'config/koneksi.php';
            $daftar = mysqli_query($conn, "SELECT m.*, k.nama_kategori FROM menu m JOIN kategori k ON k.id=m.kategori_id WHERE m.status='tersedia' ORDER BY m.id");
            while ($item = mysqli_fetch_assoc($daftar)):
            ?>
            <div class="menu-card" data-kategori="<?= htmlspecialchars($item['nama_kategori']) ?>">
                <img src="assets/images/<?= rawurlencode($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_menu']) ?>" onerror="this.src='assets/images/Logo.jpeg'">
                <div class="menu-info">
                    <h3><?= htmlspecialchars($item['nama_menu']) ?></h3>
                    <p class="harga">Rp<?= number_format($item['harga'],0,',','.') ?></p>
                    <button class="btn-tambah" data-id="<?= (int)$item['id'] ?>">Tambah Pesanan</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- KERANJANG -->
         <section id="keranjang" class="cart-section">
        <div class="cart-container reveal">
            <div class="cart-heading">
                <span>PESANAN KAMU</span>
                <h2>Keranjang Pesanan</h2>
                <p>Periksa kembali makanan yang kamu pilih.</p>
            </div>

            <div id="isi-keranjang" class="cart-items">
                <div class="cart-empty">
                    <span></span>
                    <h3>Keranjang masih kosong</h3>
                    <p>Yuk, pilih menu makanan favoritmu!</p>
                    <a href="#menu" class="btn-primary">Pilih Menu</a>
                </div>
            </div>

          <div class="cart-summary">

    <div class="kupon-box">
        <h3>🎟️ Ada Voucher Diskon!!</h3>
        <p>Masukkan kode kupon untuk mendapatkan potongan harga.</p>
        
        <div id="daftar-kupon" class="kupon-list"></div>
        <div class="kupon-input">
            <input type="text" id="kode-kupon"
                placeholder="Masukkan kode kupon">
            <button type="button" id="btn-kupon">
                Gunakan
            </button>
        </div>

        <p id="pesan-kupon"></p>
    </div>

    <div class="total-row">
        <span>Subtotal</span>
        <h3 id="subtotal">Rp0</h3>
    </div>

    <div class="total-row">
        <span>Diskon</span>
        <h3 id="diskon">Rp0</h3>
    </div>

    <div class="total-row">
        <span>Total Pembayaran</span>
        <h3 id="total">Rp0</h3>
    </div>
    
    <input type="text" id="nama-pembeli" placeholder="Nama kamu"
         style="width:100%; padding:12px; margin-bottom:10px;">
    <input type="tel" id="hp-pembeli" placeholder="Nomor HP"
          style="width:100%; padding:12px; margin-bottom:12px;">

    <button class="btn-checkout" id="btn-checkout">
        Pesan Sekarang melalui WhatsApp
    </button>
</div>
    </section>

    <!-- TENTANG -->
    <section id="tentang" class="about-section">
        <div class="about-image reveal">
            <img
                src="assets/images/Logo.jpeg"
                alt="Hidangan Warung AGZ">
        </div>

        <div class="about-content reveal">
            <span>TENTANG KAMI</span>
            <h2>Kenapa Saya Memilih Konsep ini??</h2>

            <p>
               Karena Saya penasaran dengan cara membuat web ini,dan saya juga terinpirasi dari web nya Gacoan
            </p>

            <p>
               Jadi saya ingin belajar cara membuat website ini 
            </p>

            <a href="#menu" class="btn-primary">Lihat Menu Kami</a>
        </div>
    </section>


    <!-- KONTAK -->
    <section id="kontak" class="contact-section">
        <div class="contact-content reveal">
            <span>HUBUNGI KAMI</span>
            <h2>Ingin Memesan?</h2>
            <p>
                Jangan ragu untuk menghubungi kami.
                Kami siap menerima pesananmu.
            </p>

            <a href="#" id="kontak-wa" class="btn-primary">
                Hubungi WhatsApp
            </a>
        </div>

        <div class="hours-card reveal">
            <h3>Jam Operasional</h3>

            <div id="status-warung" class="status-warung">
                Memeriksa jam operasional
            </div>

            <div class="hours-row">
                <span>Senin - Minggu</span>
                <strong>08.00 - 22.00</strong>
            </div>

            <p>Waktu operasional dapat berubah pada hari tertentu.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div>
                <h2>Warung <span>Makan AGZ.</span></h2>
                <p>Makanan enak, harga bersahabat.</p>
            </div>

            <div class="footer-links">
                <a href="#beranda">Beranda</a>
                <a href="#menu">Menu</a>
                <a href="#tentang">Tentang</a>
                <a href="#kontak">Kontak</a>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2026 Warung Makan AGZ. Semua Hak Dilindungi.</p>
        </div>
    </footer>

    <button id="back-top" class="back-top" aria-label="Kembali ke atas">
        ↑
    </button>

    <script src="assets/js/script.js"></script>
</body>
</html>
