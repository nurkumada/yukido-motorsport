<!-- Shared YUKIDO header and sidebar: edit this file once for all content pages. -->
<header class="top-nav">
    <div class="nav-left">
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
        <a href="{{ url('/') }}" class="brand-lockup" aria-label="Yukido Motorsport - Beranda">
            <img src="{{ asset('images/logo-yukido.png') }}" alt="" class="logo-img">
            <span class="brand-copy"><span class="brand-name">YUKIDO</span><span class="brand-subtitle">MOTORSPORT</span></span>
        </a>
    </div>

    <div class="header-actions">
        <div class="header-search-wrap">
            <form class="search-bar header-search" id="headerSearchForm" role="search">
                <i class="fas fa-search" aria-hidden="true"></i>
                <input id="headerSearchInput" type="search" placeholder="Cari part balap..." aria-label="Cari part balap">
            </form>
            <button class="icon-btn search-toggle" id="searchToggle" type="button" aria-label="Cari produk" aria-expanded="false" title="Cari produk">
                <i class="fas fa-search" aria-hidden="true"></i>
            </button>
        </div>
        <a href="{{ url('/keranjang') }}" class="icon-btn cart-btn" aria-label="Keranjang belanja" title="Keranjang belanja">
            <i class="fas fa-shopping-cart" aria-hidden="true"></i>
            <span class="badge">3</span>
        </a>
        <a href="{{ url('/login') }}" class="icon-btn" aria-label="Akun / Login" title="Akun / Login">
            <i class="far fa-user" aria-hidden="true"></i>
        </a>
    </div>
</header>

<aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <nav class="sidebar-menu">
        <a href="{{ url('/') }}" class="menu-item"><i class="fas fa-home" aria-hidden="true"></i><span>Beranda</span></a>
        <a href="{{ url('/produk') }}" class="menu-item"><i class="fas fa-th-large" aria-hidden="true"></i><span>Semua Produk</span></a>
        <a href="{{ url('/kategori-produk') }}" class="menu-item"><i class="fas fa-layer-group" aria-hidden="true"></i><span>Kategori Produk</span></a>
        <a href="{{ url('/garansi') }}" class="menu-item"><i class="fas fa-shield-alt" aria-hidden="true"></i><span>Klaim Garansi</span></a>
        <a href="{{ url('/tim-balap') }}" class="menu-item"><i class="fas fa-flag-checkered" aria-hidden="true"></i><span>Tim Balap YUKIDO</span></a>
        <a href="{{ url('/dukungan-ahm') }}" class="menu-item"><i class="fas fa-handshake" aria-hidden="true"></i><span>Dukungan AHM</span></a>
        <a href="{{ url('/lokasi') }}" class="menu-item"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>Lokasi Kami</span></a>
        <a href="{{ url('/keranjang') }}" class="menu-item"><i class="fas fa-shopping-cart" aria-hidden="true"></i><span>Keranjang Belanja</span><span class="badge">3 Part</span></a>
        <a href="{{ url('/login') }}" class="menu-item"><i class="fas fa-user-circle" aria-hidden="true"></i><span>Akun / Login</span></a>
    </nav>
    <div class="sidebar-footer">
        <div class="telemetry-status">
            <span>YUKIDO TELEMETRY</span>
            <span class="status-indicator"><span class="dot"></span> ONLINE</span>
        </div>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>