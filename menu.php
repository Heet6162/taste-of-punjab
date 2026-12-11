<?php
require_once 'config/db.php';
$page_title = "Our Full Menu";
$current_page = "menu";
$base_path = "";
include 'includes/header.php';
include 'includes/navbar.php';

$cat_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

// Top rated filter
$is_top_rated = (isset($_GET['filter']) && $_GET['filter'] === 'top-rated');
$where = $is_top_rated ? "WHERE f.status = 1 AND f.rating >= 4.5" : "WHERE f.status = 1";
$food_result = mysqli_query($conn,
    "SELECT f.*, c.category_slug, c.category_name FROM food_items f
     JOIN categories c ON f.category_id = c.category_id
     $where ORDER BY f.food_name ASC");
?>

<section class="section" style="padding-top: 130px;">
    <div class="section-title reveal">
        <span class="tag">Explore</span>
        <h2>Our Full Menu</h2>
        <div class="divider"></div>
    </div>

    <!-- ======== Filters ======== -->
    <div class="filter-bar reveal" style="gap:16px; flex-wrap:wrap;">
        <!-- Big Search Bar -->
        <div class="menu-search-wrap">
            <i class="fa-solid fa-magnifying-glass-dollar search-icon-custom"></i>
            <input type="text" id="menu-search" placeholder="Search for a delicious dish...">
        </div>

        <!-- Top Rated Toggle -->
        <a href="<?php echo $is_top_rated ? 'menu.php' : 'menu.php?filter=top-rated'; ?>"
           class="btn <?php echo $is_top_rated ? 'btn-primary' : 'btn-outline'; ?> btn-ripple"
           style="padding:10px 22px; white-space:nowrap;">
            <i class="fa-solid fa-fire-flame-curved"></i> Top Rated
        </a>

        <!-- Favourites Toggle -->
        <button id="fav-filter-btn" class="btn btn-outline btn-ripple" style="padding:10px 22px; white-space:nowrap;">
            <i class="fa-solid fa-heart"></i> My Favourites <span id="fav-count-badge" style="display:none; background:var(--red); color:#fff; border-radius:50%; width:18px; height:18px; font-size:10px; line-height:18px; text-align:center; margin-left:6px; vertical-align:middle;">0</span>
        </button>
    </div><!-- end .filter-bar -->

    <!-- ======== Category Tabs ======== -->
    <div class="category-tabs reveal">
        <?php if ($cat_result): ?>
            <?php mysqli_data_seek($cat_result, 0); $is_first = true; ?>
            <?php while ($cat = mysqli_fetch_assoc($cat_result)): ?>
                <button <?php echo $is_first ? 'class="active"' : ''; ?> data-filter="<?php echo $cat['category_slug']; ?>">
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </button>
                <?php $is_first = false; ?>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <!-- ======== Food Grid ======== -->
    <div class="menu-grid" id="menu-grid">
        <?php if ($food_result && mysqli_num_rows($food_result) > 0): ?>
            <?php while ($food = mysqli_fetch_assoc($food_result)): ?>
            <div class="food-card reveal"
                 data-category="<?php echo $food['category_slug']; ?>"
                 data-name="<?php echo htmlspecialchars($food['food_name']); ?>"
                 data-price="<?php echo $food['price']; ?>"
                 data-rating="<?php echo $food['rating']; ?>"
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
                    <?php if ($food['is_veg']): ?>
                        <span class="veg-badge">100% Veg</span>
                    <?php endif; ?>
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
                        <button class="fav-btn" data-id="<?php echo $food['food_id']; ?>" title="Add to Favourites">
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
            <div style="grid-column:1/-1; text-align:center; padding:80px 0; color:var(--text-muted);">
                <i class="fa-solid fa-bowl-food" style="font-size:56px; color:var(--gold); opacity:0.3; margin-bottom:20px;"></i>
                <p style="font-size:16px;">No dishes found. Add food items from the admin panel.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Food Detail Modal -->
<div class="modal-overlay" id="food-modal">
    <div class="modal-box">
        <button class="modal-close" id="modal-close"><i class="fa-solid fa-xmark"></i></button>
        <img src="" alt="" class="modal-img" id="modal-img">
        <div class="modal-body">
            <div class="cat-label" id="modal-cat"></div>
            <h3 id="modal-name"></h3>
            <p  id="modal-desc"></p>
            <div class="modal-price" id="modal-price"></div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
