<?php
require_once 'config/db.php';
$page_title = "Register";
$current_page = "register";
$base_path = "";

$error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean_input($conn, $_POST['full_name']);
    $email = clean_input($conn, $_POST['email']);
    $mobile = clean_input($conn, $_POST['mobile']);
    $address = clean_input($conn, $_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Server-side password validation (mirrors client-side rules)
    $pwd_valid = strlen($password) >= 8
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password)
        && preg_match('/[!@#$%^&*(),.?":{}|<>_\-\[\];\'`~+=]/', $password);

    if ($full_name == '' || $email == '' || $mobile == '') {
        $error_msg = "Please fill all required fields.";
    } elseif (!$pwd_valid) {
        $error_msg = "Password does not meet the required strength rules.";
    } elseif ($password !== $confirm_password) {
        $error_msg = "Passwords do not match.";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        if ($check && mysqli_num_rows($check) > 0) {
            $error_msg = "An account with this email is already registered.";
        } else {
            // The `username` column still exists in the database for compatibility,
            // so we auto-derive a unique value from the email instead of asking for one.
            $username = clean_input($conn, strstr($email, '@', true) . '_' . substr(uniqid(), -5));
            $stored_password = clean_input($conn, $password);
            $sql = "INSERT INTO users (full_name, email, mobile, address, username, password, status, created_at)
                    VALUES ('$full_name', '$email', '$mobile', '$address', '$username', '$stored_password', 1, NOW())";
            if (mysqli_query($conn, $sql)) {
                $success_msg = "Registration successful! You can now login.";
            } else {
                $error_msg = "Something went wrong. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="auth-wrap">
    <div class="form-wrap wide reveal">
        <div class="section-title" style="margin-bottom:30px; text-align:center;">
            <img src="images/logo.jpg" alt="The Taste of Punjab Logo" style="display:block; width:85px; height:85px; border-radius:50%; object-fit:cover; margin:0 auto 16px; border:3px solid var(--gold); box-shadow:0 0 20px rgba(212,175,55,0.35);">
            <span class="tag" style="display:block;">Join Us</span>
            <h2>Create an Account</h2>
            <div class="divider"></div>
        </div>

        <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>
        <?php if ($success_msg): ?><div class="alert alert-success"><?php echo $success_msg; ?> <a href="login.php" style="color:#D4AF37;">Login here</a></div><?php endif; ?>

        <form method="POST" action="register.php" id="register-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" name="mobile" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="1"></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <div class="pwd-input-wrap">
                        <input type="password" name="password" id="password" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                        <button type="button" class="pwd-toggle-btn" data-target="password" title="Toggle Password Visibility">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <div class="pwd-meter"><div class="pwd-meter-bar" id="pwd-meter-bar"></div></div>
                    <ul class="pwd-rules">
                        <li id="rule-length" data-success="Strong length">✗ Minimum 8 characters</li>
                        <li id="rule-upper" data-success="Has uppercase letter">✗ Add one uppercase letter</li>
                        <li id="rule-lower" data-success="Has lowercase letter">✗ Add one lowercase letter</li>
                        <li id="rule-number" data-success="Has a number">✗ Add one number</li>
                        <li id="rule-special" data-success="Has a special character">✗ Add one special character</li>
                    </ul>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="pwd-input-wrap">
                        <input type="password" name="confirm_password" id="confirm_password" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                        <button type="button" class="pwd-toggle-btn" data-target="confirm_password" title="Toggle Password Visibility">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <p id="match-msg" style="margin-top:10px; font-size:12.5px;"></p>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-ripple form-full" id="register-submit">Register</button>
        </form>

        <div class="auth-links">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/password-validation.js"></script>
