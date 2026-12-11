<?php
require_once 'config/db.php';
$page_title = "Login";
$current_page = "login";
$base_path = "";

// Already logged in as user
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
// Already logged in as admin
if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean_input($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Check Admin table first (by email)
    $sql_admin = "SELECT * FROM admin WHERE email = '$email' LIMIT 1";
    $res_admin  = mysqli_query($conn, $sql_admin);
    if ($res_admin && mysqli_num_rows($res_admin) === 1) {
        $admin = mysqli_fetch_assoc($res_admin);
        if (password_verify($password, $admin['password']) || $password === $admin['password']) {
            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $error_msg = "Incorrect email or password.";
        }
    } else {
        // 2. Check Users table
        $sql_user = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $res_user  = mysqli_query($conn, $sql_user);
        if ($res_user && mysqli_num_rows($res_user) === 1) {
            $user = mysqli_fetch_assoc($res_user);
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                $_SESSION['user_id']   = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                if (isset($_POST['remember'])) {
                    setcookie("top_remember_email", trim($_POST['email']), time() + (86400 * 30), "/");
                }
                $allowed_redirects = array(
                    'dashboard.php'   => 'dashboard.php',
                    'checkout.php'    => 'checkout.php',
                    'reservation'     => 'reservation.php',
                    'reservation.php' => 'reservation.php',
                    'cart.php'        => 'cart.php',
                    'menu.php'        => 'menu.php',
                    'index.php'       => 'index.php',
                    'review.php'      => 'review.php',
                );
                $req_redirect = isset($_GET['redirect']) ? trim($_GET['redirect']) : '';
                $redirect = isset($allowed_redirects[$req_redirect]) ? $allowed_redirects[$req_redirect] : 'dashboard.php';
                header("Location: " . $redirect);
                exit;
            } else {
                $error_msg = "Incorrect email or password.";
            }
        } else {
            $error_msg = "No account found with this email address.";
        }
    }
}

$remembered_email = isset($_COOKIE['top_remember_email']) ? $_COOKIE['top_remember_email'] : '';

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="auth-wrap">
    <div class="form-wrap reveal">
        <div class="section-title" style="margin-bottom:30px; text-align:center;">
            <img src="images/logo.jpg" alt="The Taste of Punjab Logo" style="display:block; width:85px; height:85px; border-radius:50%; object-fit:cover; margin:0 auto 16px; border:3px solid var(--gold); box-shadow:0 0 20px rgba(212,175,55,0.35);">
            <span class="tag" style="display:block;">Welcome Back</span>
            <h2>Sign In</h2>
            <div class="divider"></div>
            <p style="color:var(--text-muted); font-size:13.5px; margin-top:10px;">Admin and users share the same login</p>
        </div>

        <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>

        <form method="POST" action="login.php<?php echo isset($_GET['redirect']) ? '?redirect='.htmlspecialchars($_GET['redirect']) : ''; ?>">
            <div class="form-group">
                <label><i class="fa-solid fa-envelope"></i> &nbsp;Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($remembered_email); ?>" placeholder="Enter your email" required autocomplete="email">
            </div>
            <div class="form-group">
                <label><i class="fa-solid fa-lock"></i> &nbsp;Password</label>
                <div class="pwd-input-wrap">
                    <input type="password" name="password" id="login-pass" placeholder="Enter your password" required autocomplete="off" onpaste="return false" oncopy="return false" oncut="return false" ondrop="return false">
                    <button type="button" class="pwd-toggle-btn" data-target="login-pass" title="Toggle Password Visibility">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; font-size:13px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:var(--text-muted);">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="forgot-password.php" style="color:var(--gold);">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-ripple form-full" style="font-size:15px; padding:15px;">
                <i class="fa-solid fa-right-to-bracket"></i> &nbsp;Sign In
            </button>
        </form>

        <div class="auth-links" style="text-align:center;">
            <p>Don't have an account? <a href="register.php">Create one &rarr;</a></p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
