<?php
require_once 'config/db.php';
$page_title = "Contact";
$current_page = "contact";
$base_path = "";

$success_msg = "";
$error_msg   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean_input($conn, $_POST['full_name']);
    $email   = clean_input($conn, $_POST['email']);
    $subject = clean_input($conn, $_POST['subject']);
    $message = clean_input($conn, $_POST['message']);

    if ($name == '' || $email == '' || $message == '') {
        $error_msg = "Please fill all required fields.";
    } else {
        $sql = "INSERT INTO contact_messages (full_name, email, subject, message, created_at)
                VALUES ('$name', '$email', '$subject', '$message', NOW())";
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Your message has been sent. We'll get back to you soon!";
        } else {
            $error_msg = "Something went wrong. Please try again.";
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section" style="padding-top:160px; padding-bottom:80px;">
    <div class="section-title reveal">
        <span class="tag">Get In Touch</span>
        <h2>Contact Us</h2>
        <div class="divider"></div>
        <p style="color:var(--text-muted); font-size:14px; margin-top:10px; max-width:500px; margin-left:auto; margin-right:auto;">
            Have a question, feedback, or special request? We'd love to hear from you.
        </p>
    </div>

    <!-- Info Cards Row -->
    <div class="contact-cards-row reveal">
        <div class="contact-stat-card">
            <div class="csc-icon"><i class="fa-solid fa-location-dot"></i></div>
            <h4>Our Location</h4>
            <p>123 Royal Street, Model Town<br>Ludhiana, Punjab, India</p>
        </div>
        <div class="contact-stat-card">
            <div class="csc-icon"><i class="fa-solid fa-phone"></i></div>
            <h4>Call Us</h4>
            <p>+91 12345 67890</p>
            <p style="margin-top:4px; font-size:12px; color:var(--text-faint);">Mon–Sun, 10 AM – 11 PM</p>
        </div>
        <div class="contact-stat-card">
            <div class="csc-icon"><i class="fa-solid fa-envelope"></i></div>
            <h4>Email Us</h4>
            <p>info@tasteofpunjab.com</p>
        </div>
        <div class="contact-stat-card">
            <div class="csc-icon"><i class="fa-solid fa-clock"></i></div>
            <h4>Opening Hours</h4>
            <p>Mon – Fri: 11 AM – 11 PM</p>
            <p style="margin-top:4px;">Sat – Sun: 10 AM – 12 AM</p>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="contact-form-panel reveal">
        <div class="cfp-header">
            <i class="fa-solid fa-paper-plane"></i>
            <div>
                <h3>Send Us a Message</h3>
                <p>We typically reply within 24 hours</p>
            </div>
        </div>

        <?php if ($success_msg): ?>
            <div class="alert alert-success" style="margin-bottom:24px;">
                <i class="fa-solid fa-circle-check" style="margin-right:8px;"></i><?php echo $success_msg; ?>
            </div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="alert alert-error" style="margin-bottom:24px;">
                <i class="fa-solid fa-circle-exclamation" style="margin-right:8px;"></i><?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="contact.php">
            <div class="cfp-grid">
                <div class="form-group">
                    <label><i class="fa-solid fa-user"></i> Full Name</label>
                    <input type="text" name="full_name" placeholder="Your full name" required>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fa-solid fa-tag"></i> Subject</label>
                <input type="text" name="subject" placeholder="What is this regarding?">
            </div>
            <div class="form-group">
                <label><i class="fa-solid fa-comment-dots"></i> Message</label>
                <textarea name="message" rows="5" placeholder="Write your message here..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-ripple" style="padding:14px 40px; font-size:14px; font-weight:600; letter-spacing:.5px;">
                <i class="fa-solid fa-paper-plane"></i> &nbsp;Send Message
            </button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<style>
/* Contact Info Cards */
.contact-cards-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1100px;
    margin: 0 auto 48px;
    padding: 0 20px;
}

.contact-stat-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius);
    padding: 28px 22px;
    text-align: center;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.contact-stat-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(229,193,88,0.06) 0%, transparent 60%);
    opacity: 0;
    transition: var(--transition);
}

.contact-stat-card:hover {
    border-color: var(--gold);
    transform: translateY(-6px);
    box-shadow: var(--shadow-gold);
}

.contact-stat-card:hover::before { opacity: 1; }

.csc-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    font-size: 20px;
    color: #060B18;
    box-shadow: 0 4px 16px rgba(229,193,88,0.30);
    flex-shrink: 0;
}

.contact-stat-card h4 {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 8px;
    letter-spacing: .3px;
}

.contact-stat-card p {
    font-size: 13px;
    color: var(--text-muted);
    line-height: 1.65;
    margin: 0;
}

/* Contact Form Panel */
.contact-form-panel {
    max-width: 760px;
    margin: 0 auto;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    padding: 44px 48px;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}

.cfp-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 32px;
    padding-bottom: 22px;
    border-bottom: 1px solid var(--glass-border);
}

.cfp-header > i {
    width: 54px;
    height: 54px;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: #060B18;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
    box-shadow: 0 4px 16px rgba(229,193,88,0.30);
}

.cfp-header h3 {
    font-size: 20px;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.cfp-header p {
    font-size: 13px;
    color: var(--text-muted);
    margin: 0;
}

.cfp-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group label i {
    margin-right: 6px;
    color: var(--gold);
    font-size: 11px;
}

@media (max-width: 900px) {
    .contact-cards-row { grid-template-columns: 1fr 1fr; }
    .contact-form-panel { padding: 28px 22px; }
    .cfp-grid { grid-template-columns: 1fr; }
}

@media (max-width: 500px) {
    .contact-cards-row { grid-template-columns: 1fr; }
}
</style>
