<?php $bp = isset($base_path) ? $base_path : ''; ?>
<footer>
    <div class="footer-grid">
        <!-- Brand -->
        <div>
            <a href="<?php echo $bp; ?>index.php" class="logo brand-font" style="display:inline-flex; align-items:center; gap:12px; font-size:24px; color:var(--gold); text-decoration:none;">
                <img src="<?php echo $bp; ?>images/logo.jpg" alt="The Taste of Punjab Logo" style="width:55px; height:55px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">
                <span>The Taste <span style="color:var(--white);">of Punjab</span></span>
            </a>
            <p style="margin-top:16px; max-width:300px; line-height:1.85; font-size:14px; color:var(--text-muted);">
                A royal 100% pure vegetarian Punjabi dining experience — where authentic tradition meets five-star luxury.
            </p>
            <div class="social-icons">
                <a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://wa.me/911234567890" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="#" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <!-- Quick Links -->
        <div>
            <h4>Quick Links</h4>
            <a href="<?php echo $bp; ?>index.php">Home</a><br>
            <a href="<?php echo $bp; ?>menu.php">Our Menu</a><br>
            <a href="<?php echo $bp; ?>about.php">About Us</a><br>
            <a href="<?php echo $bp; ?>gallery.php">Gallery</a><br>
            <a href="<?php echo $bp; ?>reservation.php">Reserve Table</a><br>
            <a href="<?php echo $bp; ?>review.php">Reviews</a><br>
            <a href="<?php echo $bp; ?>contact.php">Contact</a>
        </div>

        <!-- Opening Hours -->
        <div>
            <h4><i class="fa-solid fa-clock" style="margin-right:8px;"></i>Opening Hours</h4>
            <p><strong style="color:var(--gold);">Mon – Fri</strong><br>11:00 AM – 11:00 PM</p>
            <p style="margin-top:10px;"><strong style="color:var(--gold);">Sat – Sun</strong><br>10:00 AM – 12:00 AM</p>
            <p style="margin-top:14px; color:var(--gold); font-size:13px;"><i class="fa-solid fa-phone"></i> &nbsp;+91 12345 67890</p>
            <p style="margin-top:6px; font-size:13px;"><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> &nbsp;Model Town, Ludhiana, Punjab</p>
        </div>

        <!-- Newsletter -->
        <div>
            <h4>Newsletter</h4>
            <p>Subscribe for royal offers, new menu launches, and festive specials.</p>
            <form class="newsletter-form" id="newsletter-form" onsubmit="return false;">
                <input type="email" placeholder="Your email address" required>
                <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
            <p style="margin-top:16px; font-size:12.5px; color:var(--text-muted);">
                <i class="fa-solid fa-shield-halved" style="color:var(--gold);"></i> We respect your privacy.
            </p>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> <strong style="color:var(--gold);">The Test Of Punjab</strong>. All Rights Reserved.
        &nbsp;|&nbsp; Crafted with <i class="fa-solid fa-heart" style="color:#A61E22;"></i> for Punjabi cuisine lovers.
    </div>
</footer>

<!-- Lightbox (used by gallery page) -->
<div id="lightbox">
    <span class="close-lightbox"><i class="fa-solid fa-xmark"></i></span>
    <img id="lightbox-img" src="" alt="Gallery Preview">
</div>



<!-- Scripts -->
<script src="<?php echo $bp; ?>assets/js/main.js"></script>
<script src="<?php echo $bp; ?>assets/js/cart.js"></script>
</body>
</html>
