// ============================================================
// The Test Of Punjab - Shopping Cart (localStorage-based)
// PHP 5.4 / WAMP 2.4 compatible - no ES6 syntax
// ============================================================

var DELIVERY_CHARGE = 20;
var GST_RATE        = 0.05;

function getCart() {
    var raw = localStorage.getItem("top_cart");
    return raw ? JSON.parse(raw) : [];
}

function saveCart(cart) {
    localStorage.setItem("top_cart", JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    var cart  = getCart();
    var count = cart.reduce(function (sum, item) { return sum + item.qty; }, 0);
    var badge = document.getElementById("cart-count");
    if (badge) badge.textContent = count;
}

function calcCartTotals(cart) {
    var subtotal = 0;
    cart.forEach(function (item) { subtotal += item.price * item.qty; });
    var delivery  = subtotal > 0 ? DELIVERY_CHARGE : 0;
    var gst       = subtotal * GST_RATE;
    var grand     = subtotal + delivery + gst;
    return { subtotal: subtotal, delivery: delivery, gst: gst, grand: grand };
}

function getItemImgSrc(img) {
    if (!img) return "images/logo.jpg";
    var filename = img.split('/').pop().split('\\').pop();
    if (!filename || filename === "" || filename === "logo.jpg" || filename === "logo.png") return "images/logo.jpg";
    return "images/" + filename;
}

function addToCart(id, name, price, image, triggerEl) {
    id = String(id);
    if ((!image || image === "logo.jpg" || image === "logo.png") && triggerEl) {
        image = triggerEl.getAttribute("data-image");
        if (!image) {
            var card = triggerEl.closest(".food-card, .special-mini-card, .special-card");
            if (card) {
                image = card.getAttribute("data-image");
                if (!image) {
                    var cardImg = card.querySelector("img");
                    if (cardImg) {
                        image = cardImg.getAttribute("data-filename") || cardImg.src;
                    }
                }
            }
        }
    }
    if (image) {
        image = image.split('/').pop().split('\\').pop();
    }
    var cart     = getCart();
    var existing = null;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id === id) { existing = cart[i]; break; }
    }
    if (existing) {
        existing.qty += 1;
        if ((!existing.image || existing.image === "logo.jpg" || existing.image === "logo.png") && image) {
            existing.image = image;
        }
    } else {
        cart.push({ id: id, name: name, price: parseFloat(price), image: image || "", qty: 1 });
    }
    saveCart(cart);
    cartBurst(triggerEl);
    if (typeof showToast === "function") {
        showToast("<i class='fa-solid fa-cart-plus'></i> &nbsp;" + (name || "Item") + " added to cart!", "success");
    }
}

function cartBurst(btn) {
    if (!btn) { pulseBadge(); return; }

    // Temporarily show checkmark on button
    var origText = btn.innerHTML;
    btn.innerHTML = "<i class='fa-solid fa-check'></i> Added!";
    btn.style.background = "linear-gradient(135deg, #10b981, #059669)";
    btn.style.color      = "#fff";
    btn.style.transform  = "scale(0.96)";
    btn.disabled         = true;

    // Burst ring element
    var ring = document.createElement("span");
    ring.style.cssText = [
        "position:absolute",
        "top:50%",
        "left:50%",
        "transform:translate(-50%,-50%) scale(0)",
        "width:100%",
        "height:100%",
        "border-radius:inherit",
        "border:2px solid #10b981",
        "pointer-events:none",
        "animation:burst-ring 0.55s ease-out forwards"
    ].join(";");

    if (getComputedStyle(btn).position === "static") {
        btn.style.position = "relative";
    }
    btn.appendChild(ring);

    setTimeout(function () {
        btn.innerHTML = origText;
        btn.style.background = "";
        btn.style.color      = "";
        btn.style.transform  = "";
        btn.disabled         = false;
        if (ring.parentNode) ring.parentNode.removeChild(ring);
        pulseBadge();
    }, 950);
}

function pulseBadge() {
    var badge = document.getElementById("cart-count");
    if (badge) {
        badge.style.transform = "scale(1.5)";
        badge.style.transition = "transform 0.18s ease";
        setTimeout(function () { badge.style.transform = "scale(1)"; }, 200);
    }
    var cartLink = document.getElementById("cart-icon-link");
    if (cartLink) {
        cartLink.classList.remove("pulse-ring");
        void cartLink.offsetWidth; // reflow
        cartLink.classList.add("pulse-ring");
        setTimeout(function () { cartLink.classList.remove("pulse-ring"); }, 600);
    }
}

function openSideCart() {
    var overlay = document.getElementById("side-cart-overlay");
    var drawer  = document.getElementById("side-cart-drawer");
    if (overlay && drawer) {
        overlay.classList.add("active");
        drawer.classList.add("active");
    }
}

function closeSideCart() {
    var overlay = document.getElementById("side-cart-overlay");
    var drawer  = document.getElementById("side-cart-drawer");
    if (overlay && drawer) {
        overlay.classList.remove("active");
        drawer.classList.remove("active");
    }
}

function renderSideCart() {
    var cart = getCart();
    var list = document.getElementById("side-cart-list");
    var totals = calcCartTotals(cart);

    // Update side cart totals
    var subEl   = document.getElementById("side-cart-subtotal");
    var gstEl   = document.getElementById("side-cart-gst");
    var grandEl = document.getElementById("side-cart-grand");
    if (subEl)   subEl.innerHTML   = "&#8377;" + totals.subtotal.toFixed(2);
    if (gstEl)   gstEl.innerHTML   = "&#8377;" + totals.gst.toFixed(2);
    if (grandEl) grandEl.innerHTML = "&#8377;" + totals.grand.toFixed(2);

    if (!list) return;

    list.innerHTML = "";

    if (cart.length === 0) {
        list.innerHTML = "<div style='text-align:center; padding:50px 20px; color:var(--text-muted);'>" +
            "<i class='fa-solid fa-cart-shopping' style='font-size:40px; opacity:0.3; display:block; margin-bottom:14px;'></i>" +
            "Your cart is empty.</div>";
        return;
    }

    cart.forEach(function (item) {
        var itemTotal = item.price * item.qty;
        var imgSrc = getItemImgSrc(item.image);

        var el = document.createElement("div");
        el.className = "side-cart-item";
        el.innerHTML =
            "<img src='" + imgSrc + "' onerror=\"if(this.src.indexOf('logo.jpg')===-1)this.src='images/logo.jpg';\">" +
            "<div class='sci-info'>" +
                "<h4>" + item.name + "</h4>" +
                "<div style='font-size:11px; color:var(--text-muted); margin-bottom:6px;'>&#8377;" + item.price.toFixed(2) + " each</div>" +
                "<div class='sci-qty-price'>" +
                    "<div class='qty-control qty-sm'>" +
                        "<button onclick=\"changeQty('" + item.id + "', -1)\">&#8722;</button>" +
                        "<span>" + item.qty + "</span>" +
                        "<button onclick=\"changeQty('" + item.id + "', 1)\">+</button>" +
                    "</div>" +
                    "<span style='color:var(--saffron); font-weight:700;'>&#8377;" + itemTotal.toFixed(2) + "</span>" +
                "</div>" +
            "</div>" +
            "<button class='sci-remove' onclick=\"removeFromCart('" + item.id + "')\"><i class='fa-solid fa-trash'></i></button>";
        list.appendChild(el);
    });
}

function removeFromCart(id) {
    id = String(id);
    var cart = getCart().filter(function (item) { return item.id !== id; });
    saveCart(cart);
    renderSideCart();
    if (typeof renderCartPage === "function") { renderCartPage(); }
}

function changeQty(id, delta) {
    id = String(id);
    var cart = getCart();
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id === id) {
            cart[i].qty += delta;
            if (cart[i].qty <= 0) { cart.splice(i, 1); }
            break;
        }
    }
    saveCart(cart);
    renderSideCart();
    if (typeof renderCartPage === "function") { renderCartPage(); }
}

// Global event listener for Add to Cart buttons (using delegation so dynamic or late-loaded buttons work)
document.addEventListener("click", function (e) {
    var target = e.target;
    while (target && target !== document) {
        if (target.classList && target.classList.contains("add-cart-btn")) {
            e.preventDefault();
            addToCart(
                target.getAttribute("data-id"),
                target.getAttribute("data-name"),
                target.getAttribute("data-price"),
                target.getAttribute("data-image"),
                target
            );
            break;
        }
        target = target.parentNode;
    }
});

function initCart() {
    updateCartCount();
    renderSideCart();
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initCart);
} else {
    initCart();
}

