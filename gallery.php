<?php
require_once 'config/db.php';
$page_title = "Gallery";
$current_page = "gallery";
$base_path = "";
include 'includes/header.php';
include 'includes/navbar.php';

// Gallery images: key => [url, category, alt]
$gallery = array(
    array('url' => 'images/Dal Makhani.jpg',  'cat' => 'food',     'alt' => 'Dal Makhani'),
    array('url' => 'images/Royal Punjabi.jpg',  'cat' => 'food',     'alt' => 'Punjabi Thali'),
    array('url' => 'images/Garlic Naan.jpg',  'cat' => 'food',     'alt' => 'Garlic Naan'),
    array('url' => 'images/panner butter masala.jpg',     'cat' => 'food',     'alt' => 'Paneer Dish'),
    array('url' => 'images/Gulab jamun.jpg',  'cat' => 'food',     'alt' => 'Gulab Jamun'),
    array('url' => 'images/lassi.jpg',  'cat' => 'food',     'alt' => 'Punjabi Lassi'),
    array('url' => 'images/sahi.jpg',  'cat' => 'food',     'alt' => 'Shahi Paneer'),
    array('url' => 'images/chole_kulchhe.jpg',     'cat' => 'food',     'alt' => 'Chole Bhature'),
    array('url' => 'images/Restaurant Interior.jpg',  'cat' => 'interior', 'alt' => 'Restaurant Interior'),
    array('url' => 'images/Dining Hall.jpg',  'cat' => 'interior', 'alt' => 'Dining Hall'),
    array('url' => 'images/Restaurant Ambience.jpg',     'cat' => 'interior', 'alt' => 'Restaurant Ambience'),
    array('url' => 'images/Festival Celebration.jpg',  'cat' => 'events',   'alt' => 'Festival Celebration'),
    array('url' => 'images/Special Event.jpg',  'cat' => 'events',   'alt' => 'Special Event'),
    array('url' => 'images/palak panner.jpg',  'cat' => 'food',     'alt' => 'palak paneer'),
    array('url' => 'images/Lachha Paratha.jpg',  'cat' => 'food',     'alt' => 'Lachha Paratha'),
);
?>

<section class="section" style="padding-top: 160px;">
    <div class="section-title reveal">
        <span class="tag">Visual Journey</span>
        <h2>Restaurant Gallery</h2>
        <div class="divider"></div>
    </div>

    <!-- Filter Tabs -->
    <div class="gallery-filters reveal">
        <button class="active" data-filter="all">All</button>
        <button data-filter="food">Food &amp; Dishes</button>
        <button data-filter="interior">Restaurant Interior</button>
        <button data-filter="events">Events &amp; Celebrations</button>
    </div>

    <!-- Gallery Grid -->
    <div class="gallery-grid">
        <?php foreach ($gallery as $img): ?>
        <div class="gallery-item reveal" data-cat="<?php echo $img['cat']; ?>">
            <img src="<?php echo $img['url']; ?>"
                 alt="<?php echo htmlspecialchars($img['alt']); ?>"
                 loading="lazy">
            <div class="zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Lightbox -->
<div id="lightbox">
    <span class="close-lightbox"><i class="fa-solid fa-xmark"></i></span>
    <img id="lightbox-img" src="" alt="Gallery Preview">
</div>

<?php include 'includes/footer.php'; ?>
