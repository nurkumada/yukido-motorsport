<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Semua Produk - YUKIDO Motorsport</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* =====================================
           TOMBOL AKSI PRODUK YUKIDO
        ===================================== */

        .produk-card .produk-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px 14px;
        }

        .produk-card .btn-cart-add {
            width: 44px;
            height: 40px;
            flex: 0 0 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #242424;
            color: #fff;
            border: 1px solid #444;
            border-radius: 7px;
            font-size: 17px;
            cursor: pointer;
            transition: .2s ease;
        }

        .produk-card .btn-cart-add:hover:not(:disabled) {
            background: #e60000;
            border-color: #e60000;
        }

        .produk-card .btn-beli {
            flex: 1;
            min-height: 40px;
            background: #e60000;
            color: #fff;
            border: 1px solid #e60000;
            border-radius: 7px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: .2s ease;
        }

        .produk-card .btn-beli:hover:not(:disabled) {
            background: #bd0000;
            border-color: #bd0000;
        }

        .produk-card .btn-cart-add:disabled,
        .produk-card .btn-beli:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .produk-card .produk-img-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .produk-card .produk-actions {
                gap: 7px;
                padding: 0 8px 10px;
            }

            .produk-card .btn-cart-add {
                width: 40px;
                height: 38px;
                flex-basis: 40px;
            }

            .produk-card .btn-beli {
                min-height: 38px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- TOP NAVIGATION -->
    <nav class="top-nav">
        <div class="nav-left">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>

            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo-yukido.png') }}"
                     alt="YUKIDO Motorsport Logo"
                     class="logo-img">

                <span class="logo-icon"></span>
                <span class="logo-text">YUKIDO</span>
                <span class="logo-sub">ユキドジャパンテクノロジ</span>
            </a>
        </div>

        <div class="nav-center">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="topNavSearch" placeholder="Pencarian">
            </div>
        </div>

        <div class="nav-right">
            <div class="nav-icons">
                <a href="{{ url('/keranjang') }}" class="icon-btn cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                </a>

                <button class="btn-cs">
                    <i class="fas fa-headset"></i> BANTUAN CS
                </button>

                <a href="{{ url('/login') }}"
                   class="icon-btn"
                   style="text-decoration:none;color:inherit;">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar" aria-hidden="true">

        <div class="sidebar-header">
            <a href="{{ url('/') }}" class="sidebar-brand">
                <img src="{{ asset('images/logo-yukido.png') }}" alt="YUKIDO">

                <span>
                    <strong>YUKIDO</strong>
                    <small>POWER TEKNIK</small>
                </span>
            </a>

            <button class="sidebar-close"
                    id="sidebarClose"
                    type="button"
                    aria-label="Tutup menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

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

    <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HERO -->
        <section class="catalog-hero-banner">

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

                    <p class="catalog-hero-subtitle">
                        Menampilkan Produk Produk Berkualitas
                    </p>

                    <div class="catalog-warranty-badge">
                        <i class="fas fa-shield-halved"></i>
                        <span>100% Garansi Seumur Hidup</span>
                    </div>

                </div>
            </div>

            <div class="catalog-hero-right-accent" aria-hidden="true"></div>

        </section>

        <!-- SEARCH DAN FILTER -->
        <form method="GET"
              action="{{ url('/produk') }}"
              class="filter-container"
              id="filterForm">

            <div class="filter-search">
                <i class="fas fa-search"></i>

                <input
                    type="text"
                    name="search"
                    id="searchProduct"
                    value="{{ request('search') }}"
                    placeholder="Cari Produk"
                >
            </div>

            <div class="filter-actions">

                <select class="filter-select"
                        name="sort"
                        id="sortProducts">

                    <option value="newest"
                        {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                        Terbaru
                    </option>

                    <option value="price_low"
                        {{ request('sort') === 'price_low' ? 'selected' : '' }}>
                        Harga Terendah
                    </option>

                    <option value="price_high"
                        {{ request('sort') === 'price_high' ? 'selected' : '' }}>
                        Harga Tertinggi
                    </option>

                    <option value="name"
                        {{ request('sort') === 'name' ? 'selected' : '' }}>
                        Nama Produk
                    </option>

                </select>

                <button type="submit" class="btn-filter-action">
                    <i class="fas fa-sliders-h"></i> FILTER TEKNIS
                </button>

                <a href="{{ url('/produk') }}"
                   class="btn-reset"
                   style="text-decoration:none;display:inline-flex;align-items:center;">
                    RESET
                </a>

            </div>
        </form>

        <!-- CATEGORY TABS -->
        <div class="category-tabs" id="categoryTabs">

            <a href="{{ url('/produk') }}"
               class="cat-tab {{ request('category') ? '' : 'active' }}"
               data-category-id=""
               style="text-decoration:none;">
                Semua Kategori
            </a>

            @foreach (($categories ?? collect()) as $category)

                <a
                    href="{{ url('/produk') }}?category={{ $category->slug }}"
                    class="cat-tab {{ request('category') === $category->slug || (string) request('category') === (string) $category->id ? 'active' : '' }}"
                    data-category-id="{{ $category->id }}"
                    style="text-decoration:none;"
                >
                    {{ $category->name }}
                </a>

            @endforeach

        </div>

        <!-- PRODUCT GRID -->
        <div class="produk-grid" id="productGrid">

            @forelse (($products ?? collect()) as $product)

                @php
                    $primaryImage = $product->images
                        ->sortByDesc('is_primary')
                        ->sortBy('sort_order')
                        ->first();

                    $rawImagePath = $primaryImage?->image_path;

                    $imageUrl = $rawImagePath
                        ? (
                            \Illuminate\Support\Str::startsWith(
                                $rawImagePath,
                                ['http://', 'https://']
                            )
                            ? $rawImagePath
                            : asset(ltrim($rawImagePath, '/'))
                        )
                        : asset('images/logo-yukido.png');
                @endphp

                <article class="produk-card"
                         data-product-id="{{ $product->id }}">

                    <!-- GAMBAR DAN INFORMASI PRODUK -->
                    <a href="{{ url('/detail-produk/' . $product->slug) }}"
                       class="produk-img-link">

                        <div class="produk-img-wrap">
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $primaryImage?->alt_text ?: $product->name }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/logo-yukido.png') }}';"
                            >
                        </div>

                        <div class="produk-info">

                            <span class="produk-sku">
                                {{ $product->sku }}
                            </span>

                            <h3 class="produk-nama">
                                {{ $product->name }}
                            </h3>

                            @if ($product->category)
                                <p class="produk-kategori">
                                    {{ $product->category->name }}
                                </p>
                            @endif

                            <p class="produk-harga">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>

                            <small class="produk-stok">
                                Stok: {{ $product->stock }}
                            </small>

                        </div>
                    </a>

                    <!-- TOMBOL BELI DAN KERANJANG -->
                    <div class="produk-actions">

                        <button
                            type="button"
                            class="btn-cart-add"
                            data-cart-add="{{ $product->id }}"
                            {{ $product->stock < 1 ? 'disabled' : '' }}
                            title="Tambah ke keranjang"
                            aria-label="Tambah {{ $product->name }} ke keranjang"
                        >
                            <i class="fas fa-shopping-cart"></i>
                        </button>

                        <button
                            type="button"
                            class="btn-beli"
                            data-buy-product="{{ $product->id }}"
                            {{ $product->stock < 1 ? 'disabled' : '' }}
                        >
                            {{ $product->stock < 1 ? 'STOK HABIS' : 'BELI' }}
                        </button>

                    </div>

                </article>

            @empty

                <p>Belum ada produk yang tersedia untuk filter ini.</p>

            @endforelse

        </div>

        <!-- PAGINATION -->
        @if (method_exists($products ?? null, 'links') && $products->hasPages())

            <div class="pagination-wrapper"
                 style="margin:24px 0;display:flex;justify-content:center;">
                {{ $products->links() }}
            </div>

        @endif

        <!-- FOOTER -->
        <footer class="footer-yukido">

            <div class="footer-container">

                <div class="footer-col footer-brand">

                    <div class="brand-logo">
                        <span class="logo-text">
                            <span class="red-text">YUKIDO</span>®
                        </span>

                        <span class="logo-sub">
                            ユキドジャパンテクノロジー
                        </span>
                    </div>

                    <p class="brand-desc">
                        YUKIDO Tools adalah merek terpercaya untuk produk
                        perkakas dan alat teknik berkualitas tinggi berstandar
                        Jepang, dirancang untuk memenuhi tingginya tuntutan
                        kerja di industri, bengkel profesional, hingga garasi Anda.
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

                            <a href="#" target="_blank" class="store-badge tokped-btn">
                                <img src="{{ asset('images/tokopedia.png') }}"
                                     alt="Tokopedia"
                                     class="icon-tokped-asli">
                                Tokopedia
                            </a>

                            <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa"
                               target="_blank"
                               class="store-badge tiktok-btn">
                                <i class="fab fa-tiktok"></i> TikTok Shop
                            </a>

                            <a href="https://id.shp.ee/5iRfotBL"
                               target="_blank"
                               class="store-badge shopee-btn">
                                <i class="fas fa-shopping-bag"></i> Shopee
                            </a>

                            <a href="#" target="_blank" class="store-badge lazada-btn">
                                <i class="fas fa-heart"></i> Lazada
                            </a>

                        </div>
                    </div>

                    <div class="follow-section">

                        <h3>FOLLOW US</h3>

                        <div class="social-circles">

                            <a href="#" target="_blank" class="social-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>

                            <a href="https://www.instagram.com/yukido_official?mdxt=OHEwZW41MzNrcWth"
                               target="_blank"
                               class="social-btn instagram">
                                <i class="fab fa-instagram"></i>
                            </a>

                            <a href="https://www.tiktok.com/@pt.yukido.power.teknik?_r=1&_t=ZS-9BI6FlRFsXa"
                               target="_blank"
                               class="social-btn tiktok">
                                <i class="fab fa-tiktok"></i>
                            </a>

                            <a href="https://youtube.com/@ptyukidopowerteknik?si=bgxC51Sionfmf3rR"
                               target="_blank"
                               class="social-btn youtube">
                                <i class="fab fa-youtube"></i>
                            </a>

                        </div>
                    </div>

                </div>
            </div>
        </footer>

        <!-- FLOATING BUTTON -->
        <button class="floating-btn" id="chatbotToggle">
            <i class="fas fa-robot"></i> TANYA AI
        </button>

    </main>

    <!-- AI CHATBOT -->
    <div class="chatbot-container" id="chatbotContainer">

        <div class="chatbot-header">

            <div class="chatbot-title">
                <i class="fas fa-robot"></i>

                <div>
                    <strong>YUKIDO AI Assistant</strong>
                    <span class="chatbot-status">Online</span>
                </div>
            </div>

            <button class="chatbot-close" id="chatbotClose">
                <i class="fas fa-times"></i>
            </button>

        </div>

        <div class="chatbot-messages" id="chatbotMessages">

            <div class="message bot-message">
                Halo! 👋 Saya asisten virtual YUKIDO. Ada yang bisa saya bantu?
                <br><br>
                <i>Coba ketik: "garansi", "ongkir", "lokasi", atau "cara bayar"</i>
            </div>

        </div>

        <div class="chatbot-input-area">
            <input type="text"
                   id="chatbotInput"
                   placeholder="Ketik pertanyaan Anda...">

            <button id="chatbotSend">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>

    </div>

    <!-- JAVASCRIPT LAYOUT -->
    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    <!-- SEARCH DAN SORT -->
    <script>
    (function () {
        const sortSelect = document.getElementById('sortProducts');
        const filterForm = document.getElementById('filterForm');
        const topNavSearch = document.getElementById('topNavSearch');
        const searchInput = document.getElementById('searchProduct');

        if (sortSelect && filterForm) {
            sortSelect.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        if (topNavSearch && searchInput && filterForm) {
            topNavSearch.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchInput.value = topNavSearch.value;
                    filterForm.submit();
                }
            });
        }
    })();
    </script>

    <!-- KERANJANG LARAVEL -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content || "";

        const cartApi = @json(url('/api/cart/add'));
        const cartPage = @json(url('/keranjang'));
        const loginPage = @json(url('/login'));

        async function submitCart(productId, button, mode) {

            if (!productId || button.dataset.processing === "1") {
                return;
            }

            const originalHTML = button.innerHTML;

            button.dataset.processing = "1";
            button.disabled = true;

            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i>';

            try {

                const response = await fetch(cartApi, {
                    method: "POST",

                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest"
                    },

                    credentials: "same-origin",

                    body: JSON.stringify({
                        product_id: Number(productId),
                        quantity: 1
                    })
                });

                let result;

                try {
                    result = await response.json();
                } catch (_) {
                    throw new Error(
                        "Respons server tidak valid. Silakan muat ulang halaman."
                    );
                }

                if (response.status === 401) {
                    alert(
                        "Silakan login terlebih dahulu untuk menggunakan keranjang."
                    );

                    window.location.href = loginPage;
                    return;
                }

                if (!response.ok || result.success !== true) {
                    throw new Error(
                        result.message ||
                        "Produk gagal ditambahkan ke keranjang."
                    );
                }

                if (mode === "buy") {
                    window.location.href = cartPage;
                    return;
                }

                button.innerHTML =
                    '<i class="fas fa-check"></i>';

                alert("Produk berhasil ditambahkan ke keranjang.");

                window.setTimeout(function () {
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                    delete button.dataset.processing;
                }, 900);

            } catch (error) {

                alert(
                    error.message ||
                    "Terjadi kesalahan saat menghubungi server."
                );

                button.innerHTML = originalHTML;
                button.disabled = false;

                delete button.dataset.processing;
            }
        }

        document.addEventListener("click", function (event) {

            const cartButton = event.target.closest("[data-cart-add]");
            const buyButton = event.target.closest("[data-buy-product]");

            if (cartButton) {
                event.preventDefault();

                submitCart(
                    cartButton.dataset.cartAdd,
                    cartButton,
                    "cart"
                );

                return;
            }

            if (buyButton) {
                event.preventDefault();

                submitCart(
                    buyButton.dataset.buyProduct,
                    buyButton,
                    "buy"
                );
            }

        });

    });
    </script>

</body>
</html>
