<?php
require_once 'config/db.php';
$page_title = "Home";
$current_page = "home";
$base_path = "";
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch featured food items (up to 6)
$featured_result = mysqli_query($conn,
    "SELECT f.*, c.category_name FROM food_items f
     JOIN categories c ON f.category_id = c.category_id
     WHERE (f.is_featured = 1 OR f.is_featured = 3) AND f.status = 1 ORDER BY f.food_id DESC LIMIT 6");

// Today's Special – fetch 3 special items
$special_result = mysqli_query($conn,
    "SELECT f.*, c.category_name FROM food_items f
     JOIN categories c ON f.category_id = c.category_id
     WHERE (f.is_featured = 2 OR f.is_featured = 3) AND f.status = 1 ORDER BY f.food_id DESC LIMIT 3");
$specials = [];
while ($row = mysqli_fetch_assoc($special_result)) { $specials[] = $row; }

// Approved testimonials
$reviews_result = mysqli_query($conn,
    "SELECT * FROM feedback WHERE status = 'Approved' ORDER BY created_at DESC LIMIT 4");
?>

<!-- ============================================================
     HERO SECTION – Auto Slider + Typing Effect
============================================================ -->
<section class="hero" id="home-hero">
    <!-- Slides (backgrounds from Unsplash – no download required) -->
    <div class="hero-slides">
        <div class="hero-slide active" style="background-image: url('SlideShow/Slideshow1.jpeg');"></div>
        <div class="hero-slide" style="background-image: url('SlideShow/Slideshow2.jpeg');"></div>
        <div class="hero-slide" style="background-image: url('SlideShow/Slideshow3.jpeg');"></div>
    </div>

    <!-- Content -->
    <div class="hero-content">
        <span class="hero-subtitle">Royal Punjabi Dining Experience</span>
        <h1>Taste <span>of Punjab</span></h1>
        <p class="hero-tagline">
            <span id="typing-text" class="typing-cursor"></span>
        </p>
        <div class="hero-buttons">
            <a href="menu.php"        class="btn btn-primary  btn-ripple"><i class="fa-solid fa-utensils"></i> &nbsp;Explore Menu</a>
            <a href="reservation.php" class="btn btn-outline  btn-ripple"><i class="fa-solid fa-calendar-check"></i> &nbsp;Reserve Table</a>
        </div>
    </div>

    <!-- Slider dots -->
    <div class="slider-dots">
        <button class="slider-dot active"></button>
        <button class="slider-dot"></button>
        <button class="slider-dot"></button>
    </div>

    <div class="scroll-indicator"><i class="fa-solid fa-chevron-down"></i></div>
</section>

<!-- ============================================================
     STATS COUNTER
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
        <p>Happy Customers</p>
    </div>
    <div class="stat-item reveal">
        <h2 class="counter" data-target="100" data-suffix="%">0</h2>
        <p>Pure Vegetarian</p>
    </div>
</section>

<!-- ============================================================
     TODAY'S SPECIAL
============================================================ -->
<?php if (count($specials) > 0): ?>
<section class="section section-alt">
    <div class="section-title reveal">
        <span class="tag">Chef's Recommendation</span>
        <h2>Today's Special</h2>
        <div class="divider"></div>
    </div>
    <div class="specials-grid">
        <?php foreach ($specials as $special): ?>
        <div class="special-mini-card reveal">
            <div class="smc-img-wrap">
                <img src="images/<?php echo htmlspecialchars($special['image']); ?>"
                     loading="lazy"
                     onerror="this.src='assets/images/logo.jpg'"
                     alt="<?php echo htmlspecialchars($special['food_name']); ?>">
                <span class="tag-chip"><i class="fa-solid fa-star"></i> Special</span>
            </div>
            <div class="smc-body">
                <div class="cat-label"><?php echo htmlspecialchars($special['category_name']); ?></div>
                <h3><?php echo htmlspecialchars($special['food_name']); ?></h3>
                <p class="desc"><?php echo mb_substr(htmlspecialchars($special['description']), 0, 80) . '...'; ?></p>
                <?php if (!empty($special['portion_weight']) && trim($special['portion_weight']) !== ''): ?>
                <div style="margin-bottom:10px;">
                    <span class="weight-badge"><i class="fa-solid fa-weight-hanging"></i> <?php echo htmlspecialchars($special['portion_weight']); ?></span>
                </div>
                <?php endif; ?>
                <div class="smc-footer">
                    <span class="price">&#8377;<?php echo number_format($special['price'], 2); ?></span>
                    <button class="btn btn-primary btn-ripple add-cart-btn"
                            data-id="<?php echo $special['food_id']; ?>"
                            data-name="<?php echo htmlspecialchars($special['food_name']); ?>"
                            data-price="<?php echo $special['price']; ?>"
                            data-image="<?php echo htmlspecialchars($special['image']); ?>">
                        <i class="fa-solid fa-cart-plus"></i> Add
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     FEATURED MENU
============================================================ -->
<section class="section" id="featured-menu">
    <div class="section-title reveal">
        <span class="tag">Our Specialities</span>
        <h2>Featured Menu</h2>
        <div class="divider"></div>
    </div>

    <div class="menu-grid">
        <?php if ($featured_result && mysqli_num_rows($featured_result) > 0): ?>
            <?php while ($food = mysqli_fetch_assoc($featured_result)): ?>
            <div class="food-card reveal"
                 data-category=""
                 data-name="<?php echo htmlspecialchars($food['food_name']); ?>"
                 data-price="<?php echo $food['price']; ?>"
                 data-id="<?php echo $food['food_id']; ?>"
                 data-image="<?php echo htmlspecialchars($food['image']); ?>"
                 data-desc="<?php echo htmlspecialchars($food['description']); ?>"
                 data-catname="<?php echo htmlspecialchars($food['category_name']); ?>"
                 data-weight="<?php echo htmlspecialchars(isset($food['portion_weight']) ? $food['portion_weight'] : '300g'); ?>">
                <div class="img-wrap">
                    <img src="images/<?php echo htmlspecialchars($food['image']); ?>"
                         loading="lazy"
                         data-filename="<?php echo htmlspecialchars($food['image']); ?>"
                         onerror="this.src='assets/images/logo.jpg'"
                         alt="<?php echo htmlspecialchars($food['food_name']); ?>">
                    <?php if ($food['is_veg']): ?><span class="veg-badge">100% Veg</span><?php endif; ?>
                    <span class="rating"><i class="fa-solid fa-star"></i> <?php echo $food['rating']; ?></span>
                    <button class="quick-view-btn">Quick View</button>
                </div>
                <div class="content">
                    <div class="cat-label"><?php echo htmlspecialchars($food['category_name']); ?></div>
                    <h3><?php echo htmlspecialchars($food['food_name']); ?></h3>
                    <p class="desc"><?php echo htmlspecialchars($food['description']); ?></p>
                    <?php if (!empty($food['portion_weight']) && trim($food['portion_weight']) !== ''): ?>
                    <div style="margin-bottom:8px;">
                        <span class="weight-badge"><i class="fa-solid fa-weight-hanging"></i> <?php echo htmlspecialchars($food['portion_weight']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="card-footer">
                        <span class="price">&#8377;<?php echo number_format($food['price'], 2); ?></span>
                        <button class="fav-btn" data-id="<?php echo $food['food_id']; ?>" title="Favourite">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                        <button class="add-cart-btn btn-ripple"
                                data-id="<?php echo $food['food_id']; ?>"
                                data-name="<?php echo htmlspecialchars($food['food_name']); ?>"
                                data-price="<?php echo $food['price']; ?>"
                                data-image="<?php echo htmlspecialchars($food['image']); ?>">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--text-muted);">
                <i class="fa-solid fa-utensils" style="font-size:48px; color:var(--gold); opacity:0.4; margin-bottom:18px;"></i>
                <p>No featured dishes yet. Admin can mark dishes as featured from the admin panel.</p>
            </div>
        <?php endif; ?>
    </div>

    <div style="text-align:center; margin-top:50px;">
        <a href="menu.php" class="btn btn-primary btn-ripple">View Full Menu &nbsp;<i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<!-- ============================================================
     WHY CHOOSE US
============================================================ -->
<section class="section section-alt">
    <div class="section-title reveal">
        <span class="tag">Why Choose Us</span>
        <h2>A Royal Culinary Journey</h2>
        <div class="divider"></div>
    </div>
    <div class="mv-grid">
        <div class="mv-card reveal">
            <i class="fa-solid fa-leaf"></i>
            <h3>100% Pure Vegetarian</h3>
            <p>Every dish crafted with the finest vegetarian ingredients, honouring authentic Punjabi tradition.</p>
        </div>
        <div class="mv-card reveal">
            <i class="fa-solid fa-crown"></i>
            <h3>Royal Dining Experience</h3>
            <p>Elegant ambience, attentive service, and recipes passed down through generations of royal chefs.</p>
        </div>
        <div class="mv-card reveal">
            <i class="fa-solid fa-fire-flame-curved"></i>
            <h3>Tandoor-Fresh Breads</h3>
            <p>Our naans, kulchas, and parathas are baked fresh in traditional clay tandoors every hour.</p>
        </div>
        <div class="mv-card reveal">
            <i class="fa-solid fa-star"></i>
            <h3>Award-Winning Recipes</h3>
            <p>Recognised by Punjab Food Festival 3 years in a row for the most authentic dal makhani.</p>
        </div>
    </div>
</section>

<!-- ============================================================
     GALLERY PREVIEW
============================================================ -->
<section class="section section-alt">
    <div class="section-title reveal">
        <span class="tag">Our World</span>
        <h2>Restaurant Gallery</h2>
        <div class="divider"></div>
    </div>
    <div class="menu-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap:16px;">
        <?php
        $gallery_imgs = array(
            array('url'=>'images/Royal Punjabi.jpg', 'alt'=>'Punjabi Thali'),
            array('url'=>'images/Dal Makhani.jpg', 'alt'=>'Dal Makhani'),
            array('url'=>'images/Garlic Naan.jpg', 'alt'=>'Naan Bread'),
            array('url'=>'images/panner butter masala.jpg', 'alt'=>'Paneer Dish'),
            array('url'=>'images/Gulab Jamun.jpg', 'alt'=>'Gulab Jamun'),
            array('url'=>'images/Restaurant Interior.jpg', 'alt'=>'Restaurant Interior'),
        );
        foreach ($gallery_imgs as $gi):
        ?>
        <div class="gallery-item reveal" style="border-radius:14px; overflow:hidden; border:1px solid var(--glass-border);">
            <img src="<?php echo $gi['url']; ?>" alt="<?php echo $gi['alt']; ?>" style="width:100%; height:200px; object-fit:cover;">
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:40px;">
        <a href="gallery.php" class="btn btn-outline btn-ripple">View Full Gallery &nbsp;<i class="fa-solid fa-images"></i></a>
    </div>
</section>

<!-- ============================================================
     TESTIMONIALS
============================================================ -->
<section class="section">
    <div class="section-title reveal">
        <span class="tag">What Our Guests Say</span>
        <h2>Customer Reviews</h2>
        <div class="divider"></div>
    </div>
    <div class="testimonials-grid">
        <?php if ($reviews_result && mysqli_num_rows($reviews_result) > 0): ?>
            <?php while ($rev = mysqli_fetch_assoc($reviews_result)): ?>
            <div class="testimonial-card reveal">
                <div class="quote-icon">&ldquo;</div>
                <div class="stars">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="fa-<?php echo $s <= $rev['rating'] ? 'solid' : 'regular'; ?> fa-star"></i>
                    <?php endfor; ?>
                </div>
                <p class="review-text"><?php echo htmlspecialchars($rev['comments']); ?></p>
                <div class="reviewer">
                    <img src="<?php echo get_offline_avatar($rev['full_name']); ?>"
                         alt="<?php echo htmlspecialchars($rev['full_name']); ?>">
                    <div>
                        <strong><?php echo htmlspecialchars($rev['full_name']); ?></strong>
                        <span><?php echo $rev['dish_name'] ? htmlspecialchars($rev['dish_name']) : 'Loyal Customer'; ?></span>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <!-- Static fallback reviews -->
            <div class="testimonial-card reveal">
                <div class="quote-icon">&ldquo;</div>
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p class="review-text">Felt like a royal feast! Every dish was rich, authentic and beautifully presented. The best Punjabi thali I've had outside of Amritsar.</p>
                <div class="reviewer">
                    <img src="<?php echo get_offline_avatar('Simran Kaur'); ?>" alt="Simran Kaur">
                    <div><strong>Simran Kaur</strong><span>Royal Punjabi Thali</span></div>
                </div>
            </div>
            <div class="testimonial-card reveal">
                <div class="quote-icon">&ldquo;</div>
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p class="review-text">Incredibly creamy paneer and dal makhani. The service was warm and the ambience made the whole evening feel special.</p>
                <div class="reviewer">
                    <img src="<?php echo get_offline_avatar('Arjun Mehta'); ?>" alt="Arjun Mehta">
                    <div><strong>Arjun Mehta</strong><span>Paneer Butter Masala</span></div>
                </div>
            </div>
            <div class="testimonial-card reveal">
                <div class="quote-icon">&ldquo;</div>
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></div>
                <p class="review-text">Smoky, buttery dal makhani and generous portions. Will definitely come back with my family. Highly recommended!</p>
                <div class="reviewer">
                    <img src="<?php echo get_offline_avatar('Neha Gupta'); ?>" alt="Neha Gupta">
                    <div><strong>Neha Gupta</strong><span>Dal Makhani</span></div>
                </div>
            </div>
            <div class="testimonial-card reveal">
                <div class="quote-icon">&ldquo;</div>
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p class="review-text">Tasted just like the streets of Amritsar. Loved the tangy chole and the soft, buttery kulche. Pure nostalgia!</p>
                <div class="reviewer">
                    <img src="<?php echo get_offline_avatar('Rohit Sharma'); ?>" alt="Rohit Sharma">
                    <div><strong>Rohit Sharma</strong><span>Amritsari Chole Kulche</span></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div style="text-align:center; margin-top:44px;">
        <a href="review.php" class="btn btn-outline btn-ripple"><i class="fa-solid fa-star"></i> &nbsp;Leave a Review</a>
    </div>
</section>

<!-- ============================================================
     BOOK TABLE CTA
============================================================ -->
<section class="section section-alt">
    <div class="cta-banner reveal">
        <span class="hero-subtitle" style="animation:none;">Royal Reservations</span>
        <h2>Reserve Your Table Today</h2>
        <p>Join us for an unforgettable royal Punjabi dining experience. Tables fill up fast on weekends!</p>
        <div style="display:flex; gap:18px; justify-content:center; flex-wrap:wrap;">
            <a href="reservation.php" class="btn btn-primary btn-ripple"><i class="fa-solid fa-calendar-check"></i> &nbsp;Book a Table</a>
            <a href="contact.php" class="btn btn-outline btn-ripple"><i class="fa-solid fa-phone"></i> &nbsp;Call Us</a>
        </div>
    </div>
</section>

<!-- ============================================================
     FOOD DETAIL MODAL
============================================================ -->
<div class="modal-overlay" id="food-modal">
    <div class="modal-box">
        <button class="modal-close" id="modal-close"><i class="fa-solid fa-xmark"></i></button>
        <img src="" alt="" class="modal-img" id="modal-img">
        <div class="modal-body">
            <div class="cat-label" id="modal-cat"></div>
            <h3 id="modal-name"></h3>
            <p  id="modal-desc"></p>
            <div class="modal-price" id="modal-price"></div>
            <button class="btn btn-primary btn-ripple" id="modal-add-cart" data-id="" data-name="" data-price="" data-image="">
                <i class="fa-solid fa-cart-plus"></i> &nbsp;Add to Cart
            </button>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
