<?php
require_once 'config/db.php';

// Check authentication
$user_id  = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$admin_id = isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : 0;

if (!$user_id && !$admin_id) {
    header("Location: login.php");
    exit;
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) {
    die("Invalid Order ID.");
}

// Fetch order
if ($admin_id) {
    $order_sql = "SELECT * FROM orders WHERE order_id = $order_id LIMIT 1";
} else {
    $order_sql = "SELECT * FROM orders WHERE order_id = $order_id AND user_id = $user_id LIMIT 1";
}
$order_res = mysqli_query($conn, $order_sql);

if (!$order_res || mysqli_num_rows($order_res) === 0) {
    die("Order not found or access denied.");
}
$order = mysqli_fetch_assoc($order_res);

// Fetch order items
$items_sql = "SELECT * FROM order_details WHERE order_id = $order_id";
$items_res = mysqli_query($conn, $items_sql);
$items = array();
while ($row = mysqli_fetch_assoc($items_res)) {
    $items[] = $row;
}

// Calculate breakdown
$subtotal = 0;
foreach ($items as $it) {
    $subtotal += floatval($it['subtotal']);
}
$delivery = $subtotal > 0 ? 20.00 : 0.00;
$gst      = $subtotal * 0.05;
$grand    = $subtotal + $delivery + $gst;

// Mask mobile number to show only last 4 digits
$mob_raw   = trim($order['mobile']);
$mob_last4 = (strlen($mob_raw) >= 4) ? 'XXXXXX' . substr($mob_raw, -4) : $mob_raw;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title></title>

<!-- Local Fonts & Icons (100% Offline Compatible) -->
<link rel="stylesheet" href="assets/css/fonts.css">
<link rel="stylesheet" href="assets/css/fontawesome.min.css">

<style>
@page {
    size: auto;
    margin: 0;
}

/* Base Reset */
*, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #0b1120;
    color: #1f2937;
    min-height: 100vh;
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Action Bar */
.receipt-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    align-items: center;
    margin-bottom: 24px;
}

.btn-receipt {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 28px;
    font-size: 13.5px;
    font-weight: 600;
    border-radius: 50px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.25s ease;
}

.btn-print {
    background: linear-gradient(135deg, #e5c158, #c4962a);
    color: #060b18;
    border: none;
    box-shadow: 0 4px 16px rgba(229, 193, 88, 0.3);
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(229, 193, 88, 0.4);
}

.btn-back {
    background: transparent;
    color: #e5c158;
    border: 1.5px solid #e5c158;
}

.btn-back:hover {
    background: #e5c158;
    color: #060b18;
}

/* Printable Paper Card */
.paper-receipt {
    width: 100%;
    max-width: 680px;
    background: #ffffff;
    border-radius: 14px;
    padding: 40px 44px;
    box-shadow: 0 12px 48px rgba(0, 0, 0, 0.5);
}

/* Header */
.pr-header {
    text-align: center;
}

.pr-logo {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #d4af37;
    margin-bottom: 10px;
}

.pr-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 2px;
}

.pr-sub {
    font-size: 13px;
    color: #4b5563;
    font-weight: 500;
}

.pr-contact {
    font-size: 11.5px;
    color: #6b7280;
    margin-top: 4px;
}

.pr-title-banner {
    display: inline-block;
    background: #fef3c7;
    color: #92400e;
    font-size: 13px;
    font-weight: 700;
    padding: 5px 18px;
    border-radius: 20px;
    border: 1px solid #fde68a;
    letter-spacing: .4px;
}

.pr-dashed {
    border-bottom: 2px dashed #e5e7eb;
    margin: 22px 0;
}

/* Info Grid */
.pr-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 24px;
}

.pr-info-col h4 {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    color: #b8860b;
    letter-spacing: .5px;
    margin-bottom: 8px;
    padding-bottom: 4px;
    border-bottom: 1px solid #e5e7eb;
}

.pr-info-col p {
    font-size: 13px;
    color: #374151;
    line-height: 1.6;
    margin-bottom: 4px;
}

.pr-status-tag {
    display: inline-block;
    background: #d1fae5;
    color: #065f46;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 9px;
    border-radius: 20px;
}

/* Table */
.pr-table-wrap {
    margin-bottom: 24px;
}

.pr-table {
    width: 100%;
    border-collapse: collapse;
}

.pr-table th {
    background: #f3f4f6;
    color: #111827;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 10px 12px;
    text-align: left;
    border-bottom: 2px solid #d1d5db;
}

.pr-table td {
    padding: 12px;
    font-size: 13px;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
}

/* Totals */
.pr-totals {
    max-width: 290px;
    margin-left: auto;
    font-size: 13.5px;
}

.pr-t-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    color: #4b5563;
}

.pr-t-grand {
    border-top: 2px solid #111827;
    margin-top: 8px;
    padding-top: 10px;
    font-weight: 700;
    font-size: 16px;
    color: #111827;
}

/* Footer */
.pr-footer {
    text-align: center;
}

.pr-thankyou {
    font-size: 14px;
    font-weight: 600;
    color: #111827;
}

.pr-note {
    font-size: 11.5px;
    color: #6b7280;
    margin-top: 4px;
}

/* Print Specific Overrides */
@media print {
    .no-print {
        display: none !important;
    }
    html, body {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        min-height: auto !important;
    }
    .paper-receipt {
        box-shadow: none !important;
        border: none !important;
        max-width: 800px !important;
        padding: 20mm !important; /* Adds beautiful padding inside the paper */
        margin: 0 auto !important;
        border-radius: 0 !important;
    }
}
</style>
</head>
<body>

<!-- Action Buttons -->
<div class="no-print receipt-actions">
    <a href="<?php echo $admin_id ? 'admin/manage_orders.php' : 'dashboard.php'; ?>" class="btn-receipt btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to Orders
    </a>
    <button onclick="window.print()" class="btn-receipt btn-print">
        <i class="fa-solid fa-download"></i> Download / Print Receipt
    </button>
</div>

<!-- Receipt Card -->
<div class="paper-receipt">
    <!-- Header -->
    <div class="pr-header">
        <img src="assets/images/logo.jpg" alt="Logo" class="pr-logo">
        <h2>The Taste of Punjab</h2>
        <p class="pr-sub">Authentic Royal Punjabi Cuisine & Dining</p>
        <p class="pr-contact">123 Royal Street, Model Town, Ludhiana, Punjab | Ph: +91 12345 67890</p>
        <div style="margin-top:10px;">
            <span class="pr-title-banner">Order Receipt #<?php echo $order['order_id']; ?> | The Taste of Punjab</span>
        </div>
        <div class="pr-dashed"></div>
    </div>

    <!-- Info Grid -->
    <div class="pr-info-grid">
        <div class="pr-info-col">
            <h4>Order Information</h4>
            <p><strong>Order ID:</strong> #<?php echo $order['order_id']; ?></p>
            <p><strong>Date & Time:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
            <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
            <p><strong>Status:</strong> <span class="pr-status-tag"><?php echo htmlspecialchars($order['order_status']); ?></span></p>
        </div>
        <div class="pr-info-col">
            <h4>Customer Details</h4>
            <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
            <p><strong>Mobile:</strong> <?php echo htmlspecialchars($mob_last4); ?></p>
            <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        </div>
    </div>

    <!-- Table -->
    <div class="pr-table-wrap">
        <table class="pr-table">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Item Description</th>
                    <th style="text-align:right;">Price</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $sr = 1; foreach ($items as $item): ?>
                <tr>
                    <td><?php echo $sr++; ?></td>
                    <td style="font-weight:600; color:#111827;"><?php echo htmlspecialchars($item['food_name']); ?></td>
                    <td style="text-align:right;">&#8377;<?php echo number_format($item['price'], 2); ?></td>
                    <td style="text-align:center;"><?php echo $item['quantity']; ?></td>
                    <td style="text-align:right; font-weight:600;">&#8377;<?php echo number_format($item['subtotal'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div class="pr-totals">
        <div class="pr-t-row">
            <span>Subtotal:</span>
            <span>&#8377;<?php echo number_format($subtotal, 2); ?></span>
        </div>
        <div class="pr-t-row">
            <span>Delivery Fee:</span>
            <span>&#8377;<?php echo number_format($delivery, 2); ?></span>
        </div>
        <div class="pr-t-row">
            <span>GST (5%):</span>
            <span>&#8377;<?php echo number_format($gst, 2); ?></span>
        </div>
        <div class="pr-t-row pr-t-grand">
            <span>Grand Total:</span>
            <span>&#8377;<?php echo number_format($order['total_amount'], 2); ?></span>
        </div>
    </div>

    <!-- Footer -->
    <div class="pr-footer">
        <div class="pr-dashed"></div>
        <p class="pr-thankyou">Thank you for dining with The Taste of Punjab!</p>
        <p class="pr-note">This is a computer-generated tax invoice and receipt.</p>
    </div>
</div>

<script>
window.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () { window.print(); }, 400);
});
</script>
</body>
</html>
