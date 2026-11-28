<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran & Konfirmasi - PT. Yukido Power Teknik</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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

    <main class="main-content">
        <div class="pg-payment-wrapper">
            <div class="pg-card">
                <!-- Header Status -->
                <div class="pg-top-status" id="pgStatusHeader">
                    <div class="pg-status-badge pending" id="pgStatusBadge">
                        <i class="fas fa-clock"></i> MENUNGGU PEMBAYARAN
                    </div>
                    <span class="pg-order-id">No. Pesanan: <strong id="pgOrderId">-</strong></span>
                </div>

                <!-- Total & Batas Waktu -->
                <div class="pg-amount-box">
                    <div class="pg-total-col">
                        <span>Total Pembayaran</span>
                        <h2 id="pgTotalAmount">Rp 0</h2>
                    </div>
                    <div class="pg-timer-col">
                        <span>Bayar Dalam</span>
                        <div class="pg-countdown" id="countdown">02:00:00</div>
                    </div>
                </div>

                <!-- Detail Metode Pembayaran -->
                <div class="pg-method-box">
                    <div class="pg-method-head">
                        <span id="pgMethodName">Memuat metode...</span>
                        <span class="pg-auto-verify"><i class="fas fa-bolt"></i> Verifikasi Otomatis</span>
                    </div>

                    <!-- Tampilan VA / E-Wallet / Kartu Debit -->
                    <div class="pg-va-area" id="pgVaArea">
                        <label id="pgCodeLabel">Nomor Virtual Account / Kode Bayar:</label>
                        <div class="pg-va-row">
                            <strong id="vaNumber">-</strong>
                            <button type="button" class="pg-btn-copy" id="btnCopyPgCode">
                                <i class="fas fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>

                    <!-- Tampilan QRIS (Muncul otomatis jika memilih QRIS di Checkout) -->
                    <div class="pg-qris-area" id="pgQrisArea" style="display: none;">
                        <p>Scan kode QRIS di bawah menggunakan aplikasi m-Banking atau E-Wallet Anda:</p>
                        <div class="pg-qr-box">
                            <img id="pgQrisImg" src="" alt="QRIS YUKIDO" style="width:170px; height:170px; border-radius:8px; background:#fff; padding:8px; margin-bottom:8px;">
                            <span>PT YUKIDO POWER TEKNIK</span>
                            <small id="pgQrisNmid">NMID: ID1020268831001</small>
                        </div>
                    </div>
                </div>

                <!-- Rincian Pesanan & Pengiriman -->
                <div class="pg-guide-box" style="margin-bottom: 16px;">
                    <h4><i class="fas fa-box-open"></i> Rincian Pesanan &amp; Pengiriman</h4>
                    <div id="pgOrderItems" style="font-size: 13px; margin-top: 8px;"></div>
                    <div id="pgShippingInfo" style="font-size: 12px; color: #aaa; margin-top: 10px; padding-top: 8px; border-top: 1px solid #2a2a2a;"></div>
                </div>

                <!-- Petunjuk Pembayaran Singkat -->
                <div class="pg-guide-box">
                    <h4><i class="fas fa-info-circle"></i> Petunjuk Pembayaran</h4>
                    <ol id="pgInstructionList">
                        <li>Memuat instruksi pembayaran...</li>
                    </ol>
                </div>

                <!-- Tombol Aksi -->
                <div class="pg-actions">
                    <button type="button" class="pg-btn-simulate" id="btnSimulatePaid">
                        <i class="fas fa-check-circle"></i> Simulasi Sudah Bayar (Konfirmasi Lunas)
                    </button>
                    <a href="{{ url('/') }}" class="pg-btn-home">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/konfirmasi-api.js') }}"></script>
</body>
</html>