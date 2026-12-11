<?php
require_once 'config/db.php';
$page_title   = "Your Cart";
$current_page = "cart";
$base_path    = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section" style="padding-top: 130px;">
    <div class="section-title reveal">
        <span class="tag">Review Your Order</span>
        <h2>Shopping Cart</h2>
        <div class="divider"></div>
    </div>

    <!-- Empty State -->
    <div id="cart-empty" style="display:none; text-align:center; padding:80px 0;">
        <div style="font-size:60px; color:var(--gold); opacity:0.5; margin-bottom:20px;">&#xf07a;</div>
        <h3 style="margin-bottom:14px;">Your cart is empty</h3>
        <p style="color:var(--text-muted); margin-bottom:28px;">Looks like you haven't added any dishes yet.</p>
        <a href="menu.php" class="btn btn-primary btn-ripple">&#128260; &nbsp;Explore Menu</a>
    </div>

    <!-- Cart Layout -->
    <div id="cart-content" class="cart-layout reveal">
        <!-- Cart Table -->
        <div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                <h3 style="color:var(--gold);">Cart Items</h3>
                <button onclick="clearCart()" class="btn btn-sm" style="border-color:#e05656; color:#e05656; background:transparent;">
                    &#128465; Clear Cart
                </button>
            </div>
            <div style="overflow-x:auto;">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody id="cart-body">
                        <tr><td colspan="5" style="text-align:center; padding:40px; color:var(--text-muted);">
                            Loading...
                        </td></tr>
                    </tbody>
                </table>
            </div>
            <div style="margin-top:18px;">
                <a href="menu.php" style="color:var(--gold); font-size:13.5px;">
                    &#8592; &nbsp;Continue Shopping
                </a>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="cart-summary">
            <h3>Order Summary</h3>
            <div class="summary-row"><span>Subtotal</span><span id="cart-subtotal">&#8377;0.00</span></div>
            <div class="summary-row"><span>Delivery Charge</span><span id="cart-delivery" style="color:var(--saffron);">&#8377;20.00</span></div>
            <div class="summary-row"><span>GST (5%)</span><span id="cart-gst">&#8377;0.00</span></div>
            <div class="summary-row total"><span>Grand Total</span><span id="cart-grand-total">&#8377;0.00</span></div>
            <a href="checkout.php" class="btn btn-primary btn-ripple" style="display:block; text-align:center; margin-top:22px;">
                Proceed to Checkout &nbsp;&#8594;
            </a>
            <a href="menu.php" class="btn btn-outline btn-ripple" style="display:block; text-align:center; margin-top:12px;">
                &#8592; &nbsp;Add More Items
            </a>
        </div>
    </div>
</section>

<script>
function renderCartPage() {
    var tbody    = document.getElementById("cart-body");
    var emptyBox = document.getElementById("cart-empty");
    var cartBox  = document.getElementById("cart-content");
    if (!tbody) return;

    var cart = getCart();
    tbody.innerHTML = "";

    if (cart.length === 0) {
        if (emptyBox) emptyBox.style.display = "block";
        if (cartBox)  cartBox.style.display  = "none";
        return;
    }
    if (emptyBox) emptyBox.style.display = "none";
    if (cartBox)  cartBox.style.display  = "grid";

    var subtotal = 0;
    cart.forEach(function (item) {
        var itemSub = item.price * item.qty;
        subtotal += itemSub;
        var filename = (item.image || "").split('/').pop().split('\\').pop();
        var imgSrc = (filename && filename !== "logo.jpg" && filename !== "logo.png") ? "images/" + filename : "images/logo.jpg";
        var row = document.createElement("tr");
        row.innerHTML =
            "<td><div style='display:flex;align-items:center;gap:14px;'>" +
                "<img src='" + imgSrc + "' class='cart-item-img'" +
                     " onerror=\"if(this.src.indexOf('logo.jpg')===-1)this.src='images/logo.jpg';\">" +
                "<span style='font-weight:600;'>" + item.name + "</span>" +
            "</div></td>" +
            "<td>&#8377;" + item.price.toFixed(2) + "</td>" +
            "<td><div class='qty-control'>" +
                "<button onclick=\"changeQty('" + item.id + "', -1)\">&#8722;</button>" +
                "<span>" + item.qty + "</span>" +
                "<button onclick=\"changeQty('" + item.id + "', 1)\">+</button>" +
            "</div></td>" +
            "<td style='color:var(--saffron); font-weight:700;'>&#8377;" + itemSub.toFixed(2) + "</td>" +
            "<td><button class='action-btn action-delete' onclick=\"removeFromCart('" + item.id + "')\">&#10006;</button></td>";
        tbody.appendChild(row);
    });

    var delivery = subtotal > 0 ? 20 : 0;
    var gst      = subtotal * 0.05;
    var grand    = subtotal + delivery + gst;

    document.getElementById("cart-subtotal").innerHTML    = "&#8377;" + subtotal.toFixed(2);
    document.getElementById("cart-delivery").innerHTML    = "&#8377;" + delivery.toFixed(2);
    document.getElementById("cart-gst").innerHTML         = "&#8377;" + gst.toFixed(2);
    document.getElementById("cart-grand-total").innerHTML = "&#8377;" + grand.toFixed(2);

    var hidden = document.getElementById("cart-data");
    if (hidden) hidden.value = JSON.stringify(cart);
}

function clearCart() {
    if (confirm("Clear all items from cart?")) {
        localStorage.removeItem("top_cart");
        renderCartPage();
        updateCartCount();
    }
}

document.addEventListener("DOMContentLoaded", function () {
    updateCartCount();
    renderCartPage();
});
</script>

<?php include 'includes/footer.php'; ?>
