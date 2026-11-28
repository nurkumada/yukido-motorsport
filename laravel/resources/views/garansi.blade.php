<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klaim Garansi Seumur Hidup & Tentang Kami - YUKIDO Power Teknik</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-left">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu"><i class="fas fa-bars"></i></button>
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO Power Teknik Logo" class="logo-img">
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
        <!-- Page Header -->
        <div class="garansi-header">
            <div class="breadcrumb"><span class="dot red"></span> SISTEM JAMINAN MUTU &amp; PURNA JUAL RESMI</div>
            <div class="garansi-title-row">
                <div>
                    <h1 class="page-title">PUSAT LAYANAN &amp; <span class="text-red">GARANSI SEUMUR HIDUP</span> YUKIDO</h1>
                    <p class="page-subtitle">Cukup upload foto barang YUKIDO yang cacat/rusak tanpa perlu mengisi formulir panjang. Komitmen PT. Yukido Power Teknik untuk perkakas heavy-duty berstandar Japan Technology.</p>
                </div>
                <div class="sla-badge">
                    <i class="fas fa-clock"></i>
                    <div>
                        <span class="sla-label">SLA RESPON TEKNISI QC</span>
                        <strong>Maksimal 1x24 Jam</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Steps Section -->
        <section class="steps-section">
            <div class="step-card">
                <div class="step-number">01</div>
                <i class="fas fa-infinity step-icon"></i>
                <h3>CEK JENIS GARANSI</h3>
                <p>Garansi Tukar Baru Seumur Hidup (Hand Tools Cr-V) dan Garansi Service Seumur Hidup (Power Tools, Air Tools &amp; Inverter).</p>
                <span class="step-tag">Japan Technology Standard</span>
            </div>
            <div class="step-card">
                <div class="step-number">02</div>
                <i class="fas fa-camera step-icon"></i>
                <h3>FOTO BARANG CACAT</h3>
                <p>Ambil foto bagian perkakas yang patah, retak, atau bermasalah beserta logo/tipe YUKIDO pada unit produk.</p>
                <span class="step-tag">Tanpa Ribet Struk</span>
            </div>
            <div class="step-card">
                <div class="step-number">03</div>
                <i class="fas fa-cloud-upload-alt step-icon"></i>
                <h3>LANGSUNG UPLOAD FOTO</h3>
                <p>Unggah foto barang yang cacat pada kotak upload di bawah — tidak perlu mengisi formulir panjang.</p>
                <span class="step-tag">Klaim Instan 1 Langkah</span>
            </div>
            <div class="step-card">
                <div class="step-number">04</div>
                <i class="fas fa-tools step-icon"></i>
                <h3>VERIFIKASI &amp; PENGGANTIAN</h3>
                <p>Inspeksi foto oleh tim QC dan proses penukaran unit baru atau servis resmi gratis dalam 1x24 jam kerja.</p>
                <span class="step-tag">Garansi Seumur Hidup</span>
            </div>
        </section>

        <div class="garansi-layout-single">
            <div class="form-box">
                <div class="form-header">
                    <h2><i class="fas fa-camera"></i> KLAIM GARANSI CEPAT VIA FOTO</h2>
                    <span class="form-rev">INSTAN • TANPA FORMULIR</span>
                </div>
                <p class="form-subtitle">Cukup upload foto bagian barang YUKIDO yang cacat beserta logo mereknya — tidak perlu mengisi data panjang atau melampirkan struk pembelian.</p>

                <form id="garansiForm">
                    @csrf
                    <div class="upload-box">
                        <div class="drop-zone drop-zone-large" id="dropZone1">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <h3>Klik atau Tarik Foto Barang yang Cacat ke Sini</h3>
                            <p>Pastikan bagian kerusakan &amp; logo YUKIDO terlihat jelas</p>
                            <span class="file-types">Format: JPG, PNG, WEBP (Maks. 10MB)</span>
                            <input type="file" id="file1" accept="image/*" hidden required>
                            <p class="file-name" id="fileName1"></p>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit-klaim">
                        <i class="fas fa-paper-plane"></i> KIRIM FOTO KLAIM GARANSI
                    </button>
                </form>
            </div>
        </div>

        <!-- FAQ Section -->
        <section class="faq-section">
            <div class="section-header-center">
                <div class="section-badge">INFORMASI KEBIJAKAN</div>
                <h2 class="section-title">FAQ GARANSI SEUMUR HIDUP YUKIDO</h2>
                <p class="section-description">Transparansi standar jaminan kualitas dan layanan purna jual resmi PT. Yukido Power Teknik.</p>
            </div>

            <div class="faq-container">
                <div class="faq-item">
                    <button class="faq-question" type="button">Apa perbedaan Garansi Seumur Hidup dan Garansi Service Seumur Hidup? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer">
                        <p><strong>Garansi Seumur Hidup (Tukar Baru)</strong> berlaku untuk perkakas tangan (Hand Tools berbahan Chrome Vanadium seperti kunci pas, kunci ring, dan mata shock) yang patah atau pecah akibat cacat material. <strong>Garansi Service Seumur Hidup</strong> berlaku untuk unit mesin (Power Tools, Air Tools, Kompresor, dan Mesin Las Inverter) berupa gratis biaya jasa perbaikan selamanya di Service Center resmi Yukido.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" type="button">Apakah klaim garansi wajib mengisi formulir atau melampirkan struk? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer">
                        <p>Tidak perlu. Untuk memudahkan bengkel dan pengguna harian, klaim Garansi Seumur Hidup cukup dilakukan dengan <strong>mengunggah foto jelas bagian barang yang cacat/rusak beserta logo YUKIDO</strong> yang tertera pada fisik produk.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" type="button">Kondisi apa saja yang tidak tercakup dalam klaim garansi? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer">
                        <p>Garansi tidak berlaku apabila kerusakan disebabkan oleh modifikasi fisik produk secara sengaja (digerinda/dilas ulang), pemakaian di luar fungsi alat (misal kunci pas dipakai sebagai palu/linggis), atau habis masa pakai komponen habis pakai (carbon brush, mata bor, batu gerinda).</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" type="button">Berapa lama proses verifikasi foto dan pengiriman pengganti? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer">
                        <p>Tim QC kami akan memverifikasi foto bukti kerusakan maksimal dalam 1x24 jam kerja. Setelah disetujui, kode tiket klaim akan langsung terbit untuk proses penukaran unit baru atau servis gratis.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             SECTION ABOUT US (TENTANG KAMI) - DIGABUNG DI HALAMAN GARANSI
             ================================================================ -->
        <section id="about-us" class="about-section-wrapper">
            <div class="about-hero">
                <div class="about-badge"><span class="dot red"></span> TENTANG KAMI • PT. YUKIDO POWER TEKNIK</div>
                <h2 class="about-title">PERKAKAS PRESISI STANDAR <span class="text-red">JAPAN TECHNOLOGY</span> UNTUK KERJA BERAT</h2>
                <p class="about-lead">
                    <strong>PT. Yukido Power Teknik</strong> hadir sebagai penyedia peralatan teknik, perkakas tangan (<em>hand tools</em>), <em>power tools</em>, <em>air tools</em>, hingga mesin las inverter berstandar industri Jepang. Dengan prinsip <em>"Nothing But Heavy Duty — We Will Keep On Innovated"</em>, setiap produk YUKIDO dirancang untuk menjawab kebutuhan mekanik bengkel profesional, kontraktor konstruksi, sektor manufaktur, hingga penggunaan garasi harian di seluruh Indonesia.
                </p>
            </div>

            <!-- Key Metrics -->
            <div class="about-stats-grid">
                <div class="about-stat-card">
                    <h3>200+</h3>
                    <p>Varian Produk Perkakas &amp; Mesin Teknik Resmi</p>
                </div>
                <div class="about-stat-card">
                    <h3>11</h3>
                    <p>Kategori Spesialis Bengkel, Otomotif &amp; Industri</p>
                </div>
                <div class="about-stat-card">
                    <h3>JIS</h3>
                    <p>Standar Presisi Material Chrome Vanadium (Cr-V)</p>
                </div>
                <div class="about-stat-card">
                    <h3>SEUMUR HIDUP</h3>
                    <p>Jaminan Garansi Tukar Baru &amp; Servis Resmi</p>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="about-two-col">
                <div class="about-card">
                    <h3><i class="fas fa-bullseye"></i> VISI PERUSAHAAN</h3>
                    <p>
                        Menjadi merek perkakas teknik dan peralatan bengkel pilihan utama di Indonesia yang diakui karena ketangguhan material, presisi tinggi, inovasi berkelanjutan, serta layanan purna jual yang mudah dijangkau oleh seluruh pelaku industri dan teknisi.
                    </p>
                </div>
                <div class="about-card">
                    <h3><i class="fas fa-cogs"></i> MISI PERUSAHAAN</h3>
                    <ul>
                        <li>Menghadirkan perkakas berkualitas <em>heavy-duty</em> dengan harga yang kompetitif bagi bengkel, UMKM, maupun industri skala besar.</li>
                        <li>Menjaga standar kontrol kualitas (QC) ketat pada setiap lini produk mulai dari kunci bengkel hingga mesin las IGBT dan kompresor.</li>
                        <li>Memberikan perlindungan nyata melalui program <strong>Garansi Seumur Hidup</strong> dengan proses klaim foto yang praktis.</li>
                    </ul>
                </div>
            </div>

            <!-- 4 Pilar Keunggulan -->
            <div class="pillars-grid">
                <div class="pillar-item">
                    <i class="fas fa-hammer"></i>
                    <h4>Material Chrome Vanadium</h4>
                    <p>Perkakas tangan ditempa dari baja paduan Chrome Vanadium (Cr-V) anti-karat yang tahan terhadap torsi ekstrem dan pemakaian jangka panjang.</p>
                </div>
                <div class="pillar-item">
                    <i class="fas fa-bolt"></i>
                    <h4>Teknologi Brushless &amp; IGBT</h4>
                    <p>Lini mesin <em>cordless</em> dan mesin las menggunakan teknologi motor tanpa sikat dan inverter IGBT yang hemat daya serta stabil.</p>
                </div>
                <div class="pillar-item">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Garansi Seumur Hidup</h4>
                    <p>Komitmen penuh terhadap mutu produk melalui jaminan tukar unit baru untuk hand tools dan gratis jasa servis seumur hidup untuk unit mesin.</p>
                </div>
                <div class="pillar-item">
                    <i class="fas fa-truck-loading"></i>
                    <h4>Distribusi Nasional</h4>
                    <p>Didukung jaringan dealer resmi, toko teknik, dan Official Store marketplace untuk pengiriman cepat ke seluruh wilayah Indonesia.</p>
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

    <!-- Tombol Floating -->
    <button class="floating-btn" id="chatbotToggle" type="button">
        <i class="fas fa-robot"></i> TANYA AI
    </button>

    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>