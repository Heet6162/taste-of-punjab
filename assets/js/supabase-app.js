// ============================================================
// Taste of Punjab - Static Frontend + Supabase REST Integration
// Works live with Supabase when config/supabase.js anonKey is set,
// and gracefully falls back to built-in menu/review data otherwise.
// ============================================================

(function () {
    var cfg = window.SUPABASE_CONFIG || {
        projectId: "jrzyipvdofccysmsnaul",
        url: "https://jrzyipvdofccysmsnaul.supabase.co",
        anonKey: "YOUR_SUPABASE_ANON_KEY"
    };

    var FALLBACK_CATEGORIES = [
        { category_id: 1, category_name: "Starter", category_slug: "starter" },
        { category_id: 2, category_name: "Main Course", category_slug: "main-course" },
        { category_id: 3, category_name: "Paneer Specials", category_slug: "paneer-specials" },
        { category_id: 4, category_name: "Dal", category_slug: "dal" },
        { category_id: 5, category_name: "Indian Bread", category_slug: "indian-bread" },
        { category_id: 6, category_name: "Rice", category_slug: "rice" },
        { category_id: 8, category_name: "Punjabi Thali", category_slug: "punjabi-thali" },
        { category_id: 9, category_name: "Desserts", category_slug: "desserts" },
        { category_id: 10, category_name: "Beverages", category_slug: "beverages" },
        { category_id: 11, category_name: "Special Combo", category_slug: "special-combo" }
    ];

    var FALLBACK_FOODS = [
        { food_id: 1,  category_id: 3,  food_name: "Paneer Butter Masala",   description: "Cottage cheese cubes simmered in a rich royal tomato-butter gravy with aromatic spices", price: 320, image: "panner butter masala.jpg", portion_weight: "300g", is_veg: 1, rating: 4.8, is_featured: 1, status: 1 },
        { food_id: 2,  category_id: 3,  food_name: "Shahi Paneer",           description: "Soft paneer cubes simmered in a creamy, velvety sauce made from pureed tomatoes, cashew nuts, aromatic spices, and a hint of saffron.", price: 340, image: "sahi.jpg", portion_weight: "300g", is_veg: 1, rating: 4.7, is_featured: 0, status: 1 },
        { food_id: 3,  category_id: 3,  food_name: "Palak Paneer",           description: "Fresh cottage cheese cubes nestled in a silky, iron-rich spinach gravy seasoned with garam masala", price: 310, image: "palak panner.jpg", portion_weight: "300g", is_veg: 1, rating: 4.6, is_featured: 0, status: 1 },
        { food_id: 4,  category_id: 3,  food_name: "Kadai Paneer",           description: "Spicy, stir-fried cottage cheese with bell peppers and freshly ground kadai masala in a wok", price: 330, image: "kadhai paneer.jpg", portion_weight: "300g", is_veg: 1, rating: 4.5, is_featured: 0, status: 1 },
        { food_id: 5,  category_id: 4,  food_name: "Dal Makhani",            description: "Whole black lentils and kidney beans slow-cooked overnight with fresh tomatoes, Punjabi spices, butter, and rich cream.", price: 260, image: "Dal Makhani.jpg", portion_weight: "300g", is_veg: 1, rating: 4.9, is_featured: 1, status: 1 },
        { food_id: 6,  category_id: 4,  food_name: "Dal Tadka",              description: "Yellow lentils tempered with cumin, garlic and dried red chillies in sizzling desi ghee", price: 200, image: "Dal tadka.jpg", portion_weight: "300g", is_veg: 1, rating: 4.4, is_featured: 0, status: 1 },
        { food_id: 8,  category_id: 5,  food_name: "Lachha Paratha",         description: "Multi-layered crispy whole wheat bread baked fresh in the clay tandoor with a buttery finish", price: 60, image: "Lachha Paratha.jpg", portion_weight: "", is_veg: 1, rating: 4.6, is_featured: 1, status: 1 },
        { food_id: 9,  category_id: 5,  food_name: "Garlic Naan",            description: "Soft, pillowy naan bread brushed with garlic-butter and fresh coriander, baked in the tandoor", price: 55, image: "Garlic Naan.jpg", portion_weight: "", is_veg: 1, rating: 4.7, is_featured: 0, status: 1 },
        { food_id: 10, category_id: 5,  food_name: "Amritsari Kulcha",       description: "Stuffed with spiced potato and paneer, this iconic Amritsari bread is baked golden in the tandoor", price: 70, image: "Amritsari Kulcha.jpg", portion_weight: "", is_veg: 1, rating: 4.8, is_featured: 0, status: 1 },
        { food_id: 11, category_id: 5,  food_name: "Missi Roti",             description: "Wholesome flatbread made from gram flour and whole wheat, seasoned with ajwain, onion, and warm spices.", price: 40, image: "missi roti.jpg", portion_weight: "", is_veg: 1, rating: 4.3, is_featured: 0, status: 1 },
        { food_id: 12, category_id: 1,  food_name: "Amritsari Chole Kulche", description: "Spicy, tangy chickpeas paired with hot, crispy, tandoor-baked kulchas stuffed with seasoned potatoes and herbs.", price: 220, image: "chole_kulchhe.jpg", portion_weight: "250g", is_veg: 1, rating: 4.7, is_featured: 1, status: 1 },
        { food_id: 13, category_id: 1,  food_name: "Paneer Tikka",           description: "Marinated cottage cheese cubes and peppers skewered and char-grilled in the tandoor with tikka masala", price: 280, image: "panner tikka .jpg", portion_weight: "250g", is_veg: 1, rating: 4.8, is_featured: 0, status: 1 },
        { food_id: 14, category_id: 1,  food_name: "Aloo Tikki",             description: "Crispy potato patties seasoned with cumin and coriander, served with green chutney and tamarind sauce", price: 120, image: "Aloo Tikki.jpg", portion_weight: "250g", is_veg: 1, rating: 4.5, is_featured: 0, status: 1 },
        { food_id: 15, category_id: 1,  food_name: "Dahi Bhalla",            description: "Soft lentil dumplings soaked in chilled yoghurt, topped with tamarind chutney and sev", price: 150, image: "Dahi Bhallah.jpg", portion_weight: "250g", is_veg: 1, rating: 4.6, is_featured: 0, status: 1 },
        { food_id: 16, category_id: 6,  food_name: "Dum Biryani",            description: "Aromatic Basmati rice layered with garden vegetables, yogurt, saffron, mint, and pure ghee.", price: 220, image: "Dum biryani.jpg", portion_weight: "300g", is_veg: 1, rating: 4.4, is_featured: 0, status: 1 },
        { food_id: 17, category_id: 6,  food_name: "Jeera Rice",             description: "Steamed long-grain basmati rice tempered with cumin seeds and fresh coriander in desi ghee", price: 160, image: "jerra rice .jpg", portion_weight: "300g", is_veg: 1, rating: 4.3, is_featured: 0, status: 1 },
        { food_id: 19, category_id: 8,  food_name: "Royal Punjabi Thali",    description: "Extravagant brass platter with Paneer Tikka, Dal Makhani, Paneer Gravy, Veg Biryani, Butter Naan, Lassi, and Gulab Jamun.", price: 549, image: "Royal Punjabi.jpg", portion_weight: "", is_veg: 1, rating: 4.9, is_featured: 3, status: 1 },
        { food_id: 20, category_id: 8,  food_name: "Mini Punjabi Thali",     description: "Hearty platter with Paneer Makhani, Dal Tadka, Mixed Veg Sabzi, Butter Naan, Rice, Curd, and Gulab Jamun.", price: 349, image: "mini punjabi  thali.jpg", portion_weight: "", is_veg: 1, rating: 4.6, is_featured: 2, status: 1 },
        { food_id: 21, category_id: 9,  food_name: "Gulab Jamun",            description: "Soft, golden-brown khoya dumplings fried to perfection and soaked in warm rose-cardamom sugar syrup.", price: 120, image: "Gulab jamun.jpg", portion_weight: "150g", is_veg: 1, rating: 4.8, is_featured: 1, status: 1 },
        { food_id: 22, category_id: 9,  food_name: "Rasmalai",               description: "Soft chenna patties soaked in chilled saffron-infused rabri with cardamom, pistachios, and almonds.", price: 140, image: "Rasmalai.jpg", portion_weight: "150g", is_veg: 1, rating: 4.7, is_featured: 0, status: 1 },
        { food_id: 23, category_id: 9,  food_name: "Kheer",                  description: "Creamy slow-cooked rice pudding with saffron, cardamom, pistachios and rose water", price: 110, image: "Kheer.jpg", portion_weight: "150g", is_veg: 1, rating: 4.6, is_featured: 0, status: 1 },
        { food_id: 24, category_id: 9,  food_name: "Gajar Halwa",            description: "Grated red carrots slow-simmered in milk, desi ghee, sugar, and cardamom, topped with nuts.", price: 130, image: "Gajae Halwa .jpg", portion_weight: "150g", is_veg: 1, rating: 4.7, is_featured: 0, status: 1 },
        { food_id: 25, category_id: 10, food_name: "Punjabi Lassi",          description: "Traditional churned whole-milk yogurt with sugar, rose water, malai, and crushed nuts.", price: 110, image: "lassi.jpg", portion_weight: "", is_veg: 1, rating: 4.9, is_featured: 0, status: 1 },
        { food_id: 26, category_id: 10, food_name: "Mango Lassi",            description: "Alphonso mango pulp, thick curd, and cardamom whipped smooth and topped with pistachios and saffron.", price: 130, image: "mango_lassi.jpg", portion_weight: "", is_veg: 1, rating: 4.8, is_featured: 0, status: 1 },
        { food_id: 27, category_id: 10, food_name: "Masala Chaas",           description: "Traditional churned buttermilk infused with roasted cumin, black salt, coriander, and ginger.", price: 80, image: "chass.jpeg", portion_weight: "", is_veg: 1, rating: 4.5, is_featured: 0, status: 1 },
        { food_id: 28, category_id: 2,  food_name: "Sarson Da Saag",         description: "Mustard greens, spinach, and bathua slow-cooked with spices and topped with homemade white butter.", price: 240, image: "sarson da saag.jpg", portion_weight: "300g", is_veg: 1, rating: 4.5, is_featured: 2, status: 1 },
        { food_id: 29, category_id: 2,  food_name: "Chana Masala",           description: "Bold, tangy Punjabi-style chickpea curry with dried pomegranate seeds and house spice blend", price: 210, image: "chana_masala.jpg", portion_weight: "300g", is_veg: 1, rating: 4.6, is_featured: 0, status: 1 },
        { food_id: 31, category_id: 11, food_name: "Family Combo (4 Pax)",   description: "Paneer Butter Masala, Dal Tadka, 8 Garlic Naans, Jeera Rice, 4 Lassi, and 4 Rasmalai.", price: 999, image: "Family Thali.png", portion_weight: "", is_veg: 1, rating: 4.9, is_featured: 1, status: 1 },
        { food_id: 32, category_id: 11, food_name: "Couple Combo",           description: "Paneer butter masala + Dal tadka + 4 Garlic naan + Jeera rice + 2 Lassi + 2 Rasmalai", price: 649, image: "couple-combo.jpeg", portion_weight: "", is_veg: 1, rating: 4.8, is_featured: 0, status: 1 }
    ];

    var FALLBACK_REVIEWS = [
        { feedback_id: 1, full_name: "Simran Kaur",    dish_name: "Royal Punjabi Thali",    rating: 5, comments: "Felt like a royal feast! Every dish was rich, authentic and beautifully presented. Best thali I have had outside Punjab." },
        { feedback_id: 2, full_name: "Arjun Mehta",    dish_name: "Paneer Butter Masala",   rating: 5, comments: "Incredibly creamy and flavourful. The service was warm and the ambience made the whole evening special." },
        { feedback_id: 3, full_name: "Neha Gupta",     dish_name: "Dal Makhani",            rating: 4, comments: "Smoky, buttery and comforting. Portion size was generous. Will definitely come back with family." },
        { feedback_id: 4, full_name: "Rohit Sharma",   dish_name: "Amritsari Chole Kulche", rating: 5, comments: "Tasted just like the streets of Amritsar. Loved the tangy chole and the soft, buttery kulche. Pure nostalgia!" },
        { feedback_id: 5, full_name: "Priya Kapoor",   dish_name: "Shahi Paneer",           rating: 5, comments: "The shahi paneer was melt-in-the-mouth! Rich, creamy, and absolutely divine. The garlic naan paired perfectly." },
        { feedback_id: 6, full_name: "Manpreet Singh", dish_name: "Family Combo",           rating: 5, comments: "Ordered the family combo for a get-together. Everything was fresh, flavourful and hot. The lassi was divine!" }
    ];

    function esc(str) {
        return String(str == null ? "" : str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    function isConfigured() {
        return Boolean(cfg.url && cfg.anonKey && cfg.anonKey !== "YOUR_SUPABASE_ANON_KEY");
    }

    function rest(path, options) {
        options = options || {};
        var headers = {
            "apikey": cfg.anonKey,
            "Authorization": "Bearer " + cfg.anonKey,
            "Content-Type": "application/json"
        };
        if (options.prefer) {
            headers["Prefer"] = options.prefer;
        }
        return fetch(cfg.url.replace(/\/$/, "") + "/rest/v1/" + path, {
            method: options.method || "GET",
            headers: headers,
            body: options.body ? JSON.stringify(options.body) : undefined
        }).then(function (r) {
            if (!r.ok) {
                return r.text().then(function (t) {
                    throw new Error(t || ("HTTP " + r.status));
                });
            }
            var ct = r.headers.get("content-type") || "";
            return ct.indexOf("application/json") !== -1 ? r.json() : null;
        });
    }

    function getAvatar(name) {
        var clean = String(name || "User").trim();
        var parts = clean.split(/\s+/);
        var initials = parts.length >= 2
            ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
            : clean.slice(0, 2).toUpperCase();
        var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">'
            + '<rect width="100" height="100" rx="50" fill="#D4AF37"/>'
            + '<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#111111" font-size="38" font-weight="bold" font-family="sans-serif">' + esc(initials) + '</text>'
            + '</svg>';
        return "data:image/svg+xml;charset=utf-8," + encodeURIComponent(svg);
    }

    function renderNavbar(active) {
        var items = [
            ["index.html", "home", "Home"],
            ["menu.html", "menu", "Menu"],
            ["about.html", "about", "About"],
            ["gallery.html", "gallery", "Gallery"],
            ["reservation.html", "reservation", "Reservation"],
            ["review.html", "review", "Reviews"],
            ["contact.html", "contact", "Contact"]
        ];
        var linksHtml = items.map(function (it) {
            var cls = it[1] === active ? ' class="active"' : "";
            return '<li><a href="' + it[0] + '"' + cls + '>' + it[2] + "</a></li>";
        }).join("");

        return '' +
            '<nav class="navbar" id="main-navbar">' +
                '<a href="index.html" class="logo" style="display:flex; align-items:center; gap:10px; text-decoration:none;">' +
                    '<img src="images/logo.png" onerror="this.src=\'images/logo.jpg\'" alt="The Taste of Punjab" style="width:46px; height:46px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">' +
                    '<span>The Taste <span>of Punjab</span></span>' +
                '</a>' +
                '<ul class="nav-links" id="nav-links">' + linksHtml + '</ul>' +
                '<div class="nav-icons">' +
                    '<button type="button" id="theme-toggle" class="theme-toggle" title="Toggle dark / light mode" aria-label="Toggle Theme">' +
                        '<span class="theme-icon-light">&#9728;</span>' +
                        '<span class="theme-icon-dark">&#9790;</span>' +
                    '</button>' +
                    '<a href="cart.html" title="Cart" id="cart-icon-link">&#xf07a;<span class="cart-count" id="cart-count">0</span></a>' +
                '</div>' +
                '<div class="nav-toggle" id="nav-toggle">&#9776;</div>' +
            '</nav>';
    }

    function renderFooter() {
        return '' +
            '<footer>' +
                '<div class="footer-grid">' +
                    '<div>' +
                        '<a href="index.html" class="logo brand-font" style="display:inline-flex; align-items:center; gap:12px; font-size:24px; color:var(--gold); text-decoration:none;">' +
                            '<img src="images/logo.jpg" alt="The Taste of Punjab Logo" style="width:55px; height:55px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">' +
                            '<span>The Taste <span style="color:var(--white);">of Punjab</span></span>' +
                        '</a>' +
                        '<p style="margin-top:16px; max-width:300px; line-height:1.85; font-size:14px; color:var(--text-muted);">A royal 100% pure vegetarian Punjabi dining experience — where authentic tradition meets five-star luxury.</p>' +
                        '<div class="social-icons">' +
                            '<a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>' +
                            '<a href="#" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>' +
                            '<a href="https://wa.me/911234567890" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>' +
                            '<a href="#" title="YouTube"><i class="fa-brands fa-youtube"></i></a>' +
                        '</div>' +
                    '</div>' +
                    '<div>' +
                        '<h4>Quick Links</h4>' +
                        '<a href="index.html">Home</a><br>' +
                        '<a href="menu.html">Our Menu</a><br>' +
                        '<a href="about.html">About Us</a><br>' +
                        '<a href="gallery.html">Gallery</a><br>' +
                        '<a href="reservation.html">Reserve Table</a><br>' +
                        '<a href="review.html">Reviews</a><br>' +
                        '<a href="contact.html">Contact</a>' +
                    '</div>' +
                    '<div>' +
                        '<h4><i class="fa-solid fa-clock" style="margin-right:8px;"></i>Opening Hours</h4>' +
                        '<p><strong style="color:var(--gold);">Mon - Fri</strong><br>11:00 AM - 11:00 PM</p>' +
                        '<p style="margin-top:10px;"><strong style="color:var(--gold);">Sat - Sun</strong><br>10:00 AM - 12:00 AM</p>' +
                        '<p style="margin-top:14px; color:var(--gold); font-size:13px;"><i class="fa-solid fa-phone"></i> &nbsp;+91 12345 67890</p>' +
                        '<p style="margin-top:6px; font-size:13px;"><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> &nbsp;Model Town, Ludhiana, Punjab</p>' +
                    '</div>' +
                    '<div>' +
                        '<h4>Newsletter</h4>' +
                        '<p>Subscribe for royal offers, new menu launches, and festive specials.</p>' +
                        '<form class="newsletter-form" id="newsletter-form" onsubmit="return false;">' +
                            '<input type="email" placeholder="Your email address" required>' +
                            '<button type="submit"><i class="fa-solid fa-paper-plane"></i></button>' +
                        '</form>' +
                        '<p style="margin-top:16px; font-size:12.5px; color:var(--text-muted);"><i class="fa-solid fa-shield-halved" style="color:var(--gold);"></i> Powered by Supabase</p>' +
                    '</div>' +
                '</div>' +
                '<div class="footer-bottom">&copy; ' + new Date().getFullYear() + ' <strong style="color:var(--gold);">The Taste of Punjab</strong>. All Rights Reserved. &nbsp;|&nbsp; Crafted with <i class="fa-solid fa-heart" style="color:#A61E22;"></i> for Punjabi cuisine lovers.</div>' +
            '</footer>' +
            '<div id="lightbox"><span class="close-lightbox"><i class="fa-solid fa-xmark"></i></span><img id="lightbox-img" src="" alt="Gallery Preview"></div>';
    }

    function initShell(activePage) {
        var navTarget = document.getElementById("site-nav");
        if (navTarget) navTarget.innerHTML = renderNavbar(activePage);
        var footTarget = document.getElementById("site-footer");
        if (footTarget) footTarget.innerHTML = renderFooter();
    }

    function enrichFoods(categories, foods) {
        var catMap = {};
        categories.forEach(function (c) {
            catMap[c.category_id] = c;
        });
        return foods.map(function (f) {
            var c = catMap[f.category_id] || { category_name: "Special", category_slug: "special" };
            return Object.assign({}, f, {
                category_name: f.category_name || c.category_name,
                category_slug: f.category_slug || c.category_slug
            });
        });
    }

    function getMenuData() {
        if (!isConfigured()) {
            return Promise.resolve({
                source: "fallback",
                categories: FALLBACK_CATEGORIES.slice(),
                foods: enrichFoods(FALLBACK_CATEGORIES, FALLBACK_FOODS)
            });
        }
        return Promise.all([
            rest("categories?select=*&order=category_id.asc"),
            rest("food_items?select=*&status=eq.1&order=food_id.desc")
        ]).then(function (res) {
            var cats = Array.isArray(res[0]) && res[0].length ? res[0] : FALLBACK_CATEGORIES;
            var foods = Array.isArray(res[1]) && res[1].length ? res[1] : FALLBACK_FOODS;
            return { source: "supabase", categories: cats, foods: enrichFoods(cats, foods) };
        }).catch(function () {
            return {
                source: "fallback",
                categories: FALLBACK_CATEGORIES.slice(),
                foods: enrichFoods(FALLBACK_CATEGORIES, FALLBACK_FOODS)
            };
        });
    }

    function getReviews(limit) {
        if (!isConfigured()) {
            var list = FALLBACK_REVIEWS.slice();
            return Promise.resolve(limit ? list.slice(0, limit) : list);
        }
        var q = "feedback?select=*&status=eq.Approved&order=created_at.desc" + (limit ? "&limit=" + limit : "");
        return rest(q).then(function (rows) {
            return Array.isArray(rows) && rows.length ? rows : (limit ? FALLBACK_REVIEWS.slice(0, limit) : FALLBACK_REVIEWS);
        }).catch(function () {
            return limit ? FALLBACK_REVIEWS.slice(0, limit) : FALLBACK_REVIEWS;
        });
    }

    function insertRow(table, payload) {
        if (!isConfigured()) {
            return Promise.resolve({ mode: "demo", data: payload });
        }
        return rest(table, {
            method: "POST",
            prefer: "return=representation",
            body: payload
        }).then(function (rows) {
            return { mode: "supabase", data: Array.isArray(rows) ? rows[0] : rows };
        });
    }

    function renderFoodCard(f) {
        var price = parseFloat(f.price || 0).toFixed(2);
        var weightHtml = f.portion_weight && String(f.portion_weight).trim() !== ""
            ? '<div style="margin-bottom:8px;"><span class="weight-badge"><i class="fa-solid fa-weight-hanging"></i> ' + esc(f.portion_weight) + '</span></div>'
            : "";
        return '' +
            '<div class="food-card reveal active" ' +
                'data-category="' + esc(f.category_slug) + '" ' +
                'data-name="' + esc(f.food_name) + '" ' +
                'data-price="' + esc(f.price) + '" ' +
                'data-rating="' + esc(f.rating) + '" ' +
                'data-id="' + esc(f.food_id) + '" ' +
                'data-image="' + esc(f.image) + '" ' +
                'data-desc="' + esc(f.description) + '" ' +
                'data-catname="' + esc(f.category_name) + '">' +
                '<div class="img-wrap">' +
                    '<img src="images/' + esc(f.image) + '" loading="lazy" data-filename="' + esc(f.image) + '" onerror="this.src=\'images/logo.jpg\'" alt="' + esc(f.food_name) + '">' +
                    (f.is_veg ? '<span class="veg-badge">100% Veg</span>' : "") +
                    '<span class="rating"><i class="fa-solid fa-star"></i> ' + esc(f.rating) + '</span>' +
                    '<button type="button" class="quick-view-btn">Quick View</button>' +
                '</div>' +
                '<div class="content">' +
                    '<div class="cat-label">' + esc(f.category_name) + '</div>' +
                    '<h3>' + esc(f.food_name) + '</h3>' +
                    '<p class="desc">' + esc(f.description) + '</p>' +
                    weightHtml +
                    '<div class="card-footer">' +
                        '<span class="price">&#8377;' + price + '</span>' +
                        '<button type="button" class="add-cart-btn btn-ripple" data-id="' + esc(f.food_id) + '" data-name="' + esc(f.food_name) + '" data-price="' + esc(f.price) + '" data-image="' + esc(f.image) + '">Add to Cart</button>' +
                    '</div>' +
                '</div>' +
            '</div>';
    }

    function renderSpecialCard(s) {
        var price = parseFloat(s.price || 0).toFixed(2);
        var desc = String(s.description || "");
        var shortDesc = desc.length > 80 ? desc.slice(0, 80) + "..." : desc;
        return '' +
            '<div class="special-mini-card reveal active">' +
                '<div class="smc-img-wrap">' +
                    '<img src="images/' + esc(s.image) + '" loading="lazy" onerror="this.src=\'images/logo.jpg\'" alt="' + esc(s.food_name) + '">' +
                    '<span class="tag-chip"><i class="fa-solid fa-star"></i> Special</span>' +
                '</div>' +
                '<div class="smc-body">' +
                    '<div class="cat-label">' + esc(s.category_name) + '</div>' +
                    '<h3>' + esc(s.food_name) + '</h3>' +
                    '<p class="desc">' + esc(shortDesc) + '</p>' +
                    (s.portion_weight ? '<div style="margin-bottom:10px;"><span class="weight-badge"><i class="fa-solid fa-weight-hanging"></i> ' + esc(s.portion_weight) + '</span></div>' : "") +
                    '<div class="smc-footer">' +
                        '<span class="price">&#8377;' + price + '</span>' +
                        '<button type="button" class="btn btn-primary btn-ripple add-cart-btn" data-id="' + esc(s.food_id) + '" data-name="' + esc(s.food_name) + '" data-price="' + esc(s.price) + '" data-image="' + esc(s.image) + '"><i class="fa-solid fa-cart-plus"></i> Add</button>' +
                    '</div>' +
                '</div>' +
            '</div>';
    }

    function renderTestimonialCard(rev) {
        var stars = "";
        var r = parseInt(rev.rating || 5, 10);
        for (var i = 1; i <= 5; i++) {
            stars += '<i class="fa-' + (i <= r ? "solid" : "regular") + ' fa-star"></i>';
        }
        return '' +
            '<div class="testimonial-card reveal active">' +
                '<div class="quote-icon">&ldquo;</div>' +
                '<div class="stars">' + stars + '</div>' +
                '<p class="review-text">' + esc(rev.comments) + '</p>' +
                '<div class="reviewer">' +
                    '<img src="' + getAvatar(rev.full_name) + '" alt="' + esc(rev.full_name) + '">' +
                    '<div><strong>' + esc(rev.full_name) + '</strong><span>' + esc(rev.dish_name || "Loyal Customer") + '</span></div>' +
                '</div>' +
            '</div>';
    }

    function bindGlobalInteractions() {
        // Quick view delegation (works for dynamically rendered cards)
        document.addEventListener("click", function (e) {
            var qv = e.target.closest ? e.target.closest(".quick-view-btn") : null;
            if (qv) {
                e.stopPropagation();
                var card = qv.closest(".food-card");
                var modal = document.getElementById("food-modal");
                if (!card || !modal) return;
                var img = card.querySelector(".img-wrap img");
                document.getElementById("modal-img").src = img ? img.src : "images/logo.jpg";
                document.getElementById("modal-name").textContent = card.getAttribute("data-name") || "";
                document.getElementById("modal-desc").textContent = card.getAttribute("data-desc") || "";
                document.getElementById("modal-price").textContent = "\u20B9" + parseFloat(card.getAttribute("data-price") || 0).toFixed(2);
                document.getElementById("modal-cat").textContent = card.getAttribute("data-catname") || "";
                var mCart = document.getElementById("modal-add-cart");
                if (mCart) {
                    mCart.setAttribute("data-id", card.getAttribute("data-id") || "");
                    mCart.setAttribute("data-name", card.getAttribute("data-name") || "");
                    mCart.setAttribute("data-price", card.getAttribute("data-price") || "0");
                    mCart.setAttribute("data-image", card.getAttribute("data-image") || "");
                }
                modal.classList.add("open");
                return;
            }

            // Lightbox open on gallery items
            var gi = e.target.closest ? e.target.closest(".gallery-item") : null;
            if (gi && gi.querySelector("img")) {
                var lb = document.getElementById("lightbox");
                var lbImg = document.getElementById("lightbox-img");
                if (lb && lbImg) {
                    lbImg.src = gi.querySelector("img").src;
                    lb.classList.add("active");
                    lb.style.display = "flex";
                }
            }

            // Lightbox close
            if (e.target.closest && (e.target.closest(".close-lightbox") || e.target.id === "lightbox")) {
                var lbBox = document.getElementById("lightbox");
                if (lbBox) {
                    lbBox.classList.remove("active");
                    lbBox.style.display = "none";
                }
            }
        });

        // Hero slideshow
        var slides = document.querySelectorAll(".hero-slide");
        var dots = document.querySelectorAll(".slider-dot");
        if (slides.length > 1) {
            var idx = 0;
            function showSlide(n) {
                idx = (n + slides.length) % slides.length;
                for (var i = 0; i < slides.length; i++) {
                    slides[i].classList.toggle("active", i === idx);
                    if (dots[i]) dots[i].classList.toggle("active", i === idx);
                }
            }
            for (var d = 0; d < dots.length; d++) {
                (function (i) {
                    dots[i].addEventListener("click", function () { showSlide(i); });
                })(d);
            }
            setInterval(function () { showSlide(idx + 1); }, 5000);
        }
    }

    window.TopApp = {
        config: cfg,
        isConfigured: isConfigured,
        esc: esc,
        initShell: initShell,
        getMenuData: getMenuData,
        getReviews: getReviews,
        insertRow: insertRow,
        renderFoodCard: renderFoodCard,
        renderSpecialCard: renderSpecialCard,
        renderTestimonialCard: renderTestimonialCard,
        bindGlobalInteractions: bindGlobalInteractions
    };
})();
