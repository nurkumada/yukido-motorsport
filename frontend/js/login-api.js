
/* =========================================
   YUKIDO AUTH - LARAVEL VERSION
   Tidak menggunakan PHP Native / fetch login
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const authModal = document.getElementById("authModalOverlay");
    const authWrapper = document.getElementById("authWrapper");

    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    // =====================================
    // BUKA MODAL
    // =====================================

    window.openAuthModal = function (mode = "login") {
        if (!authModal || !authWrapper) return;

        hideMessages();

        authModal.classList.add("show");
        authWrapper.classList.toggle("active", mode === "register");
    };

    // =====================================
    // TUTUP MODAL
    // =====================================

    window.closeAuthModal = function () {
        if (authModal) {
            authModal.classList.remove("show");
        }
    };

    if (authModal) {
        authModal.addEventListener("click", function (event) {
            if (event.target === authModal) {
                window.closeAuthModal();
            }
        });
    }

    // =====================================
    // PINDAH LOGIN / REGISTER
    // =====================================

    document.querySelectorAll(".SignUpLink").forEach(function (link) {
        link.addEventListener("click", function (event) {
            event.preventDefault();

            hideMessages();

            if (authWrapper) {
                authWrapper.classList.add("active");
            }
        });
    });

    document.querySelectorAll(".SignInLink").forEach(function (link) {
        link.addEventListener("click", function (event) {
            event.preventDefault();

            hideMessages();

            if (authWrapper) {
                authWrapper.classList.remove("active");
            }
        });
    });

    // =====================================
    // NOTIFIKASI
    // =====================================

    function hideMessages() {
        ["loginMessage", "registerMessage"].forEach(function (id) {
            const box = document.getElementById(id);

            if (box) {
                box.style.display = "none";
                box.textContent = "";
            }
        });
    }

    window.showMsg = function (boxId, message, type = "error") {
        const box = document.getElementById(boxId);

        if (!box) return;

        box.style.display = "block";
        box.className =
            "auth-msg-box " +
            (type === "success" ? "msg-ok" : "msg-err");

        box.textContent = message;
    };

    // =====================================
    // TOGGLE PASSWORD
    // =====================================

    window.togglePassword = function (inputId, button) {
        const input = document.getElementById(inputId);

        if (!input) return;

        const icon = button
            ? button.querySelector("i")
            : null;

        input.type =
            input.type === "password" ? "text" : "password";

        if (icon) {
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        }
    };

    // =====================================
    // LOGIN LARAVEL
    // Form dikirim normal ke POST /login
    // Tidak menggunakan fetch()
    // =====================================

    if (loginForm) {
        loginForm.addEventListener("submit", function () {
            const button = document.getElementById("loginButton");

            if (button) {
                button.disabled = true;
                button.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> MEMPROSES...';
            }
        });
    }

    // =====================================
    // REGISTER LARAVEL
    // Form dikirim normal ke POST /register
    // Tidak menggunakan fetch()
    // =====================================

    if (registerForm) {
        registerForm.addEventListener("submit", function () {
            const button = document.getElementById("registerButton");

            if (button) {
                button.disabled = true;
                button.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> MENDAFTARKAN...';
            }
        });
    }

    // =====================================
    // TAB PESANAN DAN WISHLIST
    // =====================================

    document.querySelectorAll(".akun-tab-btn").forEach(function (button) {
        button.addEventListener("click", function () {

            document.querySelectorAll(".akun-tab-btn")
                .forEach(item => item.classList.remove("active"));

            document.querySelectorAll(".akun-tab-body")
                .forEach(item => item.classList.remove("active"));

            button.classList.add("active");

            const target = document.getElementById(
                button.dataset.target
            );

            if (target) {
                target.classList.add("active");
            }
        });
    });

    // =====================================
    // WISHLIST LOKAL
    // =====================================

    const userId =
        document.getElementById("activeUserId")?.value || null;

    const wishlistKey = userId
        ? "yukido_wishlist_" + userId
        : null;

    function renderWishlist() {
        const container =
            document.getElementById("wishlistContainer");

        if (!container) return;

        let wishlist = [];

        try {
            wishlist = wishlistKey
                ? JSON.parse(localStorage.getItem(wishlistKey) || "[]")
                : [];
        } catch (_) {
            wishlist = [];
        }

        const count = wishlist.length;

        const tabCount = document.getElementById("wishlistCountTab");
        const headerCount = document.getElementById("wishlistCountHeader");

        if (tabCount) tabCount.textContent = count;
        if (headerCount) headerCount.textContent = count;

        if (!wishlistKey) {
            container.innerHTML = `
                <div class="akun-empty-state">
                    <i class="far fa-heart"></i>
                    <h5>Silakan login untuk melihat Wishlist</h5>
                    <p>Masuk ke akun YUKIDO Anda untuk melihat produk favorit.</p>
                </div>
            `;
            return;
        }

        if (!wishlist.length) {
            container.innerHTML = `
                <div class="akun-empty-state">
                    <i class="far fa-heart"></i>
                    <h5>Wishlist masih kosong</h5>
                    <p>Simpan produk favorit Anda dari katalog.</p>
                    <a href="/produk" class="btn-akun-solid">
                        Lihat Produk
                    </a>
                </div>
            `;
            return;
        }

        container.innerHTML = `
            <div class="wishlist-grid">
                ${wishlist.map((item, index) => `
                    <div class="wish-card">
                        <img src="${item.image || '/images/yukido.png'}"
                             alt="${item.name || 'Produk YUKIDO'}">

                        <div>
                            <h6>${item.name || 'Produk'}</h6>
                            <div class="wish-price">
                                Rp ${Number(item.price || 0).toLocaleString("id-ID")}
                            </div>
                        </div>

                        <div class="wish-actions">
                            <a href="/produk" class="btn-akun-solid">
                                Lihat
                            </a>

                            <button type="button"
                                    class="btn-akun-outline"
                                    data-remove-wishlist="${index}">
                                Hapus
                            </button>
                        </div>
                    </div>
                `).join("")}
            </div>
        `;
    }

    document.addEventListener("click", function (event) {
        const button = event.target.closest("[data-remove-wishlist]");

        if (!button || !wishlistKey) return;

        let wishlist = [];

        try {
            wishlist = JSON.parse(localStorage.getItem(wishlistKey) || "[]");
        } catch (_) {}

        wishlist.splice(Number(button.dataset.removeWishlist), 1);

        localStorage.setItem(wishlistKey, JSON.stringify(wishlist));

        renderWishlist();
    });

    renderWishlist();

});
