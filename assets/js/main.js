// ============================================================
// Taste of Punjab - Lightweight JS (College PC Optimized)
// Heavy animations removed: typing effect, scroll reveal,
// counter animation, hero auto-slider, lightbox, favourites,
// sort, price range slider. All core functions kept.
// ============================================================

document.addEventListener("DOMContentLoaded", function () {

    // ================== THEME TOGGLE (same button logic as admin side) ==================
    // Admin uses:  .theme-icon-light (☀ shown in dark mode)
    //              .theme-icon-dark  (☾ shown in light mode)
    // CSS in style.css controls which span is visible based on :root.light-mode
    var themeToggle = document.getElementById("theme-toggle");
    if (themeToggle) {
        themeToggle.addEventListener("click", function () {
            var isLight = document.documentElement.classList.toggle("light-mode");
            localStorage.setItem("top-theme", isLight ? "light" : "dark");
        });
    }

    // ================== MOBILE NAV TOGGLE ==================
    var navToggle = document.querySelector(".nav-toggle");
    var navLinks  = document.querySelector(".nav-links");
    var navClose  = document.getElementById("nav-close");
    if (navToggle && navLinks) {
        navToggle.addEventListener("click", function () {
            navLinks.classList.toggle("show");
        });
    }
    if (navClose && navLinks) {
        navClose.addEventListener("click", function () {
            navLinks.classList.remove("show");
        });
    }
    if (navLinks) {
        var links = navLinks.querySelectorAll("a");
        for (var i = 0; i < links.length; i++) {
            links[i].addEventListener("click", function () {
                navLinks.classList.remove("show");
            });
        }
    }

    // ================== ADMIN SIDEBAR TOGGLE ==================
    var adminToggle = document.getElementById("admin-toggle");
    var sidebar = document.querySelector(".sidebar");
    if (adminToggle && sidebar) {
        adminToggle.addEventListener("click", function () {
            sidebar.classList.toggle("open");
        });
    }

    // ================== MAKE ALL .reveal ELEMENTS VISIBLE (no animation) ==================
    var revealEls = document.querySelectorAll(".reveal, .reveal-left, .reveal-right");
    for (var r = 0; r < revealEls.length; r++) {
        revealEls[r].classList.add("active");
    }

    // ================== COUNTER: show final value immediately ==================
    var counters = document.querySelectorAll(".counter");
    for (var c = 0; c < counters.length; c++) {
        var target = counters[c].getAttribute("data-target") || "0";
        var suffix = counters[c].getAttribute("data-suffix") || "";
        var prefix = counters[c].getAttribute("data-prefix") || "";
        counters[c].textContent = prefix + target + suffix;
    }

    // ================== TYPING TEXT: show first phrase as static text ==================
    var typingEl = document.getElementById("typing-text");
    if (typingEl) {
        typingEl.textContent = "Experience the Authentic Taste of Punjab";
        typingEl.classList.remove("typing-cursor");
    }

    // ================== CATEGORY TABS (Menu Filtering) ==================
    var catTabs   = document.querySelectorAll(".category-tabs button");
    var foodCards = document.querySelectorAll("[data-category]");

    function applyFilters() {
        var activeCat = "";
        for (var t = 0; t < catTabs.length; t++) {
            if (catTabs[t].classList.contains("active")) {
                activeCat = catTabs[t].getAttribute("data-filter");
                break;
            }
        }
        var searchVal = "";
        var searchInput = document.getElementById("menu-search");
        if (searchInput) { searchVal = searchInput.value.toLowerCase(); }

        for (var fc = 0; fc < foodCards.length; fc++) {
            var card     = foodCards[fc];
            var catMatch = activeCat === "" || activeCat === "all" || card.getAttribute("data-category") === activeCat;
            var nameMatch = card.getAttribute("data-name").toLowerCase().indexOf(searchVal) !== -1;
            card.style.display = (catMatch && nameMatch) ? "" : "none";
        }
    }

    for (var t = 0; t < catTabs.length; t++) {
        (function (btn) {
            btn.addEventListener("click", function () {
                for (var x = 0; x < catTabs.length; x++) { catTabs[x].classList.remove("active"); }
                btn.classList.add("active");
                applyFilters();
            });
        })(catTabs[t]);
    }
    if (catTabs.length > 0) { applyFilters(); }

    var searchInput = document.getElementById("menu-search");
    if (searchInput) { searchInput.addEventListener("keyup", applyFilters); }

    // ================== FOOD DETAIL MODAL ==================
    var modalOverlay = document.getElementById("food-modal");
    var modalClose   = document.getElementById("modal-close");
    if (modalClose) {
        modalClose.addEventListener("click", function () {
            if (modalOverlay) { modalOverlay.classList.remove("open"); }
        });
    }
    if (modalOverlay) {
        modalOverlay.addEventListener("click", function (e) {
            if (e.target === modalOverlay) { modalOverlay.classList.remove("open"); }
        });
    }

    var quickViewBtns = document.querySelectorAll(".quick-view-btn");
    for (var qv = 0; qv < quickViewBtns.length; qv++) {
        (function (btn) {
            btn.addEventListener("click", function (e) {
                e.stopPropagation();
                var card = btn.closest ? btn.closest(".food-card") : btn.parentNode;
                if (!card || !modalOverlay) return;
                var img    = card.querySelector(".img-wrap img");
                var name   = card.getAttribute("data-name");
                var price  = card.getAttribute("data-price");
                var desc   = card.getAttribute("data-desc");
                var cat    = card.getAttribute("data-catname");
                var id     = card.getAttribute("data-id");
                var imgUrl = img ? img.src : "";

                var mImg  = document.getElementById("modal-img");
                var mName = document.getElementById("modal-name");
                var mDesc = document.getElementById("modal-desc");
                var mPrice= document.getElementById("modal-price");
                var mCat  = document.getElementById("modal-cat");
                var mCart = document.getElementById("modal-add-cart");

                if (mImg)   mImg.src = imgUrl;
                if (mName)  mName.textContent = name;
                if (mDesc)  mDesc.textContent = desc;
                if (mPrice) mPrice.textContent = "&#8377;" + parseFloat(price).toFixed(2);
                if (mCat)   mCat.textContent = cat;
                if (mCart) {
                    var imgFile = card.getAttribute("data-image") || (img ? img.getAttribute("data-filename") || img.src.split("/").pop() : "");
                    mCart.setAttribute("data-id", id);
                    mCart.setAttribute("data-name", name);
                    mCart.setAttribute("data-price", price);
                    mCart.setAttribute("data-image", imgFile);
                }

                modalOverlay.classList.add("open");
            });
        })(quickViewBtns[qv]);
    }

    // Modal add to cart
    var modalAddCart = document.getElementById("modal-add-cart");
    if (modalAddCart) {
        modalAddCart.addEventListener("click", function () {
            addToCart(
                modalAddCart.getAttribute("data-id"),
                modalAddCart.getAttribute("data-name"),
                modalAddCart.getAttribute("data-price"),
                modalAddCart.getAttribute("data-image")
            );
            if (modalOverlay) { modalOverlay.classList.remove("open"); }
        });
    }

    // ================== USER DASHBOARD TABS ==================
    var dashTabs   = document.querySelectorAll(".dash-nav a[data-tab]");
    var dashPanels = document.querySelectorAll(".dash-tab");

    function activateDashTab(tabId) {
        for (var dt = 0; dt < dashTabs.length; dt++) {
            dashTabs[dt].classList.remove("active");
            if (dashTabs[dt].getAttribute("data-tab") === tabId) { dashTabs[dt].classList.add("active"); }
        }
        for (var dp = 0; dp < dashPanels.length; dp++) {
            dashPanels[dp].classList.remove("active");
            if (dashPanels[dp].id === tabId) { dashPanels[dp].classList.add("active"); }
        }
    }

    for (var dt = 0; dt < dashTabs.length; dt++) {
        (function (tab) {
            tab.addEventListener("click", function (e) {
                e.preventDefault();
                activateDashTab(tab.getAttribute("data-tab"));
            });
        })(dashTabs[dt]);
    }

    if (dashPanels.length > 0 && dashTabs.length > 0) {
        var firstTab = dashTabs[0].getAttribute("data-tab");
        activateDashTab(firstTab);
    }

    // ================== PASSWORD EYE TOGGLE ==================
    document.addEventListener("click", function (e) {
        var btn = e.target;
        while (btn && btn !== document) {
            if (btn.classList && btn.classList.contains("pwd-toggle-btn")) {
                e.preventDefault();
                var targetId = btn.getAttribute("data-target");
                var input = targetId ? document.getElementById(targetId) : null;
                if (!input && btn.parentNode) { input = btn.parentNode.querySelector("input"); }
                if (input) {
                    var icon = btn.querySelector("i") || btn;
                    if (input.type === "password") {
                        input.type = "text";
                        if (icon.classList) { icon.classList.remove("fa-eye"); icon.classList.add("fa-eye-slash"); }
                    } else {
                        input.type = "password";
                        if (icon.classList) { icon.classList.remove("fa-eye-slash"); icon.classList.add("fa-eye"); }
                    }
                }
                break;
            }
            btn = btn.parentNode;
        }
    });

    // ================== NEWSLETTER FORM ==================
    var newsForm = document.getElementById("newsletter-form");
    if (newsForm) {
        newsForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var emailInput = newsForm.querySelector("input[type=email]");
            if (emailInput && emailInput.value) {
                alert("Subscribed! Thank you for joining us.");
                emailInput.value = "";
            }
        });
    }

});

// ================== ADD TO CART (global) ==================
function addToCart(id, name, price, image) {
    var cart = localStorage.getItem("top_cart");
    cart = cart ? JSON.parse(cart) : [];
    var found = false;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == id) {
            cart[i].qty = (cart[i].qty || 1) + 1;
            found = true;
            break;
        }
    }
    if (!found) { cart.push({ id: id, name: name, price: price, image: image, qty: 1 }); }
    localStorage.setItem("top_cart", JSON.stringify(cart));
    updateCartBadge();
    alert(name + " added to cart!");
}

function updateCartBadge() {
    var cart = localStorage.getItem("top_cart");
    cart = cart ? JSON.parse(cart) : [];
    var total = 0;
    for (var i = 0; i < cart.length; i++) { total += (cart[i].qty || 1); }
    var badges = document.querySelectorAll(".cart-count, #cart-badge");
    for (var b = 0; b < badges.length; b++) {
        badges[b].textContent = total;
        badges[b].style.display = total > 0 ? "inline-block" : "none";
    }
}

// Run on load
updateCartBadge();
