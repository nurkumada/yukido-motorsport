(function () {
    const authModal = document.getElementById("authModalOverlay");
    const authWrapper = document.getElementById("authWrapper");
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

    const activeUserIdEl = document.getElementById("activeUserId");
    let currentUserId = activeUserIdEl && activeUserIdEl.value ? activeUserIdEl.value : null;

    if (currentUserId) {
        localStorage.setItem("yukido_active_user_id", String(currentUserId));
    } else {
        localStorage.removeItem("yukido_active_user_id");
        localStorage.removeItem("yukido_wishlist");
    }

    function getWishlistStorageKey() {
        return currentUserId ? `yukido_wishlist_${currentUserId}` : null;
    }

    function hideMsgs() {
        ["loginMessage", "registerMessage"].forEach((id) => {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = "none";
                el.textContent = "";
                el.classList.remove("msg-ok", "msg-err", "is-success", "is-error");
            }
        });
    }

    window.showMsg = function (boxId, text, type = "success") {
        const box = document.getElementById(boxId);
        if (!box) return;
        const isSuccess = type === "success";
        box.style.display = "block";
        box.className = "auth-msg-box animation " + (isSuccess ? "msg-ok is-success" : "msg-err is-error");
        box.textContent = text;
    };

    window.openAuthModal = function (mode = "login") {
        if (!authModal || !authWrapper) return;
        hideMsgs();
        if (mode === "register") {
            authWrapper.classList.add("active");
        } else {
            authWrapper.classList.remove("active");
        }
        authModal.classList.add("show");
        document.body.style.overflow = "hidden";
    };

    window.closeAuthModal = function () {
        if (!authModal) return;
        authModal.classList.remove("show");
        document.body.style.overflow = "";
    };

    window.togglePassword = function (inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = btn ? btn.querySelector("i") : null;
        if (input.type === "password") {
            input.type = "text";
            if (icon) {
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        } else {
            input.type = "password";
            if (icon) {
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    };

    async function parseJsonResponse(res, fallbackMsg) {
        const rawText = await res.text();
        try {
            return JSON.parse(rawText);
        } catch {
            throw new Error(`${fallbackMsg} (HTTP ${res.status} — respons bukan JSON, cek rute di routes/web.php atau storage/logs/laravel.log).`);
        }
    }

    if (authModal) {
        authModal.addEventListener("click", (e) => {
            if (e.target === authModal) {
                window.closeAuthModal();
            }
        });
    }

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && authModal && authModal.classList.contains("show")) {
            window.closeAuthModal();
        }
    });

    const signUpLink = document.querySelector(".SignUpLink");
    if (signUpLink && authWrapper) {
        signUpLink.addEventListener("click", () => {
            authWrapper.classList.add("active");
            hideMsgs();
        });
    }

    const signInLink = document.querySelector(".SignInLink");
    if (signInLink && authWrapper) {
        signInLink.addEventListener("click", () => {
            authWrapper.classList.remove("active");
            hideMsgs();
        });
    }

    /* PROSES LOGIN KE LARAVEL */
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", async function (e) {
            e.preventDefault();
            hideMsgs();

            const btn = document.getElementById("loginButton");
            const identifier = document.getElementById("loginEmail")?.value.trim() || "";
            const password = document.getElementById("loginPassword")?.value || "";
            const remember = Boolean(document.getElementById("rememberMe")?.checked);

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> MEMPROSES...';
            }

            try {
                const res = await fetch("/login", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    credentials: "same-origin",
                    body: JSON.stringify({
                        login: identifier,
                        email: identifier,
                        password: password,
                        remember: remember,
                    }),
                });

                const result = await parseJsonResponse(res, "Login gagal");
                if (!res.ok || result.status !== "success") {
                    const msg = result.message || (result.errors ? Object.values(result.errors).flat()[0] : "Login gagal.");
                    throw new Error(msg);
                }

                window.showMsg("loginMessage", result.message || "Login berhasil!", "success");
                setTimeout(() => {
                    window.closeAuthModal();
                    window.location.reload();
                }, 400);
            } catch (err) {
                window.showMsg("loginMessage", err.message || "Gagal terhubung ke server.", "error");
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = "MASUK SEKARANG";
                }
            }
        });
    }

    /* PROSES REGISTER KE LARAVEL */
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", async function (e) {
            e.preventDefault();
            hideMsgs();

            const btn = document.getElementById("registerButton");
            const fullName = document.getElementById("regName")?.value.trim() || "";
            const email = document.getElementById("regEmail")?.value.trim() || "";
            const phone = document.getElementById("regPhone")?.value.trim() || "";
            const password = document.getElementById("regPassword")?.value || "";

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> MENDAFTARKAN...';
            }

            try {
                const res = await fetch("/register", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    credentials: "same-origin",
                    body: JSON.stringify({
                        full_name: fullName,
                        email: email,
                        phone: phone,
                        password: password,
                    }),
                });

                const result = await parseJsonResponse(res, "Registrasi gagal");
                if (!res.ok || result.status !== "success") {
                    const msg = result.message || (result.errors ? Object.values(result.errors).flat()[0] : "Registrasi gagal.");
                    throw new Error(msg);
                }

                this.reset();
                window.showMsg("registerMessage", result.message || "Registrasi berhasil!", "success");
                setTimeout(() => {
                    window.closeAuthModal();
                    window.location.reload();
                }, 500);
            } catch (err) {
                window.showMsg("registerMessage", err.message || "Gagal terhubung ke server.", "error");
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = "DAFTAR SEKARANG";
                }
            }
        });
    }

    /* TAB PESANAN & WISHLIST */
    document.querySelectorAll(".akun-tab-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
            document.querySelectorAll(".akun-tab-btn").forEach((b) => b.classList.remove("active"));
            document.querySelectorAll(".akun-tab-body").forEach((body) => body.classList.remove("active"));

            btn.classList.add("active");
            const targetId = btn.getAttribute("data-target");
            const targetBody = targetId ? document.getElementById(targetId) : null;
            if (targetBody) {
                targetBody.classList.add("active");
            }
        });
    });

    /* WISHLIST PER AKUN */
    function loadWishlist() {
        const key = getWishlistStorageKey();
        let wishlist = [];

        if (key) {
            try {
                wishlist = JSON.parse(localStorage.getItem(key) || "[]");
            } catch {
                wishlist = [];
            }
        }

        const tabCount = document.getElementById("wishlistCountTab");
        const headerCount = document.getElementById("wishlistCountHeader");
        if (tabCount) tabCount.textContent = wishlist.length;
        if (headerCount) headerCount.textContent = wishlist.length;

        const container = document.getElementById("wishlistContainer");
        if (!container) return;

        if (!key) {
            container.innerHTML = `
                <div class="akun-empty-state">
                    <i class="far fa-heart"></i>
                    <h5>Silakan login untuk melihat Wishlist</h5>
                    <p>Masuk ke akun YUKIDO Anda untuk menyimpan dan melihat perkakas favorit.</p>
                    <button type="button" class="btn-akun-solid" onclick="openAuthModal('login')">Login Sekarang</button>
                </div>
            `;
            return;
        }

        if (!wishlist.length) {
            container.innerHTML = `
                <div class="akun-empty-state">
                    <i class="far fa-heart"></i>
                    <h5>Wishlist masih kosong</h5>
                    <p>Simpan perkakas favorit Anda dari katalog untuk dibeli nanti.</p>
                    <a href="/produk" class="btn-akun-solid" style="display:inline-block;">Lihat Semua Produk</a>
                </div>
            `;
            return;
        }

        container.innerHTML =
            `<div class="wishlist-grid">` +
            wishlist
                .map(
                    (item, idx) => `
                <div class="wish-card">
                    <img src="${item.image || "/images/logo-yukido.png"}" alt="${item.name}">
                    <div>
                        <h6>${item.name}</h6>
                        <div class="wish-price">Rp ${Number(item.price || 0).toLocaleString("id-ID")}</div>
                    </div>
                    <div class="wish-actions">
                        <a href="/produk" class="btn-akun-solid">Lihat</a>
                        <button type="button" class="btn-akun-outline btn-remove-wish" data-index="${idx}">Hapus</button>
                    </div>
                </div>
            `
                )
                .join("") +
            `</div>`;

        container.querySelectorAll(".btn-remove-wish").forEach((btn) => {
            btn.addEventListener("click", function () {
                const idx = parseInt(this.getAttribute("data-index"), 10);
                if (!key) return;
                let items = [];
                try {
                    items = JSON.parse(localStorage.getItem(key) || "[]");
                } catch {
                    items = [];
                }
                if (!isNaN(idx) && idx >= 0 && idx < items.length) {
                    items.splice(idx, 1);
                    localStorage.setItem(key, JSON.stringify(items));
                }
                loadWishlist();
            });
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        loadWishlist();
    });
})();