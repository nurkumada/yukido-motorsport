<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - YUKIDO Motorsport</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=9">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-left">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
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
                <a href="{{ url('/keranjang') }}" class="icon-btn cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <button class="btn-cs"><i class="fas fa-headset"></i> BANTUAN CS</button>
                <a href="{{ url('/login') }}" class="icon-btn" style="text-decoration: none; color: inherit;">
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
        <a href="{{ url('/login') }}" class="sidebar-welcome">
            <div class="sidebar-welcome-icon">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <h4>Masuk / Daftar</h4>
                <p>Kelola akun dan pesanan Anda</p>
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
        <!-- Hero Banner Semua Produk -->
        <section class="catalog-hero-banner">
            <!-- Tekstur Grid, Watermark & Garis Racing Tengah -->
            <div class="catalog-hero-bg-fx" aria-hidden="true">
                <div class="hero-tech-grid"></div>
                <span class="hero-watermark">YUKIDO</span>
                <div class="hero-center-slashes">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>

            <div class="catalog-hero-inner">
                <div class="catalog-hero-content">
                    <div class="catalog-hero-eyebrow">
                        <span class="hero-red-dot"></span>
                        <span>KATALOG RESMI YUKIDO</span>
                    </div>

                    <h1 class="catalog-hero-title">SEMUA PRODUK</h1>
                    <p class="catalog-hero-subtitle">Menampilkan Produk Produk Berkualitas</p>

                    <div class="catalog-warranty-badge">
                        <i class="fas fa-shield-halved"></i>
                        <span>100% Garansi Seumur Hidup</span>
                    </div>
                </div>
            </div>

            <!-- Aksen Garis Mesh Merah Menyudut Kanan -->
            <div class="catalog-hero-right-accent" aria-hidden="true"></div>
        </section>

        <!-- Filter & Search Bar -->
        <div class="filter-container">
            <div class="filter-search">
                <i class="fas fa-search"></i>
                <input type="text" id="searchProduct" placeholder="Cari Produk">
            </div>
            <div class="filter-actions">
                <select class="filter-select" id="sortProducts">
                    <option value="newest">Terbaru</option>
                    <option value="price_low">Harga Terendah</option>
                    <option value="price_high">Harga Tertinggi</option>
                    <option value="name">Nama Produk</option>
                </select>
                <button class="btn-filter-action"><i class="fas fa-sliders-h"></i> FILTER TEKNIS</button>
                <button class="btn-reset">RESET</button>
            </div>
        </div>

        <!-- Category Tabs -->
        <div class="category-tabs" id="categoryTabs">
            <button class="cat-tab active" data-category-id="">
                Semua Kategori
            </button>
        </div>

        <div class="produk-grid" id="productGrid">
            <p>Memuat produk Yukido...</p>
        </div>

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
                            <a href="#" target="_blank" class="store-badge tokped-btn">
                                <img src="{{ asset('images/tokopedia.png') }}" alt="Tokopedia" class="icon-tokped-asli"> Tokopedia
                            </a>
                            <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa" target="_blank" class="store-badge tiktok-btn">
                                <i class="fab fa-tiktok"></i> TikTok Shop
                            </a>
                            <a href="https://id.shp.ee/5iRfotBL" target="_blank" class="store-badge shopee-btn">
                                <i class="fas fa-shopping-bag"></i> Shopee
                            </a>
                            <a href="#" target="_blank" class="store-badge lazada-btn">
                                <i class="fas fa-heart"></i> Lazada
                            </a>
                        </div>
                    </div>

                    <!-- Follow Us -->
                    <div class="follow-section">
                        <h3>FOLLOW US</h3>
                        <div class="social-circles">
                            <a href="#" target="_blank" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/yukido_official?mdxt=OHEwZW41MzNrcWth" target="_blank" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa" target="_blank" class="social-btn tiktok"><i class="fab fa-tiktok"></i></a>
                            <a href="https://youtube.com/@ptyukidopowerteknik?si=bgxC51Sionfmf3rR" target="_blank" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Floating Button -->
        <button class="floating-btn" id="chatbotToggle">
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
            <button class="chatbot-close" id="chatbotClose"><i class="fas fa-times"></i></button>
        </div>

        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot-message">
                Halo! 👋 Saya asisten virtual YUKIDO. Ada yang bisa saya bantu? <br><br>
                <i>Coba ketik: "garansi", "ongkir", "lokasi", atau "cara bayar"</i>
            </div>
        </div>

        <div class="chatbot-input-area">
            <input type="text" id="chatbotInput" placeholder="Ketik pertanyaan Anda...">
            <button id="chatbotSend"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/products-api.js') }}?v=2"></script>
</body>
</html>