<?php
require_once 'config/db.php';
$page_title   = "Checkout";
$current_page = "checkout";
$base_path    = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

$user_id     = (int) $_SESSION['user_id'];
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id LIMIT 1");
$user        = mysqli_fetch_assoc($user_result);

$error_msg   = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name      = clean_input($conn, $_POST['full_name']);
    $mobile         = clean_input($conn, $_POST['mobile']);
    $address        = clean_input($conn, $_POST['address']);
    $payment_method = clean_input($conn, $_POST['payment_method']);
    $cart_data      = isset($_POST['cart_data']) ? $_POST['cart_data'] : '[]';
    $cart_items     = json_decode($cart_data, true);

    // Save address to user profile if different
    if (!empty($address) && $address !== $user['address']) {
        mysqli_query($conn, "UPDATE users SET address = '$address' WHERE user_id = $user_id");
    }

    if (!$cart_items || count($cart_items) === 0) {
        $error_msg = "Your cart is empty. Please add items before checking out.";
    } elseif ($full_name === '' || $mobile === '' || $address === '' || $payment_method === '') {
        $error_msg = "Please fill in all delivery and payment details.";
    } else {
        $subtotal = 0;
        $valid_items = array();
        foreach ($cart_items as $item) {
            // Skip / guard against malformed cart entries instead of letting them throw notices
            if (!isset($item['id'], $item['name'], $item['price'], $item['qty'])) { continue; }
            if (!is_numeric($item['price']) || !is_numeric($item['qty']) || intval($item['qty']) < 1) { continue; }
            $valid_items[] = $item;
            $subtotal += floatval($item['price']) * intval($item['qty']);
        }

        if (count($valid_items) === 0) {
            $error_msg = "We couldn't read your cart items. Please refresh the page and try again.";
        } else {
            $delivery     = $subtotal > 0 ? 20 : 0;
            $gst          = $subtotal * 0.05;
            $total_amount = $subtotal + $delivery + $gst;

            $sql = "INSERT INTO orders (user_id, full_name, mobile, address, payment_method, total_amount, order_status, created_at)
                    VALUES ($user_id, '$full_name', '$mobile', '$address', '$payment_method', $total_amount, 'Pending', NOW())";

            if (mysqli_query($conn, $sql)) {
                $order_id      = mysqli_insert_id($conn);
                $details_ok    = true;
                foreach ($valid_items as $item) {
                    $food_id   = (int) $item['id'];
                    $food_name = clean_input($conn, $item['name']);
                    $price     = floatval($item['price']);
                    $qty       = intval($item['qty']);
                    $sub       = $price * $qty;
                    $detail_sql = "INSERT INTO order_details (order_id, food_id, food_name, price, quantity, subtotal)
                                   VALUES ($order_id, $food_id, '$food_name', $price, $qty, $sub)";
                    if (!mysqli_query($conn, $detail_sql)) {
                        $details_ok = false;
                    }
                }

                if ($details_ok) {
                    echo "<script>localStorage.removeItem('top_cart');</script>";
                    $placed_order_id = $order_id;
                    $success_msg = "Order placed successfully!";
                } else {
                    // Roll back the order so we don't leave a broken/incomplete order behind
                    mysqli_query($conn, "DELETE FROM order_details WHERE order_id = $order_id");
                    mysqli_query($conn, "DELETE FROM orders WHERE order_id = $order_id");
                    $error_msg = "Something went wrong while saving your order items. Please try again.";
                }
            } else {
                $error_msg = "Something went wrong while placing your order. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section" style="padding-top:130px;">
    <div class="section-title reveal">
        <span class="tag">Almost There</span>
        <h2>Checkout</h2>
        <div class="divider"></div>
    </div>

    <?php if ($success_msg): ?>
        <div class="form-wrap reveal" style="text-align:center; max-width:600px; margin:0 auto; padding:50px 40px;">
            <div style="font-size:56px; margin-bottom:20px; color:var(--green);">&#10004;</div>
            <h3 style="color:var(--gold); margin-bottom:12px;">Order Placed Successfully!</h3>
            <p style="color:var(--text-muted); font-size:14.5px; margin-bottom:24px;">
                Your Order ID is <strong style="color:var(--gold);">#<?php echo $placed_order_id; ?></strong>. We're preparing your delicious meal right away!
            </p>
            <div style="display:flex; gap:14px; justify-content:center; align-items:center; flex-wrap:wrap; margin-top:24px;">
                <a href="receipt.php?id=<?php echo $placed_order_id; ?>" target="_blank" class="btn btn-primary btn-ripple" style="padding:14px 30px; font-size:14px;">
                    &#8659; &nbsp;Download Your Receipt
                </a>
                <a href="dashboard.php" class="btn btn-outline btn-ripple" style="padding:14px 24px; font-size:14px;">
                    &#128203; &nbsp;View My Orders
                </a>
                <a href="menu.php" class="btn btn-outline btn-ripple" style="padding:14px 24px; font-size:14px;">
                    &#8594; &nbsp;Order More
                </a>
            </div>
        </div>
    <?php else: ?>
    <div class="checkout-wrap reveal">
        <!-- Left: Order Summary -->
        <div class="checkout-summary-panel">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h3>&#9776; &nbsp;Order Summary</h3>
                <a href="cart.php" style="font-size:12.5px; color:var(--gold);">&#9998; Edit Cart</a>
            </div>
            <div id="checkout-items-list" style="margin:20px 0;"></div>
            <div class="checkout-totals">
                <div class="sum-row"><span>Subtotal</span><span id="co-subtotal">&#8377;0.00</span></div>
                <div class="sum-row"><span>Delivery</span><span id="co-delivery" style="color:var(--saffron);">&#8377;20.00</span></div>
                <div class="sum-row"><span>GST (5%)</span><span id="co-gst">&#8377;0.00</span></div>
                <div class="sum-row total-row"><span>Grand Total</span><span id="co-grand" style="color:var(--gold);">&#8377;0.00</span></div>
            </div>
        </div>

        <!-- Right: Delivery & Payment Form -->
        <div class="checkout-form-panel">
            <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>

            <form method="POST" action="checkout.php" onsubmit="return prepareCheckout();">
                <input type="hidden" name="cart_data" id="cart-data">

                <!-- Billing Details -->
                <div class="checkout-section-header">
                    &#xf007; Billing Details
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="tel" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" pattern="[0-9]{10}" maxlength="10" required>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="checkout-section-header">
                    &#128205; Delivery Address
                </div>
                <div class="form-group">
                    <textarea name="address" rows="3" placeholder="Enter your full delivery address..." required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    <small style="color:var(--text-muted); font-size:11.5px; margin-top:6px; display:block;">
                        &#9432; If you change the address, it will automatically update in your profile.
                    </small>
                </div>

                <!-- Payment Method -->
                <div class="checkout-section-header">
                    &#xf09d; Payment Method
                </div>
                <div class="payment-options">
                    <label class="payment-card">
                        <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                        <div class="payment-card-inner">
                            <span style="font-family:'FontAwesome'; font-size:24px; color:var(--green);">&#xf0d6;</span>
                            <span>Cash on Delivery</span>
                        </div>
                    </label>
                    <label class="payment-card">
                        <input type="radio" name="payment_method" value="UPI">
                        <div class="payment-card-inner">
                            <span style="font-family:'FontAwesome'; font-size:24px; color:#5f5fff;">&#xf10b;</span>
                            <span>UPI / GPay</span>
                        </div>
                    </label>
                    <label class="payment-card">
                        <input type="radio" name="payment_method" value="Card">
                        <div class="payment-card-inner">
                            <span style="font-family:'FontAwesome'; font-size:24px; color:var(--gold);">&#xf09d;</span>
                            <span>Debit / Credit Card</span>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-ripple form-full" style="margin-top:28px; font-size:16px; padding:16px;">
                    &#10004; &nbsp;Place Order
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</section>

<script>
function prepareCheckout() {
    var cart = getCart();
    if (cart.length === 0) {
        alert("Your cart is empty! Please add items first.");
        return false;
    }
    document.getElementById("cart-data").value = JSON.stringify(cart);
    return true;
}

function renderCheckoutSummary() {
    var cart     = getCart();
    var listEl   = document.getElementById("checkout-items-list");
    if (!listEl) return;

    if (cart.length === 0) {
        listEl.innerHTML = "<p style='color:var(--text-muted); text-align:center; padding:20px 0;'>No items in cart. <a href='menu.php' style='color:var(--gold);'>Add items</a></p>";
        return;
    }

    var html = "";
    var subtotal = 0;
    cart.forEach(function (item) {
        var isub = item.price * item.qty;
        subtotal += isub;
        html += "<div style='display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid var(--glass-border);'>" +
                    "<div><strong>" + item.name + "</strong><small style='display:block; color:var(--text-muted);'>&times;" + item.qty + " @ &#8377;" + item.price.toFixed(2) + "</small></div>" +
                    "<strong style='color:var(--saffron);'>&#8377;" + isub.toFixed(2) + "</strong>" +
                "</div>";
    });
    listEl.innerHTML = html;

    var delivery = subtotal > 0 ? 20 : 0;
    var gst      = subtotal * 0.05;
    var grand    = subtotal + delivery + gst;

    var coSub  = document.getElementById("co-subtotal");
    var coDel  = document.getElementById("co-delivery");
    var coGst  = document.getElementById("co-gst");
    var coGr   = document.getElementById("co-grand");
    if (coSub) coSub.innerHTML = "&#8377;" + subtotal.toFixed(2);
    if (coDel) coDel.innerHTML = "&#8377;" + delivery.toFixed(2);
    if (coGst) coGst.innerHTML = "&#8377;" + gst.toFixed(2);
    if (coGr)  coGr.innerHTML  = "&#8377;" + grand.toFixed(2);
}

// Payment card selection highlight
document.addEventListener("DOMContentLoaded", function () {
    renderCheckoutSummary();

    var payCards = document.querySelectorAll(".payment-card input[type=radio]");
    for (var i = 0; i < payCards.length; i++) {
        (function(radio) {
            radio.addEventListener("change", function () {
                var allCards = document.querySelectorAll(".payment-card");
                for (var j = 0; j < allCards.length; j++) {
                    allCards[j].classList.remove("selected");
                }
                if (this.checked) {
                    this.parentElement.classList.add("selected");
                }
            });
        })(payCards[i]);
        // Set initial state
        if (payCards[i].checked) {
            payCards[i].parentElement.classList.add("selected");
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
