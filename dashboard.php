<?php
require_once 'config/db.php';
$page_title = "My Dashboard";
$current_page = "dashboard";
$base_path = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($user_result);

$msg_success = "";
$msg_error = "";

// ---- Change Password ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_pw = $_POST['current_password'];
    $new_pw = $_POST['new_password'];
    $confirm_new = $_POST['confirm_new_password'];
    $pwd_valid = strlen($new_pw) >= 8
        && preg_match('/[A-Z]/', $new_pw)
        && preg_match('/[a-z]/', $new_pw)
        && preg_match('/[0-9]/', $new_pw)
        && preg_match('/[!@#$%^&*(),.?":{}|<>_\-\[\];\'`~+=]/', $new_pw);

    if ($current_pw !== $user['password']) {
        $msg_error = "Current password is incorrect.";
    } elseif (!$pwd_valid) {
        $msg_error = "New password does not meet strength requirements.";
    } elseif ($new_pw !== $confirm_new) {
        $msg_error = "New passwords do not match.";
    } else {
        $new_pw_clean = clean_input($conn, $new_pw);
        mysqli_query($conn, "UPDATE users SET password = '$new_pw_clean' WHERE user_id = $user_id");
        $msg_success = "Password updated successfully!";
    }
}

// ---- Update Profile ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fname = clean_input($conn, $_POST['full_name']);
    $mobile = clean_input($conn, $_POST['mobile']);
    $address = clean_input($conn, $_POST['address']);

    // Profile photo upload
    $photo = isset($user['profile_photo']) ? $user['profile_photo'] : 'default-avatar.png';
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $allowed = array('jpg','jpeg','png','webp');
        $ext = strtolower(pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $photo = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $upload_dir = 'uploads/avatars/';
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
            move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_dir . $photo);
        }
    }

    // Check if profile_photo column exists
    $has_photo_col = false;
    $cols = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'profile_photo'");
    if ($cols && mysqli_num_rows($cols) > 0) { $has_photo_col = true; }

    if ($has_photo_col) {
        mysqli_query($conn, "UPDATE users SET full_name='$fname', mobile='$mobile', address='$address', profile_photo='$photo' WHERE user_id=$user_id");
    } else {
        mysqli_query($conn, "UPDATE users SET full_name='$fname', mobile='$mobile', address='$address' WHERE user_id=$user_id");
    }
    $_SESSION['user_name'] = $fname;
    $msg_success = "Profile updated successfully!";
    // Refresh user data
    $user_result = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id LIMIT 1");
    $user = mysqli_fetch_assoc($user_result);
}

// ---- Leave Review ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $dish = clean_input($conn, $_POST['dish_name']);
    $rating = (int) $_POST['rating'];
    $comment = clean_input($conn, $_POST['comments']);
    if ($rating >= 1 && $rating <= 5) {
        mysqli_query($conn, "INSERT INTO feedback (user_id, full_name, dish_name, rating, comments, status, created_at)
            VALUES ($user_id, '" . clean_input($conn, $user['full_name']) . "', '$dish', $rating, '$comment', 'Approved', NOW())");
        $msg_success = "Thank you for your review!";
    }
}

// Fetch orders
$orders_result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
$total_orders = mysqli_num_rows($orders_result);

// Pending orders
$pending_count = 0;
$pending_q = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM orders WHERE user_id = $user_id AND order_status = 'Pending'");
if ($pending_q) { $pending_count = mysqli_fetch_assoc($pending_q)['cnt']; }

// Fetch reservations
$reservations_result = mysqli_query($conn,
    "SELECT * FROM reservations WHERE email = '" . mysqli_real_escape_string($conn, $user['email']) . "' ORDER BY created_at DESC");

// Profile photo path
$avatar_col = false;
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'profile_photo'");
if ($col_check && mysqli_num_rows($col_check) > 0) { $avatar_col = true; }
$avatar = ($avatar_col && !empty($user['profile_photo'])) ? 'images/' . $user['profile_photo'] : '';
$avatar_display = ($avatar && file_exists($avatar))
    ? $avatar
    : get_offline_avatar($user['full_name']);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section" style="padding-top:140px;">
    <?php if ($msg_success): ?><div class="alert alert-success" style="max-width:900px;margin:0 auto 24px;"><?php echo $msg_success; ?></div><?php endif; ?>
    <?php if ($msg_error):   ?><div class="alert alert-error"   style="max-width:900px;margin:0 auto 24px;"><?php echo $msg_error; ?></div><?php endif; ?>

    <div class="dash-layout">
        <!-- ===== Sidebar ===== -->
        <div class="dash-sidebar reveal">
            <img src="<?php echo $avatar_display; ?>" alt="Profile" class="avatar" id="avatar-preview">
            <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
            <nav class="dash-nav">
                <a href="#" data-tab="tab-overview"     class="active"><i class="fa-solid fa-gauge-high"></i> Overview</a>
                <a href="#" data-tab="tab-profile"     ><i class="fa-solid fa-user-pen"></i> Edit Profile</a>
                <a href="#" data-tab="tab-orders"      ><i class="fa-solid fa-receipt"></i> My Orders</a>
                <a href="#" data-tab="tab-reservations"><i class="fa-solid fa-calendar-check"></i> Reservations</a>
                <a href="#" data-tab="tab-review"      ><i class="fa-solid fa-star"></i> Leave Review</a>
                <a href="#" data-tab="tab-password"    ><i class="fa-solid fa-lock"></i> Change Password</a>
                <a href="logout.php" style="color:#e05656; margin-top:14px;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </nav>
        </div>

        <!-- ===== Main Content ===== -->
        <div class="dash-main">

            <!-- TAB: Overview -->
            <div id="tab-overview" class="dash-tab active">
                <h2 style="color:var(--white); margin-bottom:26px;">Welcome back, <span style="color:var(--gold);"><?php echo htmlspecialchars($user['full_name']); ?></span></h2>
                <div class="dash-cards">
                    <div class="dash-card reveal">
                        <div class="dc-icon"><i class="fa-solid fa-receipt"></i></div>
                        <h3><?php echo $total_orders; ?></h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="dash-card reveal">
                        <div class="dc-icon"><i class="fa-solid fa-clock"></i></div>
                        <h3><?php echo $pending_count; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                    <div class="dash-card reveal">
                        <div class="dc-icon"><i class="fa-solid fa-calendar-check"></i></div>
                        <h3><?php echo mysqli_num_rows($reservations_result); ?></h3>
                        <p>Reservations</p>
                    </div>
                    <div class="dash-card reveal">
                        <div class="dc-icon"><i class="fa-solid fa-calendar-day"></i></div>
                        <h3><?php echo date("d M", strtotime($user['created_at'])); ?></h3>
                        <p>Member Since <?php echo date("Y", strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
                <!-- Quick Actions -->
                <h3 style="color:var(--gold); margin-bottom:18px;">Quick Actions</h3>
                <div style="display:flex; gap:14px; flex-wrap:wrap; margin-bottom:36px;">
                    <a href="menu.php"         class="btn btn-primary btn-ripple"><i class="fa-solid fa-utensils"></i> &nbsp;Order Food</a>
                    <a href="reservation.php"  class="btn btn-outline  btn-ripple"><i class="fa-solid fa-calendar-check"></i> &nbsp;Reserve Table</a>
                    <a href="#" data-tab="tab-orders" class="btn btn-outline btn-ripple"><i class="fa-solid fa-receipt"></i> &nbsp;My Orders</a>
                </div>

                <!-- Profile Information -->
                <h3 style="color:var(--gold); margin-bottom:18px;">Profile Information</h3>
                <div class="form-wrap wide" style="padding:26px 30px;">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <div style="color:var(--text-primary); font-size:14.5px; font-weight:600;"><?php echo htmlspecialchars($user['full_name']); ?></div>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <div style="color:var(--text-primary); font-size:14.5px;"><?php echo htmlspecialchars($user['email']); ?></div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <div style="color:var(--text-primary); font-size:14.5px;"><?php echo $user['mobile'] ? htmlspecialchars($user['mobile']) : '—'; ?></div>
                        </div>
                        <div class="form-group">
                            <label>Member Since</label>
                            <div style="color:var(--text-primary); font-size:14.5px;"><?php echo date("d M Y", strtotime($user['created_at'])); ?></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <div style="color:var(--text-primary); font-size:14.5px;"><?php echo $user['address'] ? nl2br(htmlspecialchars($user['address'])) : '—'; ?></div>
                    </div>
                    <a href="dashboard.php#tab-profile" id="profile-info-edit-link" class="btn btn-outline btn-ripple" style="margin-top:6px;">
                        <i class="fa-solid fa-user-pen"></i> &nbsp;Edit Profile
                    </a>
                </div>
            </div>

            <!-- TAB: Edit Profile -->
            <div id="tab-profile" class="dash-tab">
                <h2 style="color:var(--white); margin-bottom:24px;">Edit Profile</h2>
                <div class="form-wrap wide">
                    <form method="POST" enctype="multipart/form-data">
                        <!-- Photo -->
                        <div class="form-group" style="text-align:center; margin-bottom:28px;">
                            <img src="<?php echo $avatar_display; ?>" alt="Avatar" class="avatar-preview" id="avatar-preview-edit">
                            <label for="profile_photo_input" class="file-label" style="margin-top:12px;">
                                <i class="fa-solid fa-camera"></i> Change Photo
                            </label>
                            <input type="file" name="profile_photo" id="profile_photo_input" accept="image/*" style="display:none;">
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
                        <div class="form-group">
                            <label>Email (cannot be changed)</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="opacity:0.5;">
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary btn-ripple">Save Changes</button>
                    </form>
                </div>
            </div>

            <!-- TAB: Orders -->
            <div id="tab-orders" class="dash-tab">
                <h2 style="color:var(--white); margin-bottom:24px;">Order History</h2>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr><th>Order ID</th><th>Date</th><th>Payment</th><th>Total</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($orders_result, 0);
                            if ($total_orders > 0):
                                while ($order = mysqli_fetch_assoc($orders_result)):
                            ?>
                            <tr>
                                <td><strong style="color:var(--gold);">#<?php echo $order['order_id']; ?></strong></td>
                                <td><?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                                <td style="color:var(--gold); font-weight:700;">&#8377;<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><span class="status-badge status-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span></td>
                                <td>
                                    <a href="receipt.php?id=<?php echo $order['order_id']; ?>" target="_blank" class="action-btn action-edit"><i class="fa-solid fa-print"></i> Receipt</a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:40px; color:var(--text-muted);">No orders yet. <a href="menu.php" style="color:var(--gold);">Start ordering!</a></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB: Reservations -->
            <div id="tab-reservations" class="dash-tab">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
                    <h2 style="color:var(--white);">My Reservations</h2>
                    <a href="reservation.php" class="btn btn-primary btn-ripple"><i class="fa-solid fa-calendar-plus"></i> &nbsp;Reserve New Table</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr><th>Date</th><th>Time</th><th>Guests</th><th>Special Request</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($reservations_result, 0);
                            if (mysqli_num_rows($reservations_result) > 0):
                                while ($res = mysqli_fetch_assoc($reservations_result)):
                            ?>
                            <tr>
                                <td><?php echo date("d M Y", strtotime($res['reservation_date'])); ?></td>
                                <td><?php echo date("h:i A", strtotime($res['reservation_time'])); ?></td>
                                <td><?php echo $res['guests']; ?> guests</td>
                                <td><?php echo $res['special_request'] ? htmlspecialchars($res['special_request']) : '—'; ?></td>
                                <td><span class="status-badge status-<?php echo strtolower($res['status']); ?>"><?php echo $res['status']; ?></span></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" style="text-align:center; padding:50px; color:var(--text-muted);">
                                <i class="fa-solid fa-calendar-xmark" style="font-size:36px; color:var(--gold); opacity:0.3; display:block; margin-bottom:14px;"></i>
                                No reservations yet. <a href="reservation.php" style="color:var(--gold);">Book your first table!</a>
                            </td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB: Leave Review -->
            <div id="tab-review" class="dash-tab">
                <h2 style="color:var(--white); margin-bottom:24px;">Leave a Review</h2>
                <div class="form-wrap wide">
                    <form method="POST">
                        <div class="form-group">
                            <label>Dish Name</label>
                            <input type="text" name="dish_name" placeholder="e.g. Dal Makhani, Paneer Butter Masala">
                        </div>
                        <div class="form-group">
                            <label>Your Rating</label>
                            <div class="star-rating">
                                <input type="radio" name="rating" id="star5" value="5"><label for="star5">&#9733;</label>
                                <input type="radio" name="rating" id="star4" value="4"><label for="star4">&#9733;</label>
                                <input type="radio" name="rating" id="star3" value="3" checked><label for="star3">&#9733;</label>
                                <input type="radio" name="rating" id="star2" value="2"><label for="star2">&#9733;</label>
                                <input type="radio" name="rating" id="star1" value="1"><label for="star1">&#9733;</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Your Comments</label>
                            <textarea name="comments" placeholder="Share your dining experience..."></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary btn-ripple">Submit Review</button>
                    </form>
                </div>
            </div>

            <!-- TAB: Change Password -->
            <div id="tab-password" class="dash-tab">
                <h2 style="color:var(--white); margin-bottom:24px;">Change Password</h2>
                <div class="form-wrap wide">
                    <form method="POST">
                        <div class="form-group">
                            <label>Current Password</label>
                            <div class="pwd-input-wrap">
                                <input type="password" name="current_password" id="dash_curr_pw" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                                <button type="button" class="pwd-toggle-btn" data-target="dash_curr_pw" title="Toggle Password Visibility">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>New Password</label>
                                <div class="pwd-input-wrap">
                                    <input type="password" name="new_password" id="dash_new_pw" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                                    <button type="button" class="pwd-toggle-btn" data-target="dash_new_pw" title="Toggle Password Visibility">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <div class="pwd-input-wrap">
                                    <input type="password" name="confirm_new_password" id="dash_conf_pw" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                                    <button type="button" class="pwd-toggle-btn" data-target="dash_conf_pw" title="Toggle Password Visibility">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info" style="font-size:13px;">
                            Password must be 8+ characters with uppercase, lowercase, number and special character.
                        </div>
                        <button type="submit" name="change_password" class="btn btn-primary btn-ripple">Update Password</button>
                    </form>
                </div>
            </div>

        </div><!-- /dash-main -->
    </div><!-- /dash-layout -->
</section>

<script>
// Override avatar preview to use the edit tab's preview element
document.addEventListener("DOMContentLoaded", function () {
    var photoInput   = document.getElementById("profile_photo_input");
    var photoPreview = document.getElementById("avatar-preview-edit");
    if (photoInput && photoPreview) {
        photoInput.addEventListener("change", function () {
            var file = photoInput.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) { photoPreview.src = e.target.result; };
                reader.readAsDataURL(file);
            }
        });
    }

    // Handle tab from URL hash
    function switchDashTab(tabId) {
        var dashTabs   = document.querySelectorAll(".dash-nav a[data-tab]");
        var dashPanels = document.querySelectorAll(".dash-tab");
        for (var i = 0; i < dashTabs.length; i++) { dashTabs[i].classList.remove("active"); }
        for (var j = 0; j < dashPanels.length; j++) { dashPanels[j].classList.remove("active"); }
        var activeTab = document.querySelector("[data-tab='" + tabId + "']");
        var activePanel = document.getElementById(tabId);
        if (activeTab)   activeTab.classList.add("active");
        if (activePanel) activePanel.classList.add("active");
    }

    var validTabs = ["tab-overview","tab-profile","tab-orders","tab-reservations","tab-review","tab-password"];
    var hash = window.location.hash ? window.location.hash.slice(1) : "";
    if (hash && validTabs.indexOf(hash) !== -1) { switchDashTab(hash); }

    var profileInfoEditLink = document.getElementById("profile-info-edit-link");
    if (profileInfoEditLink) {
        profileInfoEditLink.addEventListener("click", function (e) {
            e.preventDefault();
            switchDashTab("tab-profile");
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
