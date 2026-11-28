<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - YUKIDO Motorsport</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=10">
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
        <div class="simple-checkout-wrap">
            <!-- Header Ringkas -->
            <div class="simple-checkout-topbar">
                <h1><span>YUKIDO</span> | Halaman Checkout</h1>
                <a href="{{ url('/keranjang') }}" class="btn-back-simple">
                    <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
                </a>
            </div>

            <div class="simple-grid">
                <!-- KOLOM KIRI -->
                <div>
                    <!-- 1. Alamat Pengiriman -->
                    <section class="sc-card">
                        <h2 class="sc-card-title">
                            <span><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</span>
                        </h2>

                        <div class="sc-form-stack">
                            <input type="text" id="recipientName" name="recipient_name" class="sc-input" placeholder="Nama Lengkap Penerima *" required>
                            <div class="sc-form-row-2">
                                <input type="text" id="recipientPhone" name="recipient_phone" class="sc-input" placeholder="Nomor Telepon / WhatsApp *" required>
                                <input type="email" id="recipientEmail" name="recipient_email" class="sc-input" placeholder="Alamat Email">
                            </div>
                            <div class="sc-form-row-2">
                                <input type="text" id="province" name="province" class="sc-input" placeholder="Provinsi">
                                <input type="text" id="city" name="city" class="sc-input" placeholder="Kota / Kabupaten">
                            </div>
                            <div class="sc-form-row-2">
                                <input type="text" id="district" name="district" class="sc-input" placeholder="Kecamatan">
                                <input type="text" id="postalCode" name="postal_code" class="sc-input" placeholder="Kode Pos">
                            </div>
                            <textarea rows="2" id="shippingAddress" name="shipping_address" class="sc-textarea" placeholder="Nama Jalan, Gedung, No. Rumah, Patokan *" required></textarea>
                        </div>
                    </section>

                    <!-- 2. Pesanan Anda & Jasa Pengiriman -->
                    <section class="sc-card">
                        <h2 class="sc-card-title">
                            <span><i class="fas fa-shopping-bag"></i> Pesanan Anda</span>
                            <span id="summaryItemBadge" style="font-size:12px; color:#999; font-weight:500;">0 Produk</span>
                        </h2>
                        <p class="sc-store-sub">YUKIDO Official Store</p>

                        <!-- Daftar Produk Terpilih -->
                        <div class="sc-order-list" id="checkoutItemsList">
                            <p style="color:#888; font-size:13px;">Memuat produk terpilih...</p>
                        </div>

                        <!-- Pilih Ekspedisi -->
                        <div class="sc-courier-section">
                            <div class="sc-courier-header">
                                <span class="sc-courier-label">Pilih Jasa Pengiriman</span>
                                <span id="weightBadge" class="sc-weight-badge"><i class="fas fa-weight-hanging"></i> Berat: 0 Kg</span>
                            </div>
                            <div class="sc-courier-row" id="shippingGrid">
                                <div class="shipping-card active" data-courier="JNE Trucking" data-base-cost="35000">
                                    <div class="shipping-top">
                                        <strong>JNE Trucking</strong>
                                        <i class="fas fa-check-circle" style="color:var(--red-primary)"></i>
                                    </div>
                                    <p>2 - 3 Hari Kerja</p>
                                    <span class="shipping-price">Rp 35.000</span>
                                </div>
                                <div class="shipping-card" data-courier="SiCepat BEST" data-base-cost="45000">
                                    <div class="shipping-top">
                                        <strong>SiCepat BEST</strong>
                                        <i class="fas fa-circle-notch" style="color:#666"></i>
                                    </div>
                                    <p>Besok Sampai (1 Hari)</p>
                                    <span class="shipping-price">Rp 45.000</span>
                                </div>
                                <div class="shipping-card" data-courier="Instant Paddock" data-base-cost="65000">
                                    <div class="shipping-top">
                                        <strong>Instant Paddock</strong>
                                        <i class="fas fa-bolt" style="color:#666"></i>
                                    </div>
                                    <p>Tiba 3 Jam Maks</p>
                                    <span class="shipping-price">Rp 65.000</span>
                                </div>
                            </div>
                        </div>

                        <input type="text" id="orderNotes" name="order_notes" class="sc-input" placeholder="Pesan untuk Penjual (Opsional, Contoh: Tolong packing kayu)">
                    </section>

                    <!-- 3. Metode Pembayaran -->
                    <section class="sc-card">
                        <h2 class="sc-card-title">
                            <span><i class="fas fa-wallet"></i> Metode Pembayaran</span>
                        </h2>

                        <div class="sc-pay-list" id="paymentTabs">
                            <button type="button" class="pay-tab sc-pay-option active" data-method="virtual_account" data-target="pay-va">
                                <div class="sc-pay-left">
                                    <i class="fas fa-university"></i>
                                    <div>
                                        <strong>Virtual Account (BCA / Mandiri / BNI / BRI)</strong>
                                        <small>Verifikasi Otomatis</small>
                                    </div>
                                </div>
                                <span class="sc-radio-dot"></span>
                            </button>

                            <button type="button" class="pay-tab sc-pay-option" data-method="qris" data-target="pay-qris">
                                <div class="sc-pay-left">
                                    <i class="fas fa-qrcode"></i>
                                    <div>
                                        <strong>QRIS Instant</strong>
                                        <small>Scan dengan semua aplikasi m-Banking &amp; E-Wallet</small>
                                    </div>
                                </div>
                                <span class="sc-radio-dot"></span>
                            </button>

                            <button type="button" class="pay-tab sc-pay-option" data-method="ewallet" data-target="pay-ewallet">
                                <div class="sc-pay-left">
                                    <i class="fas fa-mobile-alt"></i>
                                    <div>
                                        <strong>E-Wallet (GoPay / OVO / DANA / ShopeePay)</strong>
                                        <small>Konfirmasi instan ke nomor HP</small>
                                    </div>
                                </div>
                                <span class="sc-radio-dot"></span>
                            </button>

                            <button type="button" class="pay-tab sc-pay-option" data-method="debit_card" data-target="pay-card">
                                <div class="sc-pay-left">
                                    <i class="fas fa-credit-card"></i>
                                    <div>
                                        <strong>Kartu Debit / Kredit</strong>
                                        <small>Visa / Mastercard / GPN</small>
                                    </div>
                                </div>
                                <span class="sc-radio-dot"></span>
                            </button>
                        </div>

                        <!-- Detail Sub-Pilihan Pembayaran -->
                        <div class="sc-pay-detail-panel">
                            <!-- Sub-Panel 1: VA -->
                            <div class="payment-content" id="pay-va">
                                <div class="sc-mini-chips" id="vaBankGrid">
                                    <div class="bank-card active" data-channel="BCA" data-prefix="8271">
                                        <img src="{{ asset('images/bca.png') }}" alt="Logo BCA" class="pay-logo-img" onerror="this.style.display='none'">
                                        <strong>BCA VA</strong>
                                    </div>
                                    <div class="bank-card" data-channel="MANDIRI" data-prefix="8902">
                                        <img src="{{ asset('images/mandiri.png') }}" alt="Logo Mandiri" class="pay-logo-img" onerror="this.style.display='none'">
                                        <strong>Mandiri VA</strong>
                                    </div>
                                    <div class="bank-card" data-channel="BNI" data-prefix="8241">
                                        <img src="{{ asset('images/bni.png') }}" alt="Logo BNI" class="pay-logo-img" onerror="this.style.display='none'">
                                        <strong>BNI VA</strong>
                                    </div>
                                    <div class="bank-card" data-channel="BRI" data-prefix="2621">
                                        <img src="{{ asset('images/bri.png') }}" alt="Logo BRI" class="pay-logo-img" onerror="this.style.display='none'">
                                        <strong>BRI VA</strong>
                                    </div>
                                </div>
                                <div class="sc-va-row">
                                    <div>
                                        <small id="vaBankLabel" class="sc-va-label">Nomor Akun Virtual BCA</small>
                                        <strong id="vaNumber" class="sc-va-number">8271 9028 1148 2910</strong>
                                    </div>
                                    <button type="button" class="btn-copy" id="copyVaBtn" style="padding:6px 12px; font-size:12px;">
                                        <i class="fas fa-copy"></i> Salin
                                    </button>
                                </div>
                            </div>

                            <!-- Sub-Panel 2: QRIS -->
                            <div class="payment-content sc-qris-box" id="pay-qris" style="display:none;">
                                <div style="margin-bottom: 10px;">
                                    <strong><i class="fas fa-qrcode"></i> QRIS YUKIDO MOTORSPORT</strong>
                                </div>
                                <img id="qrisPreviewImg" src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=YUKIDO-MOTORSPORT-QRIS" alt="QRIS YUKIDO" onerror="this.style.display='none'">
                                <p>Kode QRIS pembayaran otomatis muncul setelah menekan tombol Buat Pesanan.</p>
                            </div>

                            <!-- Sub-Panel 3: E-Wallet -->
                            <div class="payment-content" id="pay-ewallet" style="display:none;">
                                <div class="sc-mini-chips" id="ewalletGrid">
                                    <div class="bank-card active" data-channel="GoPay">
                                        <img src="{{ asset('images/gopay.png') }}" alt="Logo GoPay" class="pay-logo-img" onerror="this.style.display='none'">
                                        <strong>GoPay</strong>
                                    </div>
                                    <div class="bank-card" data-channel="OVO">
                                        <strong>OVO</strong>
                                    </div>
                                    <div class="bank-card" data-channel="DANA">
                                        <strong>DANA</strong>
                                    </div>
                                    <div class="bank-card" data-channel="ShopeePay">
                                        <strong>ShopeePay</strong>
                                    </div>
                                </div>
                                <input type="text" id="ewalletPhone" name="ewallet_phone" class="sc-input" placeholder="Nomor HP Terdaftar di E-Wallet *">
                            </div>

                            <!-- Sub-Panel 4: Kartu Debit/Kredit -->
                            <div class="payment-content" id="pay-card" style="display:none;">
                                <div class="sc-mini-chips" style="margin-bottom: 12px;">
                                    <div class="bank-card">
                                        <strong>VISA</strong>
                                    </div>
                                    <div class="bank-card">
                                        <strong>MASTERCARD</strong>
                                    </div>
                                    <div class="bank-card">
                                        <strong>GPN</strong>
                                    </div>
                                </div>
                                <div class="sc-form-stack">
                                    <input type="text" id="cardNumber" name="card_number" class="sc-input" maxlength="19" placeholder="Nomor Kartu Debit / Kredit (16 Digit) *">
                                    <input type="text" id="cardHolder" name="card_holder" class="sc-input" placeholder="Nama Pemegang Kartu *">
                                    <div class="sc-form-row-2">
                                        <input type="text" id="cardExpiry" name="card_expiry" class="sc-input" maxlength="5" placeholder="Masa Berlaku (MM/YY) *">
                                        <input type="password" id="cardCvv" name="card_cvv" class="sc-input" maxlength="4" placeholder="CVV (3 Digit) *">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- KOLOM KANAN: Ringkasan Belanja -->
                <div>
                    <div class="sc-summary-sticky">
                        <h2 class="sc-card-title">Ringkasan Belanja</h2>

                        <div class="sc-sum-row">
                            <span>Subtotal Produk (<span id="summaryTotalQty">0</span> Item)</span>
                            <span id="summarySubtotal">Rp 0</span>
                        </div>
                        <div class="sc-sum-row">
                            <span>Biaya Pengiriman (<span id="summaryCourierName">JNE Trucking</span>)</span>
                            <span id="summaryShippingCost">Rp 35.000</span>
                        </div>
                        <div class="sc-sum-row">
                            <span>Diskon Promo</span>
                            <span style="color:#00cc66;" id="summaryDiscount">-Rp 0</span>
                        </div>

                        <div class="sc-sum-divider"></div>

                        <div class="sc-sum-total">
                            <span>Total Tagihan</span>
                            <span class="total-price" id="summaryGrandTotal">Rp 0</span>
                        </div>

                        <button type="button" class="sc-btn-order" id="btnSubmitOrder">
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>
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
            <input type="text" id="chatbotInput" name="chatbot_message" placeholder="Ketik pertanyaan Anda...">
            <button id="chatbotSend" type="button" aria-label="Kirim Pesan"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <button class="floating-btn" id="chatbotToggle" type="button">
        <i class="fas fa-robot"></i> TANYA AI
    </button>

    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/checkout-api.js') }}"></script>
</body>
</html>