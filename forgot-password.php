<?php
require_once 'config/db.php';
$page_title = "Forgot Password";
$current_page = "";
$base_path = "";

$step = 1;   // 1 = enter email+phone, 2 = enter new password
$success_msg = "";
$error_msg = "";
$verified_uid = 0;

// Step 2 submit (reset password)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $uid = (int) $_POST['verified_uid'];
    $new_pw = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    $pwd_valid = strlen($new_pw) >= 8
        && preg_match('/[A-Z]/', $new_pw)
        && preg_match('/[a-z]/', $new_pw)
        && preg_match('/[0-9]/', $new_pw)
        && preg_match('/[!@#$%^&*(),.?":{}|<>_\-\[\];\'`~+=]/', $new_pw);

    if (!$pwd_valid) {
        $error_msg = "Password must be 8+ chars with uppercase, lowercase, number & special character.";
        $step = 2;
        $verified_uid= $uid;
    } elseif ($new_pw !== $confirm) {
        $error_msg = "Passwords do not match.";
        $step = 2;
        $verified_uid= $uid;
    } elseif ($uid < 1) {
        $error_msg = "Session expired. Please start over.";
    } else {
        $new_pw_clean = clean_input($conn, $new_pw);
        mysqli_query($conn, "UPDATE users SET password = '$new_pw_clean' WHERE user_id = $uid");
        $success_msg = "Password reset successfully! You can now login.";
        $step = 1;
    }
}

// Step 1 submit (verify email + phone)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_identity'])) {
    $email = clean_input($conn, $_POST['email']);
    $mobile = clean_input($conn, $_POST['mobile']);

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' AND mobile = '$mobile' LIMIT 1");
    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        $step = 2;
        $verified_uid= $row['user_id'];
    } else {
        $error_msg = "No account found with that email and mobile number.";
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="auth-wrap">
    <div class="form-wrap reveal">
        <div class="section-title" style="margin-bottom:28px; text-align:center;">
            <img src="assets/images/logo.jpg" alt="The Taste of Punjab Logo" style="display:block; width:85px; height:85px; border-radius:50%; object-fit:cover; margin:0 auto 16px; border:3px solid var(--gold); box-shadow:0 0 20px rgba(212,175,55,0.35);">
            <span class="tag" style="display:block;">Account Recovery</span>
            <h2>Forgot Password</h2>
            <div class="divider"></div>
        </div>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <div style="text-align:center; margin-top:18px;">
                <a href="login.php" class="btn btn-primary btn-ripple">Login Now</a>
            </div>
        <?php elseif ($step === 1): ?>
            <!-- STEP 1: Verify Identity -->
            <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>
            <div class="alert alert-info" style="font-size:13px; margin-bottom:22px;">
                <i class="fa-solid fa-circle-info"></i>
                Enter your <strong>email address</strong> and registered <strong>mobile number</strong> to verify your identity.
            </div>
            <form method="POST" action="forgot-password.php">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Your email address" required>
                </div>
                <div class="form-group">
                    <label>Registered Mobile Number</label>
                    <input type="tel" name="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <button type="submit" name="verify_identity" class="btn btn-primary btn-ripple form-full">
                    <i class="fa-solid fa-shield-halved"></i> &nbsp;Verify Identity
                </button>
            </form>
            <div class="auth-links">
                Remembered your password? <a href="login.php">Login</a>
            </div>

        <?php elseif ($step === 2): ?>
            <!-- STEP 2: Set New Password -->
            <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>
            <div class="alert alert-success" style="font-size:13px; margin-bottom:22px;">
                <i class="fa-solid fa-circle-check"></i> Identity verified! Please set your new password.
            </div>
            <form method="POST" action="forgot-password.php">
                <input type="hidden" name="verified_uid" value="<?php echo $verified_uid; ?>">
                <div class="form-group">
                    <label>New Password</label>
                    <div class="pwd-input-wrap">
                        <input type="password" name="new_password" id="fp_password" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                        <button type="button" class="pwd-toggle-btn" data-target="fp_password" title="Toggle Password Visibility">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <div class="pwd-meter"><div class="pwd-meter-bar" id="fp-meter-bar"></div></div>
                    <ul class="pwd-rules">
                        <li id="fp-rule-length">&#x2717; Minimum 8 characters</li>
                        <li id="fp-rule-upper">&#x2717; At least 1 uppercase letter</li>
                        <li id="fp-rule-number">&#x2717; At least 1 number</li>
                        <li id="fp-rule-special">&#x2717; At least 1 special character</li>
                    </ul>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <div class="pwd-input-wrap">
                        <input type="password" name="confirm_password" id="fp_confirm" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                        <button type="button" class="pwd-toggle-btn" data-target="fp_confirm" title="Toggle Password Visibility">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <p id="fp-match-msg" style="margin-top:8px; font-size:12.5px;"></p>
                </div>
                <button type="submit" name="reset_password" class="btn btn-primary btn-ripple form-full" id="fp-submit">
                    <i class="fa-solid fa-key"></i> &nbsp;Reset Password
                </button>
            </form>
        <?php endif; ?>
    </div>
</section>

<script>
(function () {
    var pwdInput = document.getElementById("fp_password");
    var confirm  = document.getElementById("fp_confirm");
    var bar      = document.getElementById("fp-meter-bar");
    var matchMsg = document.getElementById("fp-match-msg");

    function check(id, condition) {
        var el = document.getElementById("fp-rule-" + id);
        if (!el) return;
        if (condition) {
            el.className = "valid";
            el.innerHTML = "&#x2713; " + el.textContent.replace(/^[✓✗] /, "");
        } else {
            el.className = "invalid";
            el.innerHTML = "&#x2717; " + el.textContent.replace(/^[✓✗] /, "");
        }
    }

    if (pwdInput) {
        pwdInput.addEventListener("input", function () {
            var v = pwdInput.value;
            var rules = [
                v.length >= 8,
                /[A-Z]/.test(v),
                /[0-9]/.test(v),
                /[!@#$%^&*(),.?":{}|<>_\-\[\];'`~+=]/.test(v)
            ];
            check("length",  rules[0]);
            check("upper",   rules[1]);
            check("number",  rules[2]);
            check("special", rules[3]);
            var score = rules.filter(Boolean).length;
            var colors = ["","#e05656","#e09b56","#d4af37","#3ecf3e"];
            var widths  = ["0%","30%","55%","75%","100%"];
            if (bar) { bar.style.width = widths[score]; bar.style.background = colors[score]; }
        });
    }

    if (confirm && pwdInput && matchMsg) {
        confirm.addEventListener("input", function () {
            if (confirm.value === pwdInput.value) {
                matchMsg.style.color = "#3ecf3e";
                matchMsg.textContent = "&#x2713; Passwords match";
            } else {
                matchMsg.style.color = "#e05656";
                matchMsg.textContent = "&#x2717; Passwords do not match";
            }
        });
    }
})();
</script>

<?php include 'includes/footer.php'; ?>
