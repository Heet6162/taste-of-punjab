<?php
require_once 'config/db.php';
$page_title = "Reservation";
$current_page = "reservation";
$base_path = "";

// Require login to make a reservation
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=reservation.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($user_result);

$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($conn, $_POST['customer_name']);
    $mobile = clean_input($conn, $_POST['mobile']);
    $email = clean_input($conn, $_POST['email']);
    $date = clean_input($conn, $_POST['reservation_date']);
    $time = clean_input($conn, $_POST['reservation_time']);
    $guests = (int) $_POST['guests'];
    $request = clean_input($conn, $_POST['special_request']);

    if ($name == '' || $mobile == '' || $email == '' || $date == '' || $time == '' || $guests < 1) {
        $error_msg = "Please fill all required fields correctly.";
    } else {
        $sql = "INSERT INTO reservations (customer_name, mobile, email, reservation_date, reservation_time, guests, special_request, status, created_at)
                VALUES ('$name', '$mobile', '$email', '$date', '$time', $guests, '$request', 'Pending', NOW())";
        if (mysqli_query($conn, $sql)) {
            $success_msg = "&#10003; Your table has been reserved successfully! We will contact you shortly to confirm. You can view your reservations in your profile.";
        } else {
            $error_msg = "Something went wrong. Please try again.";
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="auth-wrap" style="min-height: auto; padding-top: 120px;">
    <div class="form-wrap reveal" style="max-width:580px;">
        <div class="section-title" style="margin-bottom:30px;">
            <span class="tag"><i class="fa-solid fa-utensils"></i> Reserve a Table</span>
            <h2>Book Your Royal Table</h2>
            <div class="divider"></div>
        </div>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <div style="text-align:center; margin-top:20px; display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
                <a href="reservation.php" class="btn btn-outline btn-ripple"><i class="fa-solid fa-calendar-plus"></i> &nbsp;Book Another</a>
                <a href="dashboard.php" class="btn btn-primary btn-ripple"><i class="fa-solid fa-user"></i> &nbsp;View My Profile</a>
            </div>
        <?php else: ?>
            <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>

            <form method="POST" action="reservation.php">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="customer_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="tel" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" pattern="[0-9]{10}" maxlength="10" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="reservation_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Time</label>
                        <input type="time" name="reservation_time" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Number of Guests</label>
                    <input type="number" name="guests" min="1" max="30" value="2" required>
                </div>
                <div class="form-group">
                    <label>Special Request <span style="color:var(--text-muted); font-size:12px;">(optional)</span></label>
                    <textarea name="special_request" placeholder="Anniversary, birthday, seating preference, dietary needs..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-ripple form-full" style="font-size:16px; padding:16px;">
                    <i class="fa-solid fa-calendar-check"></i> &nbsp;Confirm Reservation
                </button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
