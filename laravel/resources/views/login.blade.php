<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - PT. YUKIDO POWER TEKNIK</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=12">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v=1">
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
                <span class="logo-text"> YUKIDO </span>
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

    <!-- KONTEN UTAMA AKUN SAYA -->
    <main class="main-content">
        <div class="akun-wrapper">
            <h1 class="akun-page-title">Akun Saya</h1>

            <!-- BANNER STATUS AKUN -->
            <div class="akun-banner-card" id="akunBanner">
                <div class="akun-banner-info">
                    <h3 id="bannerTitle">Nikmati Diskon Spesial dan Pantau Pesanan Kamu</h3>
                    <p id="bannerDesc">
                        Dapatkan penawaran perkakas heavy-duty eksklusif sambil melacak pesanan dan klaim Garansi Seumur Hidup YUKIDO dengan mudah dalam satu platform.
                    </p>
                </div>
                <div class="akun-banner-actions" id="bannerActions">
                    <button type="button" class="btn-akun-outline" onclick="openAuthModal('login')">Login</button>
                    <button type="button" class="btn-akun-solid" onclick="openAuthModal('register')">Daftar</button>
                </div>
            </div>

            <!-- KARTU TAB PESANAN & WISHLIST -->
            <div class="akun-main-card">
                <div class="akun-tabs-header">
                    <button type="button" class="akun-tab-btn active" data-target="tabPesanan">
                        Pesanan
                    </button>
                    <button type="button" class="akun-tab-btn" data-target="tabWishlist">
                        Wishlist (<span id="wishlistCountTab">0</span>)
                    </button>
                </div>

                <!-- ISI TAB 1: PESANAN -->
                <div class="akun-tab-body active" id="tabPesanan">
                    <div class="akun-section-top">
                        <h4>Order Saya (<span id="orderTotalCount">0</span>)</h4>
                        <select id="filterOrderStatus" class="akun-status-select">
                            <option value="all">Semua status</option>
                            <option value="pending">Menunggu Pembayaran</option>
                            <option value="paid">Sudah Dibayar / Diproses</option>
                            <option value="shipped">Dikirim</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>

                    <div id="ordersContainer">
                        <div class="akun-empty-state">
                            <i class="fas fa-box-open"></i>
                            <h5>Tidak ada pesanan</h5>
                            <p>Silakan buat pesanan untuk melihat riwayat transaksi Anda di sini.</p>
                            <a href="{{ url('/produk') }}" class="btn-akun-solid" style="display:inline-block;">Jelajahi Katalog Produk</a>
                        </div>
                    </div>
                </div>

                <!-- ISI TAB 2: WISHLIST -->
                <div class="akun-tab-body" id="tabWishlist">
                    <div class="akun-section-top">
                        <h4>Wishlist Perkakas (<span id="wishlistCountHeader">0</span>)</h4>
                    </div>

                    <div id="wishlistContainer">
                        <div class="akun-empty-state">
                            <i class="far fa-heart"></i>
                            <h5>Wishlist masih kosong</h5>
                            <p>Simpan perkakas favorit Anda dari katalog untuk dibeli nanti.</p>
                            <a href="{{ url('/produk') }}" class="btn-akun-solid" style="display:inline-block;">Lihat Semua Produk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- =====================================
         MODAL POPUP LOGIN & DAFTAR AKUN
         ===================================== -->
    <div class="auth-modal-overlay" id="authModalOverlay">
        <div class="auth-wrapper" id="authWrapper">
            <button type="button" class="auth-modal-close" onclick="closeAuthModal()" title="Tutup">
                <i class="fas fa-times"></i>
            </button>

            <div class="curved-shape"></div>
            <div class="curved-shape2"></div>

            <!-- FORM 1: LOGIN (KIRI) -->
            <div class="form-box Login">
                <div class="auth-mini-brand animation" style="--i:0; --j:20;">
                    <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO">
                    <span>YUKIDO<b>®</b></span>
                </div>

                <h2 class="animation" style="--i:1; --j:21;">Masuk Akun</h2>

                <div id="loginMessage" class="auth-msg-box animation" style="--i:1; --j:21; display:none;"></div>

                <form id="loginForm">
                    @csrf
                    <div class="input-box animation" style="--i:2; --j:22;">
                        <input type="text" id="loginEmail" required autocomplete="username" placeholder=" ">
                        <label>Email atau Nomor WhatsApp</label>
                        <i class="fas fa-envelope"></i>
                    </div>

                    <div class="input-box animation" style="--i:3; --j:23;">
                        <input type="password" id="loginPassword" required autocomplete="current-password" placeholder=" ">
                        <label>Kata Sandi</label>
                        <button type="button" class="toggle-pass-btn" onclick="togglePassword('loginPassword', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <div class="auth-extra-row animation" style="--i:3; --j:23;">
                        <label class="remember-chk">
                            <input type="checkbox" id="rememberMe"> Ingat saya
                        </label>
                        <a href="javascript:void(0)" onclick="showMsg('loginMessage', 'Fitur reset sandi akan aktif setelah integrasi OTP.', 'error')">Lupa sandi?</a>
                    </div>

                    <div class="input-box animation" style="--i:4; --j:24;">
                        <button class="btn-anim" type="submit" id="loginButton">MASUK SEKARANG</button>
                    </div>

                    <div class="regi-link animation" style="--i:5; --j:25;">
                        <p>Belum punya akun YUKIDO? <a href="javascript:void(0)" class="SignUpLink">Daftar Baru</a></p>
                    </div>
                </form>
            </div>

            <!-- PANEL INFO LOGIN (KANAN + NEON) -->
            <div class="info-content Login">
                <div class="neon-lamp-wrap animation" style="--i:0; --j:20;">
                    <div class="neon-ring"></div>
                    <div class="neon-core">
                        <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO">
                    </div>
                </div>
                <span class="info-pill animation" style="--i:1; --j:21;">JAPAN TECHNOLOGY</span>
                <h2 class="animation" style="--i:2; --j:22;">SELAMAT DATANG KEMBALI!</h2>
                <p class="animation" style="--i:3; --j:23;">
                    Masuk untuk melacak pesanan perkakas heavy-duty dan kelola klaim Garansi Seumur Hidup.
                </p>
            </div>

            <!-- FORM 2: REGISTER (KANAN) -->
            <div class="form-box Register">
                <div class="auth-mini-brand animation" style="--i:17; --j:0;">
                    <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO">
                    <span>YUKIDO<b>®</b></span>
                </div>

                <h2 class="animation" style="--i:18; --j:1;">Daftar Akun</h2>

                <div id="registerMessage" class="auth-msg-box animation" style="--i:18; --j:1; display:none;"></div>

                <form id="registerForm">
                    @csrf
                    <div class="input-box animation" style="--i:19; --j:2;">
                        <input type="text" id="regName" required autocomplete="name" placeholder=" ">
                        <label>Nama Lengkap</label>
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="input-box animation" style="--i:20; --j:3;">
                        <input type="email" id="regEmail" required autocomplete="email" placeholder=" ">
                        <label>Email Aktif</label>
                        <i class="fas fa-envelope"></i>
                    </div>

                    <div class="input-box animation" style="--i:21; --j:4;">
                        <input type="tel" id="regPhone" required autocomplete="tel" placeholder=" ">
                        <label>Nomor WhatsApp</label>
                        <i class="fab fa-whatsapp"></i>
                    </div>

                    <div class="input-box animation" style="--i:22; --j:5;">
                        <input type="password" id="regPassword" required minlength="8" autocomplete="new-password" placeholder=" ">
                        <label>Kata Sandi (Min. 8 Karakter)</label>
                        <button type="button" class="toggle-pass-btn" onclick="togglePassword('regPassword', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <div class="input-box animation" style="--i:23; --j:6;">
                        <button class="btn-anim" type="submit" id="registerButton">DAFTAR SEKARANG</button>
                    </div>

                    <div class="regi-link animation" style="--i:24; --j:7;">
                        <p>Sudah memiliki akun? <a href="javascript:void(0)" class="SignInLink">Masuk Sekarang</a></p>
                    </div>
                </form>
            </div>

            <!-- PANEL INFO REGISTER (KIRI + NEON) -->
            <div class="info-content Register">
                <div class="neon-lamp-wrap animation" style="--i:17; --j:0;">
                    <div class="neon-ring"></div>
                    <div class="neon-core">
                        <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO">
                    </div>
                </div>
                <span class="info-pill animation" style="--i:18; --j:1;">OFFICIAL MEMBER</span>
                <h2 class="animation" style="--i:19; --j:2;">GABUNG BERSAMA YUKIDO!</h2>
                <p class="animation" style="--i:20; --j:3;">
                    Daftar gratis untuk akses cepat 200+ katalog perkakas bengkel &amp; industri serta garansi tukar baru resmi.
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/login-api.js') }}?v=1"></script>
</body>
</html>