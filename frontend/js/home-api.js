
(function () {
    // =========================================
    // KONFIGURASI API
    // =========================================

    const PRODUCT_API = "/api/products";
    const CATEGORY_API = "/api/categories";

    // Sementara tetap memakai endpoint PHP Native
    // khusus fungsi keranjang yang belum dimigrasikan.
    const LEGACY_API_BASE = "../backend";

    const sliderEl = document.getElementById("kategoriSlider");
    const gridEl = document.getElementById("homeProdukGrid");
    const topSearchInput = document.querySelector(".search-bar input");

    let allHomeProducts = [];

    const fallbackCategoryImages = {
        "air-tools": "/images/air_tools.png",
        "pneumatic": "/images/pneumatic.png",
        "automotive": "/images/automotive.png",
        "hand-tools": "/images/hand_tools.png",
        "pliers-tools": "/images/pilers_tools.png",
        "screwdriver": "/images/screwdriver.png",
        "accessories": "/images/accessories.png",
        "insulation": "/images/insulation.png",
        "general": "/images/general.png",
        "tools-storage": "/images/tools_storage.png",
        "inverter": "/images/inverter.png"
    };

    // =========================================
    // FORMAT RUPIAH
    // =========================================

    function formatRupiah(value) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(Number(value || 0));
    }

    // =========================================
    // ESCAPE HTML
    // =========================================

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, char => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[char]);
    }

    // =========================================
    // URL GAMBAR
    // =========================================

    function resolveMediaUrl(path, fallback = "/images/yukido.png") {
        if (!path) return fallback;

        if (/^https?:\/\//i.test(path)) {
            return path;
        }

        const clean = String(path)
            .replace(/\\/g, "/")
            .replace(/^\.?\//, "");

        return "/" + clean.replace(/^\/+/, "");
    }

    // =========================================
    // TAMPILKAN KATEGORI BERANDA
    // =========================================

    function renderHomeCategories(categories) {
        if (!sliderEl || !Array.isArray(categories) || categories.length === 0) {
            return;
        }

        sliderEl.innerHTML = categories.map(cat => {
            const slug = String(cat.slug || "")
                .toLowerCase();

            const fallbackImg =
                fallbackCategoryImages[slug] || "/images/general.png";

            const imgSrc = resolveMediaUrl(
                cat.image_path,
                fallbackImg
            );

            const totalPart = Number(cat.total_products || 0);

            const badgeText = totalPart >= 100
                ? "100+ Part"
                : `${totalPart} Part`;

            const categoryUrl =
                `/produk?category=${encodeURIComponent(cat.slug || cat.id)}`;

            return `
                <div class="kategori-card">
                    <div class="kategori-image">
                        <img
                            src="${escapeHtml(imgSrc)}"
                            alt="${escapeHtml(cat.name)}"
                            onerror="this.onerror=null;this.src='${escapeHtml(fallbackImg)}';"
                        >

                        <span class="kategori-badge">
                            ${escapeHtml(badgeText)}
                        </span>
                    </div>

                    <div class="kategori-info">
                        <h3>
                            ${escapeHtml(String(cat.name || "").toUpperCase())}
                        </h3>

                        <p>
                            Koleksi ${escapeHtml(cat.name)}
                            resmi PT Yukido Power Teknik dengan standar
                            kualitas bengkel dan industri.
                        </p>

                        <a
                            href="${categoryUrl}"
                            class="btn-katalog"
                        >
                            BUKA KATALOG
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            `;
        }).join("");
    }

    // =========================================
    // TAMPILKAN PRODUK BERANDA
    // =========================================

    function renderHomeProducts(products) {
        if (!gridEl || !Array.isArray(products) || products.length === 0) {
            return;
        }

        gridEl.innerHTML = products.map(prod => {
            const id = Number(prod.id);
            const slug = encodeURIComponent(prod.slug || id);

            const sku = prod.sku || `YKD-${id}`;

            const categoryLabel =
                prod.category_name || "PRODUK YUKIDO";

            const desc =
                prod.description ||
                "Produk perkakas dan peralatan teknik resmi PT Yukido Power Teknik.";

            const imgSrc = resolveMediaUrl(
                prod.image_path,
                "/images/yukido.png"
            );

            const stock = Number(prod.stock ?? 0);

            const badgeText = prod.badge ||
                (stock > 0 ? "TERSEDIA" : "HABIS");

            const detailUrl = `/detail-produk/${slug}`;

            return `
                <div
                    class="produk-card"
                    data-id="${id}"
                    data-price="${Number(prod.price || 0)}"
                >
                    <div class="produk-image">
                        <a
                            href="${detailUrl}"
                            aria-label="Lihat ${escapeHtml(prod.name)}"
                        >
                            <img
                                src="${escapeHtml(imgSrc)}"
                                alt="${escapeHtml(prod.name)}"
                                onerror="this.onerror=null;this.src='/images/yukido.png';"
                            >
                        </a>

                        <span class="badge-terlaris">
                            ${escapeHtml(String(badgeText).toUpperCase())}
                        </span>

                        <span class="sku">
                            ${escapeHtml(sku)}
                        </span>
                    </div>

                    <div class="produk-info">
                        <div class="produk-header">
                            <span class="produk-type">
                                ${escapeHtml(String(categoryLabel).toUpperCase())}
                            </span>

                            <span class="rating">
                                <i class="fas fa-star"></i>
                                ${escapeHtml(prod.rating ?? "0 (0)")}
                            </span>
                        </div>

                        <h3>${escapeHtml(prod.name)}</h3>

                        <p class="produk-desc">
                            ${escapeHtml(desc)}
                        </p>

                        <div class="produk-footer">
                            <div>
                                <span class="label">HARGA RESMI</span>

                                <span class="harga">
                                    ${formatRupiah(prod.price)}
                                </span>
                            </div>

                            <div class="produk-actions">
                                <a
                                    href="${detailUrl}"
                                    class="btn-detail"
                                    style="text-decoration:none; display:inline-flex; align-items:center; gap:4px;"
                                >
                                    <i class="fas fa-info-circle"></i>
                                    DETAIL
                                </a>

                                <button
                                    class="btn-beli"
                                    type="button"
                                    data-home-buy="${id}"
                                    ${stock < 1 ? "disabled" : ""}
                                >
                                    <i class="fas fa-shopping-cart"></i>
                                    ${stock < 1 ? "HABIS" : "BELI"}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join("");

        if (typeof window.runCardEnhancements === "function") {
            window.runCardEnhancements();
        }
    }

    // =========================================
    // AMBIL KATEGORI DARI LARAVEL
    // =========================================

    async function fetchHomeCategories() {
        try {
            const res = await fetch(CATEGORY_API, {
                credentials: "same-origin",
                headers: {
                    "Accept": "application/json"
                }
            });

            if (!res.ok) {
                throw new Error("Gagal mengambil kategori Laravel.");
            }

            const json = await res.json();

            if (
                json.success &&
                Array.isArray(json.data) &&
                json.data.length > 0
            ) {
                renderHomeCategories(json.data);
            }
        } catch (err) {
            console.warn(
                "Kategori beranda memakai tampilan bawaan:",
                err
            );
        }
    }

    // =========================================
    // AMBIL PRODUK DARI LARAVEL
    // =========================================

    async function fetchHomeProducts() {
        try {
            const res = await fetch(PRODUCT_API, {
                credentials: "same-origin",
                headers: {
                    "Accept": "application/json"
                }
            });

            if (!res.ok) {
                throw new Error("Gagal mengambil produk Laravel.");
            }

            const json = await res.json();

            if (
                json.success &&
                Array.isArray(json.data) &&
                json.data.length > 0
            ) {
                allHomeProducts = json.data;

                renderHomeProducts(
                    allHomeProducts.slice(0, 4)
                );
            }
        } catch (err) {
            console.warn(
                "Produk populer beranda memakai tampilan bawaan:",
                err
            );
        }
    }

    // =========================================
    // SINKRONISASI BADGE KERANJANG
    // SEMENTARA MASIH PHP NATIVE
    // =========================================

    async function syncHomeCartBadge() {
        try {
            const res = await fetch(
                `${LEGACY_API_BASE}/cart/index.php`,
                {
                    credentials: "same-origin"
                }
            );

            if (!res.ok) return;

            const json = await res.json();

            if (!json.success || !Array.isArray(json.data)) {
                return;
            }

            const count = json.data.length;

            const sidebarBadge =
                document.getElementById("sidebarCartBadge");

            if (sidebarBadge) {
                sidebarBadge.textContent = `${count} Item`;
            }

            const cartBtn = document.querySelector(".cart-btn");

            if (cartBtn) {
                let navBadge = cartBtn.querySelector(".badge");

                if (!navBadge) {
                    navBadge = document.createElement("span");
                    navBadge.className = "badge";
                    cartBtn.appendChild(navBadge);
                }

                navBadge.textContent = count;
            }
        } catch {
            // Biarkan nilai bawaan jika belum login
            // atau endpoint lama belum merespons.
        }
    }

    // =========================================
    // TOMBOL BELI
    // SEMENTARA MASIH PHP NATIVE
    // =========================================

    if (gridEl) {
        gridEl.addEventListener("click", async event => {
            const buyBtn = event.target.closest("[data-home-buy]");

            if (!buyBtn) return;

            const productId = Number(buyBtn.dataset.homeBuy);

            if (!productId) return;

            const originalHtml = buyBtn.innerHTML;

            buyBtn.disabled = true;

            buyBtn.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> MEMPROSES...';

            try {
                const res = await fetch(
                    `${LEGACY_API_BASE}/cart/add.php`,
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        credentials: "same-origin",
                        body: JSON.stringify({
                            product_id: productId,
                            quantity: 1
                        })
                    }
                );

                const result = await res.json();

                if (!res.ok || !result.success) {
                    if (res.status === 401) {
                        alert(
                            "Silakan login terlebih dahulu sebelum membeli produk."
                        );

                        window.location.href = "/login";
                        return;
                    }

                    throw new Error(
                        result.message ||
                        "Gagal menambahkan produk ke keranjang."
                    );
                }

                await syncHomeCartBadge();

                if (result.cart_item_id) {
                    sessionStorage.setItem(
                        "yukido_checkout_items",
                        JSON.stringify([
                            Number(result.cart_item_id)
                        ])
                    );

                    window.location.href = "/checkout";
                } else {
                    window.location.href = "/keranjang";
                }
            } catch (err) {
                alert(
                    err.message ||
                    "Terjadi kesalahan saat memproses pembelian."
                );

                buyBtn.disabled = false;
                buyBtn.innerHTML = originalHtml;
            }
        });
    }

    // =========================================
    // PENCARIAN PRODUK BERANDA
    // =========================================

    if (topSearchInput) {
        topSearchInput.addEventListener("keydown", event => {
            if (event.key !== "Enter") return;

            event.preventDefault();

            const searchValue = topSearchInput.value.trim();
            const q = searchValue.toLowerCase();

            if (!q) {
                if (allHomeProducts.length > 0) {
                    renderHomeProducts(
                        allHomeProducts.slice(0, 4)
                    );
                }

                return;
            }

            if (allHomeProducts.length > 0) {
                const matches = allHomeProducts.filter(p =>
                    String(p.name || "").toLowerCase().includes(q) ||
                    String(p.sku || "").toLowerCase().includes(q) ||
                    String(p.description || "").toLowerCase().includes(q)
                );

                if (matches.length > 0) {
                    renderHomeProducts(matches.slice(0, 8));

                    gridEl?.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });

                    return;
                }
            }

            window.location.href =
                `/produk?search=${encodeURIComponent(searchValue)}`;
        });
    }

    // =========================================
    // JALANKAN API
    // =========================================

    document.addEventListener("DOMContentLoaded", () => {
        fetchHomeCategories();
        fetchHomeProducts();
        syncHomeCartBadge();
    });

})();
