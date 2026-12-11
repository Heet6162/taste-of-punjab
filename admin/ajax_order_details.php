<?php
require_once '../config/db.php';
require_once 'admin-auth.php';

if (isset($_GET['id'])) {
    $order_id = (int) $_GET['id'];
    $details = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id = $order_id");
    
    if (mysqli_num_rows($details) > 0) {
        echo '<table style="width:100%; border-collapse:collapse;">';
        echo '<tr style="border-bottom:1px solid var(--glass-border); color:var(--gold); font-size:12px; text-transform:uppercase;">';
        echo '<th style="text-align:left; padding:8px 0;">Item</th>';
        echo '<th style="text-align:center; padding:8px 0;">Qty</th>';
        echo '<th style="text-align:right; padding:8px 0;">Subtotal</th>';
        echo '</tr>';
        
        while ($d = mysqli_fetch_assoc($details)) {
            echo '<tr style="border-bottom:1px solid rgba(255,255,255,0.05); font-size:13.5px; color:var(--text-primary);">';
            echo '<td style="padding:12px 0;">' . htmlspecialchars($d['food_name']) . '<br><small style="color:var(--text-muted);">&#8377;' . number_format($d['price'], 2) . ' each</small></td>';
            echo '<td style="padding:12px 0; text-align:center; font-weight:600;">' . $d['quantity'] . '</td>';
            echo '<td style="padding:12px 0; text-align:right; color:var(--gold); font-weight:600;">&#8377;' . number_format($d['subtotal'], 2) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p style="color:var(--text-muted);">No items found for this order.</p>';
    }
} else {
    echo 'Invalid request.';
}
?>
