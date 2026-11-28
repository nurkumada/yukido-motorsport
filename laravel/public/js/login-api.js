
/* =========================================
   YUKIDO AUTH - LARAVEL
   Tidak menggunakan PHP Native API
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const authModal = document.getElementById("authModalOverlay");
    const authWrapper = document.getElementById("authWrapper");

    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    // =====================================
    // MODAL LOGIN / REGISTER
    // =====================================

    window.openAuthModal = function (mode = "login") {
        if (!authModal || !authWrapper) return;

        authModal.classList.add("show");
        authWrapper.classList.toggle("active", mode === "register");

        hideMsgs();
    };

    window.closeAuthModal = function () {
        if (authModal) {
            authModal.classList.remove("show");
        }
    };

    if (authModal) {
        authModal.addEventListener("click", function (e) {
            if (e.target === authModal) {
                window.closeAuthModal();
            }
        });
    }

    // =====================================
    // PINDAH LOGIN DAN REGISTER
    // =====================================

    document.querySelectorAll(".SignUpLink").forEach(function (el) {
        el.addEventListener("click", function (e) {
            e.preventDefault();

            hideMsgs();

            if (authWrapper) {
                authWrapper.classList.add("active");
            }
        });
    });

    document.querySelectorAll(".SignInLink").forEach(function (el) {
        el.addEventListener("click", function (e) {
            e.preventDefault();

            hideMsgs();

            if (authWrapper) {
                authWrapper.classList.remove("active");
            }
        });
    });

    // =====================================
    // PESAN ERROR
    // =====================================

    function hideMsgs() {
        ["loginMessage", "registerMessage"].forEach(function (id) {
            const el = document.getElementById(id);

            if (el) {
                el.style.display = "none";
                el.textContent = "";
            }
        });
    }

    window.showMsg = function (boxId, message, type = "error") {
        const box = document.getElementById(boxId);

        if (!box) return;

        box.style.display = "block";
        box.className = "auth-msg-box " +
            (type === "success" ? "msg-ok" : "msg-err");

        box.textContent = message;
    };

    // =====================================
    // LOGIN LARAVEL
    // Form POST normal, tanpa fetch
    // =====================================

    if (loginForm) {
        loginForm.addEventListener("submit", function () {
            const btn = document.getElementById("loginButton");

            if (btn) {
                btn.disabled = true;
                btn.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> MEMPROSES...';
            }
        });
    }

    // =====================================
    // REGISTER LARAVEL
    // Form POST normal, tanpa fetch
    // =====================================

    if (registerForm) {
        registerForm.addEventListener("submit", function () {
            const btn = document.getElementById("registerButton");

            if (btn) {
                btn.disabled = true;
                btn.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> MENDAFTARKAN...';
            }
        });
    }

    // =====================================
    // TAB PESANAN / WISHLIST
    // =====================================

    document.querySelectorAll(".akun-tab-btn").forEach(function (btn) {
        btn.addEventListener("click", function () {

            document.querySelectorAll(".akun-tab-btn")
                .forEach(item => item.classList.remove("active"));

            document.querySelectorAll(".akun-tab-body")
                .forEach(item => item.classList.remove("active"));

            btn.classList.add("active");

            const target = document.getElementById(
                btn.dataset.target
            );

            if (target) {
                target.classList.add("active");
            }
        });
    });

    // =====================================
    // WISHLIST LOKAL PER AKUN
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
        } catch (e) {
            wishlist = [];
        }

        const count = wishlist.length;

        const tabCount = document.getElementById("wishlistCountTab");
        const headerCount = document.getElementById("wishlistCountHeader");

        if (tabCount) tabCount.textContent = count;
        if (headerCount) headerCount.textContent = count;

        if (!wishlistKey || !count) return;

        container.innerHTML = wishlist.map(function (item, index) {
            const card = document.createElement("div");
            card.className = "wish-card";

            const name = document.createElement("h6");
            name.textContent = item.name || "Produk YUKIDO";

            const price = document.createElement("div");
            price.className = "wish-price";
            price.textContent =
                "Rp " + Number(item.price || 0).toLocaleString("id-ID");

            const remove = document.createElement("button");
            remove.type = "button";
            remove.className = "btn-akun-outline";
            remove.textContent = "Hapus";

            remove.addEventListener("click", function () {
                wishlist.splice(index, 1);

                localStorage.setItem(
                    wishlistKey,
                    JSON.stringify(wishlist)
                );

                renderWishlist();
            });

            card.append(name, price, remove);

            return card;
        }).reduce(function (fragment, card) {
            fragment.appendChild(card);
            return fragment;
        }, document.createDocumentFragment());

    }

    renderWishlist();

});
