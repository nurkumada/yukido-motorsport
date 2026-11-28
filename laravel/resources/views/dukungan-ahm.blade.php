<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dukungan AHM - YUKIDO Motorsport</title>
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
                <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO Motorsport Logo" class="logo-img">
                <span class="logo-icon"></span>
                <span class="logo-text">YUKIDO</span>
                <span class="logo-sub">ユキドジャパンテクノロジ</span>
            </a>
        </div>

        <div class="nav-center">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Pencarian">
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

    <!-- Sidebar -->
    <aside class="sidebar expanded" id="sidebar">
        <div class="sidebar-header">
            <!-- Logo Sidebar (Di Kiri) -->
            <div class="logo">
                <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO Motorsport Logo" class="logo-img">
                <div class="logo-text">YUKIDO</div>
            </div>

            <!-- Tombol X Sidebar (Di Kanan) -->
            <button class="close-sidebar" id="closeSidebar" type="button" aria-label="Tutup menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="sidebar-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Pencarian">
        </div>

        <nav class="sidebar-menu">
            <a href="{{ url('/') }}" class="menu-item" title="Beranda">
                <i class="fas fa-home"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ url('/produk') }}" class="menu-item" title="Semua Produk">
                <i class="fas fa-th-large"></i>
                <span>Semua Produk</span>
            </a>
            <a href="{{ url('/kategori-produk') }}" class="menu-item" title="Kategori">
                <i class="fas fa-layer-group"></i>
                <span>Kategori</span>
            </a>
            <a href="{{ url('/garansi') }}" class="menu-item" title="Klaim Garansi">
                <i class="fas fa-shield-alt"></i>
                <span>Klaim Garansi</span>
            </a>
            <a href="{{ url('/gallery') }}" class="menu-item" title="Gallery">
                <i class="fas fa-images"></i>
                <span>Gallery</span>
            </a>
            <a href="{{ url('/lokasi') }}" class="menu-item" title="Lokasi">
                <i class="fas fa-map-marker-alt"></i>
                <span>Lokasi</span>
            </a>
            <a href="{{ url('/keranjang') }}" class="menu-item" title="Keranjang">
                <i class="fas fa-shopping-cart"></i>
                <span>Keranjang</span>
            </a>
            <a href="{{ url('/login') }}" class="menu-item" title="Akun">
                <i class="fas fa-user-circle"></i>
                <span>Akun</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="telemetry-status">
                <span>YUKIDO TELEMETRY</span>
                <span class="status-indicator">
                    <span class="dot"></span> ONLINE
                </span>
            </div>
        </div>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div class="breadcrumb"><span class="dot red"></span> KOMPATIBILITAS &amp; PROGRAM RESMI</div>
            <h1 class="page-title">DUKUNGAN TEKNIS &amp; KOMPATIBILITAS AHM</h1>
            <p class="page-subtitle">Informasi resmi seputar kesesuaian suku cadang YUKIDO dengan unit motor Astra Honda Motor.</p>
        </div>

        <section class="container-section">
            <div class="ahm-disclaimer-box">
                <i class="fas fa-info-circle"></i>
                <div>
                    <h3>Pernyataan Kepatuhan Brand (Brand Compliance Statement)</h3>
                    <p>YUKIDO Motorsport menyediakan suku cadang performa <strong>aftermarket independen</strong> yang dirancang kompatibel dengan unit motor Honda. Halaman ini memuat dokumentasi kegiatan teknis, uji kompatibilitas, dan trackday komunitas. Kami tidak mengklaim kemitraan eksklusif non-verifikasi dengan PT Astra Honda Motor. Semua merek dagang nama varian motor adalah milik prinsipal masing-masing dan dirujuk semata-mata untuk tujuan referensi kecocokan teknis (fitment reference).</p>
                </div>
            </div>
        </section>

        <section class="container-section" style="background: var(--bg-secondary);">
            <div class="section-header-row">
                <h2 class="section-title">MATRIKS KOMPATIBILITAS PART</h2>
            </div>
            <div class="matrix-grid">
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SKUTER MATIC</span>
                    <h4>Beat / Vario 125 &amp; 160</h4>
                    <p>Cakram floating 260mm, per kopling CVT racing, roller presisi teflon.</p>
                    <span class="matrix-fit">Ref: Beat ESP / Vario 160</span>
                </div>
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SPORT UNDERBONE</span>
                    <h4>Sonic 150R &amp; GTR 150</h4>
                    <p>Cakram depan 300mm bracket CNC, plat kopling kevlar, monoshock 228mm.</p>
                    <span class="matrix-fit">Ref: K56 Engine Platform</span>
                </div>
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SPORT FULL FAIRING</span>
                    <h4>CBR150R Series</h4>
                    <p>Suspensi depan preload CNC, selang rem braided, knalpot racing manifold.</p>
                    <span class="matrix-fit">Ref: K45A / K45G / K45R</span>
                </div>
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SUPERSPORT 250</span>
                    <h4>CBR250RR SP Quick Shifter</h4>
                    <p>Cakram ganda 310mm, monoshock tabung nitrogen, footstep race-spec.</p>
                    <span class="matrix-fit">Ref: K64A / K64N Chassis</span>
                </div>
            </div>
        </section>

        <section class="container-section">
            <div class="section-header-row">
                <h2 class="section-title">PROGRAM TRACK DAY &amp; CLINIC</h2>
            </div>
            <div class="trackday-grid">
                <div class="trackday-card">
                    <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=600&h=400&fit=crop" alt="Track Day">
                    <div class="trackday-content">
                        <span class="badge-red">SENTUL TRACK DAY</span>
                        <h3>YUKIDO Community Ride</h3>
                        <p>Penyediaan unit co-ride gratis (cakram floating &amp; shockbreaker) untuk pemilik CBR150R/250RR selama sesi track day.</p>
                    </div>
                </div>
                <div class="trackday-card">
                    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600&h=400&fit=crop" alt="Workshop">
                    <div class="trackday-content">
                        <span class="badge-red" style="background:#0066ff">TECHNICAL CLINIC</span>
                        <h3>Workshop Mekanik Independen</h3>
                        <p>Edukasi setting sag suspensi, penggantian minyak rem DOT4, dan inspeksi keausan piringan cakram.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer YUKIDO dengan Layout Tekiro-Style -->
        <footer class="footer-yukido">
            <div class="footer-container">

                <!-- KOLOM 1: BRAND & COPYRIGHT -->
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

                <!-- KOLOM 2: SITEMAP & SUPPORT -->
                <div class="footer-col footer-sitemap">
                    <h3>SITEMAP &amp; SUPPORT</h3>
                    <ul>
                        <li><a href="{{ url('/produk') }}">E-KATALOG PRODUK</a></li>
                        <li><a href="{{ url('/lokasi') }}">LOKASI &amp; BENGKEL</a></li>
                        <li><a href="{{ url('/garansi') }}">KLAIM GARANSI</a></li>
                        <li><a href="{{ url('/tim-balap') }}">TIM BALAP YUKIDO</a></li>
                    </ul>
                </div>

                <!-- KOLOM 3: OFFICIAL STORE & FOLLOW US -->
                <div class="footer-col footer-social-store">
                    <!-- Official Store -->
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

                    <!-- Follow Us -->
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
            <button class="chatbot-close" id="chatbotClose" type="button" aria-label="Tutup Chatbot"><i class="fas fa-times"></i></button>
        </div>

        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot-message">
                Halo! 👋 Saya asisten virtual YUKIDO. Ada yang bisa saya bantu? <br><br>
                <i>Coba ketik: "garansi", "ongkir", "lokasi", atau "cara bayar"</i>
            </div>
        </div>

        <div class="chatbot-input-area">
            <input type="text" id="chatbotInput" placeholder="Ketik pertanyaan Anda...">
            <button id="chatbotSend" type="button" aria-label="Kirim Pesan"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>