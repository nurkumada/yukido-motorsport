<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Balap YUKIDO - Factory Racing Division</title>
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

    <!-- Main Content -->
    <main class="main-content">

        <!-- Hero Section -->
        <section class="tim-hero">
            <div class="tim-hero-content">
                <div class="breadcrumb" style="margin-bottom: 15px;"><span class="dot red"></span> R&amp;D CIRCUIT LABORATORY // ONEPRIX &amp; KEJURDA SERIES</div>
                <div class="section-badge" style="margin-bottom: 15px;">PRECISION BORN FROM ASPHALT</div>
                <h1 class="page-title" style="font-size: 48px; line-height: 1.1;">YUKIDO <span class="text-red">FACTORY RACING</span><br>DIVISION</h1>
                <p class="page-subtitle" style="max-width: 600px; margin: 20px 0;">Bukan sekadar tim balap, melainkan divisi laboratorium berjalan tempat toleransi suku cadang YUKIDO diuji melampaui batas wajar. Kami menyiksa cakram rem CNC, titanium header, dan suspensi mono-subtank di temperatur ekstrem lintasan aspal kompetitif sebelum masuk ke jalur produksi massal.</p>

                <div class="hero-stats">
                    <div class="stat-box">
                        <span class="stat-label">KATEGORI UTAMA</span>
                        <span class="stat-val">MP1 &amp; 250CC</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">R&amp;D LAB LINTASAN</span>
                        <span class="stat-val">14.800+ RPM</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">DURABILITY PASS</span>
                        <span class="stat-val text-red">100% VERIFIED</span>
                    </div>
                </div>
            </div>
            <div class="tim-hero-image">
                <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=800&h=600&fit=crop" alt="Yukido Racing Bike">
                <div class="chassis-badge">
                    <span>CHASSIS CODE: YK-ONEX-150</span>
                    <strong>Sentul International Lap Record Test</strong>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="container-section">
            <div class="section-header-row">
                <div>
                    <div class="section-badge">DATA PADDOCK &amp; ROSTER RESMI</div>
                    <h2 class="section-title">PEMBALAP &amp; KRU INTI LAPANGAN</h2>
                </div>
                <p class="section-description">Sinergi ketat pembalap berpengalaman nasional dengan kepala mekanik telemetri berstandar sirkuit FIM.</p>
            </div>

            <div class="team-grid">
                <!-- Rider 1 -->
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=400&h=500&fit=crop" alt="Reza">
                        <div class="team-overlay">
                            <span class="team-badge">#08 UNDERBONE</span>
                            <div class="team-stat"><span>Laps:</span> <strong>1.482</strong></div>
                        </div>
                    </div>
                    <div class="team-info">
                        <span class="team-role">PEMBALAP UTAMA // KELAS UB150</span>
                        <h3>Reza "Speed" Pratama</h3>
                        <p>Fokus kompetisi Underbone 150cc Tune-Up. Dikenal dengan karakter pengereman sangat agresif mendekati apex tikungan tajam (late braking specialist).</p>
                        <div class="team-specs">
                            <span>Spesialisasi R&amp;D:</span>
                            <span>Brake Rotor Heat Dissipation &amp; Clutch Bite Torque</span>
                        </div>
                    </div>
                </div>

                <!-- Rider 2 -->
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=400&h=500&fit=crop" alt="Dimas">
                        <div class="team-overlay">
                            <span class="team-badge">#27 SPORT 250</span>
                            <div class="team-stat"><span>Top Speed:</span> <strong>198 km/h</strong></div>
                        </div>
                    </div>
                    <div class="team-info">
                        <span class="team-role">PEMBALAP SPORT // KELAS 250CC</span>
                        <h3>Dimas Arya #27</h3>
                        <p>Mengembangkan riset aerodinamika sasis dan stabilitas suspensi mono-subtank kecepatan tinggi pada lintasan lurus dan tikungan rolling berkecepatan tinggi.</p>
                        <div class="team-specs">
                            <span>Spesialisasi R&amp;D:</span>
                            <span>High-Speed Damping &amp; Monoshock Sub-Tank Rebound</span>
                        </div>
                    </div>
                </div>

                <!-- Mechanic -->
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=400&h=500&fit=crop" alt="Bambang">
                        <div class="team-overlay">
                            <span class="team-badge">CHIEF MECHANIC</span>
                            <div class="team-stat"><span>Exp:</span> <strong>16 Tahun</strong></div>
                        </div>
                    </div>
                    <div class="team-info">
                        <span class="team-role">KEPALA RISET MEKANIK &amp; TELEMETRI</span>
                        <h3>Bambang Sujiwo</h3>
                        <p>Otak di balik formula setelan kompresi mesin, mapping ECU balap, serta analisis metalurgi durabilitas suku cadang YUKIDO setelah balapan.</p>
                        <div class="team-specs">
                            <span>Metrik Analisis:</span>
                            <span>Micro-Tolerance Wear &amp; Exhaust Gas Temp Telemetry</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tech Specs Section -->
        <section class="container-section" style="background: var(--bg-secondary);">
            <div class="section-header-row">
                <div>
                    <div class="section-badge">CIRCUIT HARDWARE VALIDATION</div>
                    <h2 class="section-title">PART YUKIDO YANG TERPASANG DI MOTOR BALAP</h2>
                </div>
                <p class="section-description">Semua part di bawah ini identik dengan basis spesifikasi yang dijual ke konsumen publik.</p>
            </div>

            <div class="specs-grid">
                <div class="spec-card">
                    <div class="spec-header">
                        <span class="spec-code">SPEC #YK-BRK-300</span>
                        <span class="spec-status">RACE TESTED</span>
                    </div>
                    <h3>Sistem Pengereman Cakram CNC YUKIDO Pro</h3>
                    <p>Menggunakan baja tahan karat karbon tinggi 410 dengan ventilasi wave-cut CNC. Mencegah brake fade bahkan pada deselerasi 180 km/h ke 40 km/h di Tikungan 1 Sentul.</p>
                    <div class="spec-details">
                        <div><span>Diameter Rotor:</span> <strong>300mm Floating</strong></div>
                        <div><span>Thermal Limit:</span> <strong class="text-red">680°C Verified</strong></div>
                        <div><span>Carrier Material:</span> <strong>Billet T6-6061 Alloy</strong></div>
                    </div>
                </div>

                <div class="spec-card">
                    <div class="spec-header">
                        <span class="spec-code">SPEC #YK-SUSP-330</span>
                        <span class="spec-status">RACE TESTED</span>
                    </div>
                    <h3>Monoshock Race Spec Sub-Tank 330mm</h3>
                    <p>Tabung nitrogen terpisah dengan 24 klik setelan rebound dan 18 klik low/high speed compression. Memberikan grip maksimal roda belakang saat keluar tikungan penuh gas.</p>
                    <div class="spec-details">
                        <div><span>Stroke Length:</span> <strong>62mm Full Travel</strong></div>
                        <div><span>Gas Chamber:</span> <strong>Pure Nitrogen @ 12 Bar</strong></div>
                        <div><span>Piston Rod:</span> <strong>Hard Chrome 16mm</strong></div>
                    </div>
                </div>

                <div class="spec-card">
                    <div class="spec-header">
                        <span class="spec-code">SPEC #YK-EX-TI01</span>
                        <span class="spec-status">RACE TESTED</span>
                    </div>
                    <h3>Titanium Header Exhaust Competition Grade</h3>
                    <p>Pipa manifold lengkung titanium murni grade-1 dengan bobot 60% lebih ringan daripada pipa baja konvensional, meningkatkan kurva torsi puncak hingga ke atas.</p>
                    <div class="spec-details">
                        <div><span>Ketebalan Dinding:</span> <strong>1.0mm Superlight</strong></div>
                        <div><span>Dyno Gain:</span> <strong class="text-red">+1.85 HP Peak</strong></div>
                        <div><span>Konstruksi:</span> <strong>Purged TIG Weld Joint</strong></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Podium Section -->
        <section class="container-section">
            <div class="section-header-row">
                <div>
                    <div class="section-badge">OFFICIAL RACE LOG &amp; RESULTS</div>
                    <h2 class="section-title">CATATAN PODIUM &amp; PRESTASI</h2>
                </div>
                <span class="section-sub">VERIFIED INDEPENDENT SCRUTINEERING</span>
            </div>

            <div class="podium-grid">
                <div class="podium-card gold">
                    <i class="fas fa-trophy"></i>
                    <span class="podium-event">KEJURDA JABAR BALAP MOTOR 2024</span>
                    <h3>Podium 1 Kelas MP1</h3>
                    <p>Sirkuit Gorya Mulya Subang. Finish pertama setelah 16 lap adu ketahanan dengan catatan waktu tercepat lap ke-12 memakai cakram dan kampas komposit YUKIDO.</p>
                </div>
                <div class="podium-card silver">
                    <i class="fas fa-flag"></i>
                    <span class="podium-event">MANDALIKA TRACK SERIES 2024</span>
                    <h3>Top 3 Pole Position</h3>
                    <p>Kualifikasi resmi kelas Sport 250cc. Pembalap Dimas Arya menempati baris terdepan (Grid 3) mencatat 1:48.203 detik dengan setup suspensi YUKIDO 330mm.</p>
                </div>
                <div class="podium-card bronze">
                    <i class="fas fa-medal"></i>
                    <span class="podium-event">ONEPRIX INDONESIA SERIES 2024</span>
                    <h3>Zero Mechanical DNF</h3>
                    <p>Rekor nol kerusakan mekanis (Did Not Finish) pada bagian sistem rem dan sistem suspensi sepanjang 4 seri balapan ketat nasional.</p>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="container-section" style="background: var(--bg-secondary);">
            <div class="section-header-row">
                <div>
                    <div class="section-badge">REAL PADDOCK ACTION</div>
                    <h2 class="section-title">GALERI LINTASAN BALAP SENTUL &amp; SUBANG</h2>
                </div>
                <span class="section-sub">Foto Resmi Sirkuit 2024</span>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=400&h=300&fit=crop" alt="Start Grid">
                    <span class="gallery-caption">Start Grid // Sentul Seri 3</span>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=400&h=300&fit=crop" alt="Pit Box">
                    <span class="gallery-caption">Paddock Pit Box // Tuning Sesi QTT</span>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=400&h=300&fit=crop" alt="Apex">
                    <span class="gallery-caption">Apex Apex Turn // Sirkuit Subang</span>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=400&h=300&fit=crop" alt="Podium">
                    <span class="gallery-caption">Podium Finish // Juara 1 MP1</span>
                </div>
            </div>
        </section>

        <!-- AHM Support & Matrix -->
        <section class="container-section">
            <div class="ahm-box">
                <div class="section-badge">TRANSPARANSI &amp; STANDAR KEPATUHAN ETIKA</div>
                <h2 class="section-title">INFORMASI DUKUNGAN AHM (ASTRA HONDA MOTOR)</h2>
                <p>Informasi seputar partisipasi teknis, kesesuaian suku cadang YUKIDO pada varian motor Honda (Beat, Vario, Sonic, CBR150R/250RR), serta keikutsertaan dalam gelaran track day dan coaching clinic komunitas otomotif Honda.</p>
                <div class="ahm-disclaimer">
                    <i class="fas fa-info-circle"></i>
                    <p><strong>KETERANGAN RESMI KEPATUHAN BRAND:</strong> YUKIDO menyediakan suku cadang performa independen yang kompatibel dengan unit motor Honda. Halaman ini memuat dokumentasi kegiatan teknis &amp; trackday komunitas tanpa klaim kemitraan eksklusif non-verifikasi. Semua merek dagang nama varian motor adalah milik prinsipal masing-masing dan dirujuk semata-mata untuk tujuan kecocokan suku cadang teknis (fitment reference).</p>
                </div>
            </div>

            <div class="section-header-row" style="margin-top: 40px;">
                <h2 class="section-title" style="font-size: 24px;">MATRIKS KESSESUAIAN SUKU CADANG (HONDA LINEUP)</h2>
                <span class="section-sub">100% PLUG &amp; PLAY CAD ACCURATE</span>
            </div>

            <div class="matrix-grid">
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SKUTER MATIC</span>
                    <h4>Beat / Vario 125 &amp; 160</h4>
                    <p>Kompatibilitas piringan rem cakram floating 260mm, per kopling CVT racing anti-slip, dan roller presisi berbahan teflon sintetis.</p>
                    <span class="matrix-fit">Ref Fitment: Beat ESP / Vario 160</span>
                </div>
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SPORT UNDERBONE</span>
                    <h4>Sonic 150R &amp; GTR 150</h4>
                    <p>Dukungan sistem pengereman cakram depan 300mm bracket CNC, plat kopling kevlar komposit, serta monoshock sub-tank 228mm.</p>
                    <span class="matrix-fit">Ref Fitment: K56 Engine Platform</span>
                </div>
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SPORT FULL FAIRING</span>
                    <h4>CBR150R Series</h4>
                    <p>Setelan suspensi depan preload adjuster CNC, selang rem braided baja YUKIDO, dan knalpot racing manifold komposit.</p>
                    <span class="matrix-fit">Ref Fitment: K45A / K45G / K45R</span>
                </div>
                <div class="matrix-card">
                    <div class="matrix-icon"><i class="fas fa-motorcycle"></i></div>
                    <span class="matrix-cat">SUPERSPORT 250</span>
                    <h4>CBR250RR SP Quick Shifter</h4>
                    <p>Piringan ganda semi-floating 310mm, monoshock tabung nitrogen independen rebound clicker, dan footstep underbone race-spec.</p>
                    <span class="matrix-fit">Ref Fitment: K64A / K64N Chassis</span>
                </div>
            </div>
        </section>

        <!-- Track Day Section -->
        <section class="container-section" style="background: var(--bg-secondary);">
            <div class="section-header-row">
                <div>
                    <div class="section-badge">COMMUNITY SHARING &amp; TRACK DAY COLLABORATION</div>
                    <h2 class="section-title">DOKUMENTASI TRACK DAY &amp; WORKSHOP EDUKASI</h2>
                </div>
            </div>
            <div class="trackday-grid">
                <div class="trackday-card">
                    <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=600&h=400&fit=crop" alt="Track Day">
                    <div class="trackday-content">
                        <span class="badge-red">SENTUL TRACK DAY</span>
                        <h3>Track Day Komunitas CBR di Sirkuit Sentul</h3>
                        <p>Partisipasi teknis YUKIDO menyediakan unit co-ride gratis piringan rem floating dan shockbreaker balap untuk para pemilik unit CBR150R &amp; CBR250RR selama sesi track day sirkuit.</p>
                        <div class="trackday-meta">
                            <span>Peserta: 85+ Motor Rider</span>
                            <span class="text-red">Telemetri Terbuka</span>
                        </div>
                    </div>
                </div>
                <div class="trackday-card">
                    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600&h=400&fit=crop" alt="Workshop">
                    <div class="trackday-content">
                        <span class="badge-red" style="background:#0066ff">TECHNICAL CLINIC</span>
                        <h3>Workshop Edukasi Pengereman &amp; Suspensi Presisi</h3>
                        <p>Sesi edukasi bersama mekanik independen dan anggota komunitas motor mengenai cara setting sag suspensi belakang, penggantian minyak rem titik didih tinggi, dan inspeksi keausan piringan cakram.</p>
                        <div class="trackday-meta">
                            <span>Materi: Damping Sag &amp; Thermal Wear</span>
                            <span class="text-red">Sertifikat Kehadiran</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Banner -->
            <div class="cta-banner">
                <div class="cta-content">
                    <span class="cta-label">EKSPEDISI PART LINTASAN KE MOTOR ANDA</span>
                    <h2>Cari Suku Cadang Sesuai Motor Anda Sekarang</h2>
                    <p>Tersedia ratusan komponen berstandar lintasan balap untuk motor harian, touring, maupun penggunaan sirkuit akhir pekan.</p>
                </div>
                <div class="cta-buttons">
                    <a href="{{ url('/produk') }}" class="btn-primary">LIHAT PRODUK KOMPATIBEL</a>
                    <a href="{{ url('/') }}" class="btn-secondary">KEMBALI KE BERANDA</a>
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