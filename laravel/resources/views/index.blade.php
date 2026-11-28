<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT.YUKIDO POWER TEKNIK</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=9">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="top-nav">
        <div class="nav-left">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO Logo" class="logo-img">
                <span class="logo-icon"></span>
                <span class="logo-text">YUKIDO</span>
                <span class="logo-sub">ユキドジャパンテクノロジ</span>
            </a>
        </div>

        <div class="nav-center">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="topSearchInput" name="q" placeholder="Pencarian">
            </div>
        </div>

        <div class="nav-right">
            <div class="nav-icons">
                <a href="{{ url('/keranjang') }}" class="icon-btn cart-btn" aria-label="Keranjang Belanja">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <button class="btn-cs" type="button">
                    <i class="fas fa-headset"></i> BANTUAN CS
                </button>
                <a href="{{ url('/login') }}" class="icon-btn" style="text-decoration: none; color: inherit;" aria-label="Masuk atau Akun">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- ================= SIDEBAR GLASSY ================= -->
    <aside class="sidebar" id="sidebar" aria-hidden="true">
        <div class="sidebar-header">
            <a href="{{ url('/') }}" class="sidebar-brand">
                <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO">
                <span>
                    <strong>YUKIDO</strong>
                    <small>POWER TEKNIK</small>
                </span>
            </a>

            <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Tutup menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- LOGIN / AKUN -->
        <a href="{{ url('/login') }}" class="sidebar-welcome" id="sidebarWelcomeCard">
            <div class="sidebar-welcome-icon">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <h4 id="sidebarWelcomeName">Masuk / Daftar</h4>
                <p id="sidebarWelcomeSub">Kelola akun dan pesanan Anda</p>
            </div>
            <i class="fas fa-chevron-right"></i>
        </a>

        <!-- MENU NAVIGASI -->
        <nav class="sidebar-menu">
            <a href="{{ url('/') }}" class="menu-item">
                <i class="fas fa-house"></i>
                <span>Beranda</span>
            </a>

            <a href="{{ url('/produk') }}" class="menu-item">
                <i class="fas fa-cube"></i>
                <span>Semua Produk</span>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>

            <a href="{{ url('/kategori-produk') }}" class="menu-item">
                <i class="fas fa-layer-group"></i>
                <span>Kategori Produk</span>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>

            <a href="{{ url('/garansi') }}" class="menu-item">
                <i class="fas fa-shield-alt"></i>
                <span>Klaim Garansi</span>
            </a>

            <a href="{{ url('/gallery') }}" class="menu-item">
                <i class="fas fa-images"></i>
                <span>Gallery</span>
            </a>

            <a href="{{ url('/lokasi') }}" class="menu-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>Lokasi</span>
            </a>

            <a href="{{ url('/keranjang') }}" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span>Keranjang</span>
                <span class="menu-badge" id="sidebarCartBadge">0 Item</span>
            </a>

            <a href="{{ url('/login') }}" class="menu-item">
                <i class="fas fa-user-circle"></i>
                <span>Akun</span>
            </a>
        </nav>

        <!-- TELEMETRY -->
        <div class="sidebar-footer">
            <div class="telemetry-card">
                <div class="telemetry-icon">
                    <i class="fas fa-gauge-high"></i>
                </div>
                <div class="telemetry-info">
                    <strong>YUKIDO TELEMETRY</strong>
                    <span>
                        <i class="telemetry-dot"></i>
                        ONLINE
                    </span>
                </div>
            </div>
        </div>
    </aside>

    <!-- BACKDROP -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-container full-image-mode">
                <img src="{{ asset('images/yukido.png') }}" alt="Banner Promo YUKIDO" class="iklan-hero-img-full">
            </div>
        </section>

        <!-- Kategori Pilihan -->
        <section class="kategori-section">
            <div class="kategori-top-bar">
                <h2 class="kategori-section-heading">KATEGORI PRODUK</h2>
            </div>

            <div class="slider-container">
                <button class="kategori-scroll-btn kategori-scroll-prev" id="kategoriScrollPrev" type="button" aria-label="Geser kategori ke kiri">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="kategori-slider" id="kategoriSlider">
                    <div class="kategori-card">
                        <div class="kategori-image">
                            <img src="{{ asset('images/air_tools.png') }}" alt="Air Tools">
                            <span class="kategori-badge">19 Part</span>
                        </div>
                        <div class="kategori-info">
                            <h3>AIR TOOLS</h3>
                            <p>Compressor, air click valve, air impact wrench, sand blaster, air nailer gun, spraygun.</p>
                            <a href="{{ url('/kategori-produk') }}" class="btn-katalog">BUKA KATALOG <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="kategori-card">
                        <div class="kategori-image">
                            <img src="{{ asset('images/pneumatic.png') }}" alt="Pneumatic">
                            <span class="kategori-badge">16 Part</span>
                        </div>
                        <div class="kategori-info">
                            <h3>PNEUMATIC</h3>
                            <p>Recoil hose PU, air hose compressor, tire pipe air hose, air hose PVC nylon, air filter.</p>
                            <a href="{{ url('/kategori-produk') }}" class="btn-katalog">BUKA KATALOG <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="kategori-card">
                        <div class="kategori-image">
                            <img src="{{ asset('images/automotive.png') }}" alt="Automotive">
                            <span class="kategori-badge">58 Part</span>
                        </div>
                        <div class="kategori-info">
                            <h3>AUTOMOTIVE</h3>
                            <p>Dongkrak, alas kerja mekanik, pompa angin, alat pengukur tekanan angin, pompa tangan.</p>
                            <a href="{{ url('/kategori-produk') }}" class="btn-katalog">BUKA KATALOG <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="kategori-card">
                        <div class="kategori-image">
                            <img src="{{ asset('images/hand_tools.png') }}" alt="Hand Tools">
                            <span class="kategori-badge">100+ Part</span>
                        </div>
                        <div class="kategori-info">
                            <h3>HAND TOOLS</h3>
                            <p>Kunci ring pas, kunci L, palu, kunci sok, kunci inggris, alat pemotong presisi, dan aneka kunci bengkel.</p>
                            <a href="{{ url('/kategori-produk') }}" class="btn-katalog">BUKA KATALOG <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <button class="kategori-scroll-btn kategori-scroll-next" id="kategoriScrollNext" type="button" aria-label="Geser kategori ke kanan">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </section>

        <!-- Produk Rekomendasi -->
        <section class="produk-section">
            <div class="section-header">
                <div>
                    <div class="section-badge">
                        <span class="badge-red">TOOLS SELECTION</span>
                        STOK TERSEDIA &amp; TERUJI
                    </div>
                    <h2 class="section-title">PRODUK POPULER</h2>
                </div>
            </div>

            <div class="produk-grid" id="homeProdukGrid">
                <div class="produk-card">
                    <div class="produk-image">
                        <img src="{{ asset('images/impack_wreck.png') }}" alt="Impact Wrench">
                        <span class="badge-terlaris">TERLARIS</span>
                        <span class="sku">AB8-600FW</span>
                    </div>
                    <div class="produk-info">
                        <div class="produk-header">
                            <span class="produk-type">MESIN PEMBUKA BAUT 600Nm</span>
                            <span class="rating">
                                <i class="fas fa-star"></i> 0 (0)
                            </span>
                        </div>
                        <h3>YUKIDO CORDLESS IMPACT WRENCH 600Nm</h3>
                        <p class="produk-desc">Mesin pembuka baut tanpa kabel dengan torsi maksimal 600 Nm, cocok untuk membantu pekerjaan otomotif dan perbengkelan.</p>
                        <div class="produk-footer">
                            <div>
                                <span class="label">HARGA RESMI</span>
                                <span class="harga">Rp 1.900.000</span>
                            </div>
                            <div class="produk-actions">
                                <a href="{{ url('/detail-produk') }}" class="btn-detail" style="text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                    <i class="fas fa-info-circle"></i> DETAIL
                                </a>
                                <button class="btn-beli" type="button">
                                    <i class="fas fa-shopping-cart"></i> BELI
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION VIDEO TIKTOK YUKIDO -->
        <section class="video-yukido-section">
            <div class="video-header">
                <div class="video-header-left">
                    <span class="video-badge"><i class="fab fa-tiktok"></i> YUKIDO OFFICIAL TIKTOK</span>
                    <h2>KENALI PRODUK YUKIDO LEBIH DEKAT</h2>
                    <p>Temukan informasi produk, cara penggunaan, dan keunggulan peralatan Yukido melalui video TikTok berikut.</p>
                </div>
                <div class="video-header-right">
                    <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-follow-tiktok">
                        <i class="fab fa-tiktok"></i> Follow TikTok @PT.YUKIDO POWER TEKNIK <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="video-yukido-grid">
                <!-- VIDEO 1 -->
                <div class="video-yukido-card">
                    <a href="https://www.tiktok.com/@pt.yukido.power.teknik/video/7451798048012913926?is_from_webapp=1&sender_device=pc&web_id=7703178556411708946"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="video-thumbnail tiktok-thumbnail">
                        <div class="tiktok-placeholder">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <span class="tiktok-play">
                            <i class="fas fa-play"></i>
                        </span>
                    </a>

                    <div class="video-info">
                        <span class="video-category">PRODUCT HIGHLIGHT</span>
                        <h3>Kenali Produk Unggulan Yukido</h3>
                        <p>
                            Kenali fitur dan keunggulan produk Yukido
                            untuk menunjang pekerjaan Anda.
                        </p>
                        <a href="https://www.tiktok.com/@pt.yukido.power.teknik/video/7451798048012913926?is_from_webapp=1&sender_device=pc&web_id=7703178556411708946"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="video-link">
                            TONTON DI TIKTOK
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- VIDEO 2 -->
                <div class="video-yukido-card">
                    <a href="https://www.tiktok.com/@pt.yukido.power.teknik/video/7686702337175391496?is_from_webapp=1&sender_device=pc&web_id=7703178556411708946"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="video-thumbnail tiktok-thumbnail">
                        <div class="tiktok-placeholder">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <span class="tiktok-play">
                            <i class="fas fa-play"></i>
                        </span>
                    </a>

                    <div class="video-info">
                        <span class="video-category">HOW TO USE</span>
                        <h3>Tutorial Penggunaan Peralatan</h3>
                        <p>
                            Pelajari cara menggunakan peralatan Yukido
                            dengan tepat dan efektif.
                        </p>
                        <a href="https://www.tiktok.com/@pt.yukido.power.teknik/video/7686702337175391496?is_from_webapp=1&sender_device=pc&web_id=7703178556411708946"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="video-link">
                            TONTON DI TIKTOK
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- VIDEO 3 -->
                <div class="video-yukido-card">
                    <a href="https://www.tiktok.com/@pt.yukido.power.teknik/video/7656005261038996743?is_from_webapp=1&sender_device=pc&web_id=7703178556411708946"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="video-thumbnail tiktok-thumbnail">
                        <div class="tiktok-placeholder">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <span class="tiktok-play">
                            <i class="fas fa-play"></i>
                        </span>
                    </a>

                    <div class="video-info">
                        <span class="video-category">PRODUCT DEMO</span>
                        <h3>Demonstrasi Performa Produk</h3>
                        <p>
                            Lihat performa dan kemampuan produk Yukido
                            saat digunakan.
                        </p>
                        <a href="https://www.tiktok.com/@pt.yukido.power.teknik/video/7656005261038996743?is_from_webapp=1&sender_device=pc&web_id=7703178556411708946"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="video-link">
                            TONTON DI TIKTOK
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- VIDEO 4 -->
                <div class="video-yukido-card">
                    <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="video-thumbnail tiktok-thumbnail">
                        <div class="tiktok-placeholder">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <span class="tiktok-play">
                            <i class="fas fa-play"></i>
                        </span>
                    </a>

                    <div class="video-info">
                        <span class="video-category">TIPS &amp; INFORMATION</span>
                        <h3>Tips Perawatan Peralatan</h3>
                        <p>
                            Dapatkan tips perawatan untuk menjaga
                            performa dan usia pakai alat.
                        </p>
                        <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="video-link">
                            TONTON DI TIKTOK
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dari Sirkuit ke Jalan Raya -->
        <section class="sirkuit-section">
            <div class="sirkuit-content">
                <div class="sirkuit-image">
                    <video autoplay loop muted playsinline style="width: 100%; height: 600px; border-radius: 12px; object-fit: cover;">
                        <source src="{{ asset('videos/yukido_race.mp4') }}" type="video/mp4">
                        Browser Anda tidak mendukung tag video.
                    </video>

                    <div class="sirkuit-badge">
                        <span class="badge-red">YUKIDO TOOLS &amp; EQUIPMENT</span>
                        <h3>STANDAR BENGKEL PROFESIONAL</h3>
                        <p>Perkakas heavy-duty andalan mekanik untuk segala kebutuhan perbaikan dan industri.</p>
                    </div>

                    <div class="sirkuit-stats">
                        <div class="stat">
                            <div class="stat-number">100%</div>
                            <div class="stat-label">PRESISI AKURAT</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Daya Tahan Kerja</div>
                        </div>
                    </div>
                </div>

                <div class="sirkuit-info">
                    <div class="section-badge">
                        <i class="fas fa-flag-checkered"></i>
                        RACING HERITAGE &amp; ENGINEERING
                    </div>
                    <h2 class="section-title">DARI UJI COBA EKSTRIM SIRKUIT KE KINERJA PROFESIONAL</h2>
                    <p class="section-description">
                        Perkakas dan komponen YUKIDO bukan sekadar alat biasa. Setiap produk lahir dari tempaan ketat di sirkuit balap nasional untuk menguji daya tahan material di bawah tekanan maksimal.
                    </p>

                    <div class="sirkuit-features">
                        <div class="feature">
                            <i class="fas fa-fire"></i>
                            <div>
                                <h4>Ketahanan di Bawah Tekanan Ekstrim</h4>
                                <p>Teruji konsisten menahan gesekan, panas tinggi, dan beban kerja berat tanpa mengalami penurunan performa sedikit pun.</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i class="fas fa-medal"></i>
                            <div>
                                <h4>Standar Kualitas Juara</h4>
                                <p>Mengusung presisi tingkat tinggi yang sama seperti yang diandalkan oleh tim balap profesional kelas kejuaraan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="sirkuit-buttons">
                        <a href="{{ url('/tim-balap') }}" class="btn-primary">
                            TIM BALAP YUKIDO <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="{{ url('/garansi') }}" class="btn-secondary" style="text-decoration: none;">
                            <i class="fas fa-shield-alt"></i> INFO GARANSI
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Lokasi -->
        <section class="lokasi-section">
            <div class="section-header">
                <div>
                    <div class="section-badge">SHOWROOM &amp; WORKSHOP</div>
                    <h2 class="section-title">PT YUKIDO POWER TEKNIK</h2>
                </div>
                <p class="section-description">
                    Layanan pemasangan mekanik profesional, dyno test tuning, dan pembelian part langsung dengan inspeksi visual.
                </p>
            </div>

            <div class="lokasi-content">
                <div class="lokasi-info">
                    <div class="lokasi-header">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>PT YUKIDO POWER TEKNIK</h3>
                            <a href="{{ url('/lokasi') }}" class="link-small">LIHAT DETAIL LOKASI</a>
                        </div>
                    </div>

                    <div class="lokasi-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <span class="label">JAM OPERASIONAL :</span>
                                <span class="value">Senin - Sabtu: 08.00 - 18.00 WIB</span>
                            </div>
                        </div>

                        <div class="detail-item">
                            <i class="fas fa-map-pin"></i>
                            <div>
                                <span class="label">ALAMAT SHOWROOM:</span>
                                <span class="value">Caringin, Kec. Legok, Kab. Tangerang, Banten</span>
                                <span class="sub-value">PT YUKIDO POWER TEKNIK</span>
                            </div>
                        </div>

                        <div class="detail-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <span class="label">HOTLINE:</span>
                                <span class="value phone">+62 21 5599-AUTO (Ext. 02)</span>
                            </div>
                        </div>
                    </div>

                    <div class="lokasi-buttons">
                        <a href="{{ url('/lokasi') }}" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-map"></i> BUKA PETA LENGKAP
                        </a>
                        <a href="https://maps.google.com/?q=-6.3210488,106.5761421" target="_blank" rel="noopener noreferrer" class="btn-secondary" style="text-decoration: none;">
                            <i class="fab fa-google"></i> GOOGLE MAPS
                        </a>
                    </div>
                </div>

                <div class="lokasi-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.1234567890!2d106.5761421!3d-6.3210488!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e300280ab073%3A0xb4870f8cc5be134d!2sPT%20YUKIDO%20POWER%20TEKNIK!5e0!3m2!1sid!2sid!4v1728700000000!5m2!1sid!2sid"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Lokasi PT Yukido Power Teknik">
                    </iframe>
                    <div class="map-info">
                        <span><i class="fas fa-map-marker-alt"></i> GPS: -6.3210° S, 106.5783° E | ELEVASI: 18M</span>
                        <span>LOKASI TERVERIFIKASI PT YUKIDO POWER TEKNIK</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer YUKIDO dengan Layout Tekiro-Style -->
        <footer class="footer-yukido">
            <div class="footer-container">
                <div class="footer-col footer-brand">
                    <div class="brand-logo">
                        <span class="logo-text"><span class="red-text">YUKIDO</span>®</span>
                        <span class="logo-sub">ユキドジャパンテクノロジー</span>
                    </div>
                    <p class="brand-desc">
                        YUKIDO Tools adalah merek terpercaya untuk produk perkakas dan alat teknik berkualitas tinggi berstandar Jepang, dirancang untuk memenuhi tingginya tuntutan kerja di industri, bengkel profesional, hingga garasi Anda.
                    </p>
                    <div class="copyright-text">
                        YUKIDO® 2026 – HAK CIPTA DILINDUNGI.
                    </div>
                </div>

                <div class="footer-col footer-sitemap">
                    <h3>SITEMAP &amp; SUPPORT</h3>
                    <ul>
                        <li><a href="{{ url('/produk') }}">E-KATALOG PRODUK</a></li>
                        <li><a href="{{ url('/lokasi') }}">LOKASI &amp; BENGKEL</a></li>
                        <li><a href="{{ url('/garansi') }}">KLAIM GARANSI</a></li>
                        <li><a href="{{ url('/tim-balap') }}">TIM BALAP YUKIDO</a></li>
                    </ul>
                </div>

                <div class="footer-col footer-social-store">
                    <div class="store-section">
                        <h3>OFFICIAL STORE</h3>
                        <div class="store-badges">
                            <a href="#" target="_blank" rel="noopener noreferrer" class="store-badge tokped-btn">
                                <img src="{{ asset('images/tokopedia.png') }}" alt="Tokopedia" class="icon-tokped-asli"> Tokopedia
                            </a>
                            <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa" target="_blank" rel="noopener noreferrer" class="store-badge tiktok-btn">
                                <i class="fab fa-tiktok"></i> TikTok Shop
                            </a>
                            <a href="https://id.shp.ee/5iRfotBL" target="_blank" rel="noopener noreferrer" class="store-badge shopee-btn">
                                <i class="fas fa-shopping-bag"></i> Shopee
                            </a>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="store-badge lazada-btn">
                                <i class="fas fa-heart"></i> Lazada
                            </a>
                        </div>
                    </div>

                    <div class="follow-section">
                        <h3>FOLLOW US</h3>
                        <div class="social-circles">
                            <a href="#" target="_blank" rel="noopener noreferrer" class="social-btn facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/yukido_official?mdxt=OHEwZW41MzNrcWth" target="_blank" rel="noopener noreferrer" class="social-btn instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa" target="_blank" rel="noopener noreferrer" class="social-btn tiktok" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                            <a href="https://youtube.com/@ptyukidopowerteknik?si=bgxC51Sionfmf3rR" target="_blank" rel="noopener noreferrer" class="social-btn youtube" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Floating Button -->
        <button class="floating-btn" id="chatbotToggle" type="button">
            <i class="fas fa-robot"></i> TANYA AI
        </button>
    </main>

    <!-- === AI CHATBOT WIDGET === -->
    <div class="chatbot-container" id="chatbotContainer">
        <div class="chatbot-header">
            <div class="chatbot-title">
                <i class="fas fa-robot"></i>
                <div>
                    <strong>YUKIDO AI Assistant</strong>
                    <span class="chatbot-status">Online</span>
                </div>
            </div>
            <button class="chatbot-close" id="chatbotClose" type="button" aria-label="Tutup Chatbot">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot-message">
                Halo! 👋 Saya asisten virtual YUKIDO. Ada yang bisa saya bantu? <br><br>
                <i>Coba ketik: "garansi", "ongkir", "lokasi", atau "cara bayar"</i>
            </div>
        </div>

        <div class="chatbot-input-area">
            <input type="text" id="chatbotInput" name="chatbot_message" placeholder="Ketik pertanyaan Anda...">
            <button id="chatbotSend" type="button" aria-label="Kirim Pesan">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/home-api.js') }}"></script>
</body>
</html>