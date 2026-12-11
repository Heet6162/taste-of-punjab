<?php
require_once 'config/db.php';
$page_title = "About Us";
$current_page = "about";
$base_path = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- ============================================================
     ABOUT HERO
============================================================ -->
<section class="hero" style="height:55vh;">
    <div class="hero-slides">
        <div class="hero-slide active" style="background-image:url('images/logo.jpg');"></div>
    </div>
    <div class="hero-content">
        <span class="hero-subtitle">Our Story</span>
        <h1>About <span>Us</span></h1>
    </div>
</section>

<!-- ============================================================
     OUR STORY
============================================================ -->
<section class="section">
    <div class="about-grid">
        <div class="about-img-wrap reveal-left">
            <img src="images/logo.jpg"
                 onerror="this.src='assets/images/logo.jpg'"
                 alt="Our Restaurant Story">
            <div class="about-img-badge">
                <span>25+</span>
                <small>Years of Legacy</small>
            </div>
        </div>
        <div class="about-text reveal-right">
            <span class="hero-subtitle" style="animation:none;">Our Story</span>
            <h2>A Legacy of Royal Punjabi Flavours</h2>
            <p>Founded in 1999 by Master Chef Gurpreet Singh, The Taste of Punjab was born from a dream — to bring the authentic flavours of the Golden State to every table. What started as a small dhaba in Model Town, Ludhiana, has grown into one of Punjab's most celebrated vegetarian fine-dining destinations.</p>
            <p>Every recipe has been passed down through generations, preserved in its original glory yet presented with modern elegance. We use only the freshest ingredients, stone-ground spices, and traditional cooking methods — slow-cooked dals, clay tandoors, and aromatic ghee-finished gravies.</p>
            <p>Today, we proudly serve over 120 authentic Punjabi dishes and have welcomed more than 50,000 happy guests who return not just for the food, but for the experience of dining royalty.</p>
            <div style="margin-top:28px;">
                <a href="reservation.php" class="btn btn-primary btn-ripple"><i class="fa-solid fa-calendar-check"></i> &nbsp;Reserve a Table</a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     STATS
============================================================ -->
<section class="stats-section">
    <div class="stat-item reveal">
        <h2 class="counter" data-target="25" data-suffix="+">0</h2>
        <p>Years of Legacy</p>
    </div>
    <div class="stat-item reveal">
        <h2 class="counter" data-target="120" data-suffix="+">0</h2>
        <p>Authentic Dishes</p>
    </div>
    <div class="stat-item reveal">
        <h2 class="counter" data-target="50000" data-suffix="+">0</h2>
        <p>Happy Guests</p>
    </div>
    <div class="stat-item reveal">
        <h2 class="counter" data-target="3" data-prefix="" data-suffix=" Awards">0</h2>
        <p>Food Festival Wins</p>
    </div>
</section>

<!-- ============================================================
     MISSION & VISION
============================================================ -->
<section class="section" style="background: var(--black-2);">
    <div class="section-title reveal">
        <span class="tag">Our Values</span>
        <h2>Mission &amp; Vision</h2>
        <div class="divider"></div>
    </div>
    <div class="mv-grid">
        <div class="mv-card reveal">
            <i class="fa-solid fa-leaf"></i>
            <h3>100% Pure Vegetarian</h3>
            <p>We proudly serve only vegetarian dishes, honouring Punjabi culture and health-conscious values.</p>
        </div>
        <div class="mv-card reveal">
            <i class="fa-solid fa-crown"></i>
            <h3>Royal Dining Experience</h3>
            <p>Elegant interiors, attentive service, and an ambience that makes every visit feel like royalty.</p>
        </div>
        <div class="mv-card reveal">
            <i class="fa-solid fa-seedling"></i>
            <h3>Farm-to-Table Fresh</h3>
            <p>Ingredients sourced fresh from local Punjab farms every morning — zero compromise on quality.</p>
        </div>
        <div class="mv-card reveal">
            <i class="fa-solid fa-heart"></i>
            <h3>Community &amp; Culture</h3>
            <p>Supporting local farmers, celebrating Punjabi festivals, and preserving culinary heritage.</p>
        </div>
    </div>
</section>

<!-- ============================================================
     BOOK TABLE CTA
============================================================ -->
<section class="section" style="background: var(--black-2);">
    <div class="cta-banner reveal">
        <h2>Come Dine With Us</h2>
        <p>Experience the royal taste of Punjab. Book your table today and enjoy an unforgettable culinary journey.</p>
        <div style="display:flex; gap:18px; justify-content:center; flex-wrap:wrap;">
            <a href="reservation.php" class="btn btn-primary btn-ripple">Book a Table</a>
            <a href="menu.php"        class="btn btn-outline  btn-ripple">View Our Menu</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
