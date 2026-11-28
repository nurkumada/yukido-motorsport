<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - YUKIDO Motorsport</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-left">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu"><i class="fas fa-bars"></i></button>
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
                <input type="text" id="topSearchInput" name="q" placeholder="Pencarian">
            </div>
        </div>
        <div class="nav-right">
            <div class="nav-icons">
                <a href="{{ url('/keranjang') }}" class="icon-btn cart-btn" aria-label="Keranjang Belanja">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <button class="btn-cs" type="button"><i class="fas fa-headset"></i> BANTUAN CS</button>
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

            <button class="sidebar-close" id="sidebarClose"
                    type="button" aria-label="Tutup menu">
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
        <div class="shopee-cart-wrapper">
            <!-- Header Halaman -->
            <div class="shopee-cart-header">
                <div class="header-left">
                    <h1><i class="fas fa-shopping-bag"></i> Keranjang Belanja</h1>
                    <span class="store-official-badge"><i class="fas fa-check-circle"></i> YUKIDO Official Store</span>
                </div>
                <p class="header-sub">Pilih perkakas yang ingin Anda checkout sekarang.</p>
            </div>

            <!-- Bar Header Kolom Tabel -->
            <div class="shopee-table-head">
                <div class="col-check">
                    <input type="checkbox" id="selectAllTop" checked>
                </div>
                <div class="col-product">Produk</div>
                <div class="col-price">Harga Satuan</div>
                <div class="col-qty">Kuantitas</div>
                <div class="col-total">Total Harga</div>
                <div class="col-action">Aksi</div>
            </div>

            <!-- Kelompok Toko -->
            <div class="shopee-store-group">
                <div class="store-group-header">
                    <input type="checkbox" id="selectStore" checked>
                    <span class="mall-tag">OFFICIAL</span>
                    <strong>PT. Yukido Power Teknik</strong>
                    <span class="free-ship-note"><i class="fas fa-truck"></i> Gratis Ongkir s/d Rp 50.000</span>
                </div>

                <!-- Kontainer Item Dinamis dari Database -->
                <div id="cartItemsList">
                    <div style="padding: 40px; text-align: center; color: #9ca3af;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 22px; color: #e50914; margin-bottom: 8px;"></i>
                        <p>Memuat keranjang belanja...</p>
                    </div>
                </div>
            </div>

            <!-- Bar Voucher & Checkout Bawah -->
            <div class="shopee-checkout-bar">
                <div class="voucher-row">
                    <div class="voucher-label">
                        <i class="fas fa-ticket-alt"></i> <strong>Voucher YUKIDO</strong>
                    </div>
                    <div class="voucher-action">
                        <span class="voucher-applied" id="voucherBadge">Diskon Bengkel -Rp 50.000 Terpakai</span>
                        <button type="button" class="btn-voucher-toggle" id="btnToggleVoucher">Ubah / Lepas</button>
                    </div>
                </div>

                <div class="checkout-action-row">
                    <div class="left-controls">
                        <label class="select-all-label">
                            <input type="checkbox" id="selectAllBottom" checked>
                            Pilih Semua (<span id="totalJenisProduk">0</span>)
                        </label>
                        <button type="button" class="btn-delete-selected" id="btnDeleteSelected">Hapus</button>
                        <a href="{{ url('/produk') }}" class="link-continue">+ Tambah Perkakas Lain</a>
                    </div>

                    <div class="right-checkout">
                        <div class="total-summary">
                            <div class="total-text">
                                Total (<span id="selectedProductCount">0</span> produk):
                                <span class="shopee-grand-total" id="shopeeGrandTotal">Rp 0</span>
                            </div>
                            <div class="hemat-text" id="hematText">Hemat Rp 50.000</div>
                        </div>
                        <a href="{{ url('/checkout') }}" class="btn-shopee-checkout" id="btnShopeeCheckout">Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
                    <li><a href="{{ url('/gallery') }}">TIM BALAP YUKIDO</a></li>
                </ul>
            </div>

            <!-- KOLOM 3: OFFICIAL STORE & FOLLOW US -->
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
            <input type="text" id="chatbotInput" name="chatbot_message" placeholder="Ketik pertanyaan Anda...">
            <button id="chatbotSend" type="button" aria-label="Kirim Pesan"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <button class="floating-btn" id="chatbotToggle" type="button">
        <i class="fas fa-robot"></i> TANYA AI
    </button>
    <!-- === AKHIR AI CHATBOT WIDGET === -->

    <script src="{{ asset('js/layout.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    window.YUKIDO_CART_API = @json(url('/api/cart'));

    window.YUKIDO_URLS = {
        login: @json(url('/login')),
        products: @json(url('/produk')),
        checkout: @json(url('/checkout'))
    };
</script>

<script src="{{ asset('js/cart-api.js') }}?v=6"></script>
</body>
</html>