<?php
require_once 'config/db.php';
$page_title = "Customer Reviews";
$current_page = "review";
$base_path = "";

$success_msg = "";
$error_msg = "";

// Submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($conn, $_POST['full_name']);
    $dish = clean_input($conn, $_POST['dish_name']);
    $rating = (int) $_POST['rating'];
    $comment = clean_input($conn, $_POST['comments']);
    $uid = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 'NULL';

    if ($name == '' || $rating < 1 || $rating > 5) {
        $error_msg = "Please fill your name and select a rating.";
    } else {
        $uid_val = ($uid === 'NULL') ? 'NULL' : $uid;
        $sql = "INSERT INTO feedback (user_id, full_name, dish_name, rating, comments, status, created_at)
                VALUES ($uid_val, '$name', '$dish', $rating, '$comment', 'Approved', NOW())";
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Thank you for your review! Your feedback helps us serve you better.";
        } else {
            $error_msg = "Something went wrong. Please try again.";
        }
    }
}

// Fetch all approved reviews
$reviews = mysqli_query($conn, "SELECT * FROM feedback WHERE status = 'Approved' ORDER BY created_at DESC");
$total_reviews = $reviews ? mysqli_num_rows($reviews) : 0;

// Average rating
$avg_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(rating) as avg_r, COUNT(*) as cnt FROM feedback WHERE status='Approved'"));
$avg_rating = $avg_row ? round($avg_row['avg_r'], 1) : 0;
$total_counted = $avg_row ? $avg_row['cnt'] : 0;

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section" style="padding-top:160px;">
    <div class="section-title reveal">
        <span class="tag">Guest Experiences</span>
        <h2>Customer Reviews</h2>
        <div class="divider"></div>
    </div>

    <!-- Rating Summary -->
    <div class="reveal" style="text-align:center; margin-bottom:56px;">
        <div style="font-size:64px; color:var(--gold); font-family:'Playfair Display',serif; font-weight:700; line-height:1;">
            <?php echo number_format($avg_rating, 1); ?>
        </div>
        <div style="font-size:22px; color:var(--gold); letter-spacing:3px; margin:8px 0;">
            <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="fa-<?php echo $s <= round($avg_rating) ? 'solid' : 'regular'; ?> fa-star"></i>
            <?php endfor; ?>
        </div>
        <p style="color:var(--text-muted); font-size:14px;">Based on <?php echo $total_counted; ?> reviews</p>
    </div>

    <!-- Reviews Grid -->
    <div class="testimonials-grid" style="margin-bottom:70px;">
        <?php if ($reviews && mysqli_num_rows($reviews) > 0):
            mysqli_data_seek($reviews, 0);
            while ($rev = mysqli_fetch_assoc($reviews)):
        ?>
        <div class="testimonial-card reveal">
            <div class="quote-icon">&ldquo;</div>
            <div class="stars">
                <?php for ($s = 1; $s <= 5; $s++): ?>
                    <i class="fa-<?php echo $s <= $rev['rating'] ? 'solid' : 'regular'; ?> fa-star"></i>
                <?php endfor; ?>
            </div>
            <p><?php echo htmlspecialchars($rev['comments'] ?: 'Excellent experience!'); ?></p>
            <div class="reviewer">
                <img src="<?php echo get_offline_avatar($rev['full_name']); ?>"
                     alt="<?php echo htmlspecialchars($rev['full_name']); ?>">
                <div>
                    <strong><?php echo htmlspecialchars($rev['full_name']); ?></strong>
                    <span><?php echo $rev['dish_name'] ? htmlspecialchars($rev['dish_name']) : 'Loyal Guest'; ?></span>
                </div>
            </div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:10px; text-align:right;">
                <?php echo date("d M Y", strtotime($rev['created_at'])); ?>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--text-muted);">
            <i class="fa-solid fa-star" style="font-size:48px; color:var(--gold); opacity:0.3; margin-bottom:18px;"></i>
            <p>No reviews yet. Be the first to share your experience!</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Submit Review Form -->
    <div class="section-title reveal">
        <span class="tag">Share Your Experience</span>
        <h2>Leave a Review</h2>
        <div class="divider"></div>
    </div>

    <div class="form-wrap reveal">
        <?php if ($success_msg): ?><div class="alert alert-success"><?php echo $success_msg; ?></div><?php endif; ?>
        <?php if ($error_msg):   ?><div class="alert alert-error"  ><?php echo $error_msg;   ?></div><?php endif; ?>

        <form method="POST" action="review.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="full_name"
                           value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>"
                           placeholder="Gurpreet Singh" required>
                </div>
                <div class="form-group">
                    <label>Dish Name (Optional)</label>
                    <input type="text" name="dish_name" placeholder="e.g. Dal Makhani">
                </div>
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
                <textarea name="comments" placeholder="Share your royal dining experience with us..." style="min-height:130px;"></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-ripple form-full">
                <i class="fa-solid fa-paper-plane"></i> &nbsp;Submit Review
            </button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
