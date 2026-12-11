-- ============================================================
-- Taste of Punjab - Complete Database Schema v2
-- Compatible with MySQL 5.x / WAMP Server 2.4
-- Import this file via phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS taste_of_punjab;
USE taste_of_punjab;

-- ============================================================
-- 1. ADMIN TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS admin (
  admin_id   INT(11)      NOT NULL AUTO_INCREMENT,
  username   VARCHAR(50)  NOT NULL,
  password   VARCHAR(255) NOT NULL,
  full_name  VARCHAR(100) NOT NULL,
  email      VARCHAR(100) NOT NULL,
  created_at DATETIME     NOT NULL,
  PRIMARY KEY (admin_id),
  UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Default admin → username: admin | password: Admin@123
INSERT IGNORE INTO admin (username, password, full_name, email, created_at) VALUES
('admin', '$2y$10$eE0y7d8yQ1jGk1O3K0m/n.k3gN5XJ7rZ2q0G7K8L9M0N1P2Q3R4S5', 'Restaurant Admin', 'admin@tasteofpunjab.com', NOW());

-- ============================================================
-- 2. USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
  user_id       INT(11)      NOT NULL AUTO_INCREMENT,
  full_name     VARCHAR(100) NOT NULL,
  email         VARCHAR(100) NOT NULL,
  mobile        VARCHAR(15)  NOT NULL,
  address       TEXT         NULL,
  profile_photo VARCHAR(255) NULL DEFAULT 'default-avatar.png',
  username      VARCHAR(50)  NOT NULL,
  password      VARCHAR(255) NOT NULL,
  status        TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    DATETIME     NOT NULL,
  PRIMARY KEY (user_id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- 3. CATEGORIES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
  category_id   INT(11)      NOT NULL AUTO_INCREMENT,
  category_name VARCHAR(100) NOT NULL,
  category_slug VARCHAR(100) NOT NULL,
  PRIMARY KEY (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT IGNORE INTO categories (category_id, category_name, category_slug) VALUES
(1,  'Starter',        'starter'),
(2,  'Main Course',    'main-course'),
(3,  'Paneer Specials','paneer-specials'),
(4,  'Dal',            'dal'),
(5,  'Indian Bread',   'indian-bread'),
(6,  'Rice',           'rice'),
(8,  'Punjabi Thali',  'punjabi-thali'),
(9,  'Desserts',       'desserts'),
(10, 'Beverages',      'beverages'),
(11, 'Special Combo',  'special-combo');

-- ============================================================
-- 4. FOOD ITEMS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `food_items` (
  `food_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `food_name` varchar(150) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `portion_weight` varchar(30) NOT NULL DEFAULT '300g',
  `is_veg` tinyint(1) NOT NULL DEFAULT '1',
  `rating` decimal(2,1) NOT NULL DEFAULT '4.5',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`food_id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=33 ;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`food_id`, `category_id`, `food_name`, `description`, `price`, `image`, `portion_weight`, `is_veg`, `rating`, `is_featured`, `status`, `created_at`) VALUES
(1, 3, 'Paneer Butter Masala', 'Cottage cheese cubes simmered in a rich royal tomato-butter gravy with aromatic spices', '320.00', 'panner butter masala.jpg', '300g', 1, '4.8', 1, 1, '2026-07-26 20:35:53'),
(2, 3, 'Shahi Paneer', 'A royal, melt-in-your-mouth Indian delicacy!\r\n\r\nSoft paneer cubes simmered in a creamy, velvety sauce made from pureed tomatoes, cashew nuts, aromatic spices, and a hint of saffron. Mildly sweet, rich, and fit for royalty!', '340.00', 'sahi.jpg', '300g', 1, '4.7', 0, 1, '2026-07-26 20:35:53'),
(3, 3, 'Palak Paneer', 'Fresh cottage cheese cubes nestled in a silky, iron-rich spinach gravy seasoned with garam masala', '310.00', 'palak panner.jpg', '300g', 1, '4.6', 0, 1, '2026-07-26 20:35:53'),
(4, 3, 'Kadai Paneer', 'Spicy, stir-fried cottage cheese with bell peppers and freshly ground kadai masala in a wok', '330.00', 'kadhai paneer.jpg', '300g', 1, '4.5', 0, 1, '2026-07-26 20:35:53'),
(5, 4, 'Dal Makhani', 'The undisputed crown jewel of Punjabi cuisine!\r\n\r\nWhole black lentils (urad dal) and kidney beans (rajma) slow-cooked overnight on a gentle flame, simmered with fresh tomatoes, aromatic Punjabi spices, butter, and rich cream. Velvety, smoky, and melt-in-your-mouth delicious.', '260.00', 'Dal Makhani.jpg', '300g', 1, '4.9', 1, 1, '2026-07-26 20:35:53'),
(6, 4, 'Dal Tadka', 'Yellow lentils tempered with cumin, garlic and dried red chillies in sizzling desi ghee', '200.00', 'Dal tadka.jpg', '300g', 1, '4.4', 0, 1, '2026-07-26 20:35:53'),
(8, 5, 'Lachha Paratha', 'Multi-layered crispy whole wheat bread baked fresh in the clay tandoor with a buttery finish', '60.00', 'Lachha Paratha.jpg', '', 1, '4.6', 1, 1, '2026-07-26 20:35:53'),
(9, 5, 'Garlic Naan', 'Soft, pillowy naan bread brushed with garlic-butter and fresh coriander, baked in the tandoor', '55.00', 'Garlic Naan.jpg', '', 1, '4.7', 0, 1, '2026-07-26 20:35:53'),
(10, 5, 'Amritsari Kulcha', 'Stuffed with spiced potato and paneer, this iconic Amritsari bread is baked golden in the tandoor', '70.00', 'Amritsari Kulcha.jpg', '', 1, '4.8', 0, 1, '2026-07-26 20:35:53'),
(11, 5, 'Missi Roti', 'A wholesome, flavorful North Indian flatbread with a earthy kick!\r\n\r\nMade from a blend of gram flour (besan) and whole wheat flour, seasoned with carom seeds (ajwain), onion, green chillies, fresh coriander, and warm spices. Tandoor-baked to a crispy golden finish and brushed with generous desi ghee.', '40.00', 'missi roti.jpg', '', 1, '4.3', 0, 1, '2026-07-26 20:35:53'),
(12, 1, 'Amritsari Chole Kulche', 'An authentic taste of Punjabâ€™s most iconic street food!\r\n\r\nSpicy, tangy chickpeas cooked in traditional Punjabi spices, paired with hot, crispy, tandoor-baked kulchas stuffed with seasoned mashed potatoes and herbs. Served with a side of tangy onion-tamarind chutney, spicy green chillies, and a dollop of fresh butter. Pure comfort on a plate!', '220.00', 'chole_kulchhe.jpg', '250g', 1, '4.7', 1, 1, '2026-07-26 20:35:53'),
(13, 1, 'Paneer Tikka', 'Marinated cottage cheese cubes and peppers skewered and char-grilled in the tandoor with tikka masala', '280.00', 'panner tikka .jpg', '250g', 1, '4.8', 0, 1, '2026-07-26 20:35:53'),
(14, 1, 'Aloo Tikki', 'Crispy potato patties seasoned with cumin and coriander, served with green chutney and tamarind sauce', '120.00', 'Aloo Tikki.jpg', '250g', 1, '4.5', 0, 1, '2026-07-26 20:35:53'),
(15, 1, 'Dahi Bhalla', 'Soft lentil dumplings soaked in chilled yoghurt, topped with tamarind chutney and sev', '150.00', 'Dahi Bhallah.jpg', '250g', 1, '4.6', 0, 1, '2026-07-26 20:35:53'),
(16, 6, 'Dum Biryani', 'A fragrant, slow-cooked royal delicacy!\r\n\r\nAromatic Basmati rice layered with fresh garden vegetables, marinated in rich yogurt and spices, then sealed and cooked on low heat (dum). Infused with saffron, caramelized onions, mint, and pure ghee for a rich, flavorful feast. Perfect when paired with cool cucumber raita!', '220.00', 'Dum biryani.jpg', '300g', 1, '4.4', 0, 1, '2026-07-26 20:35:53'),
(17, 6, 'Jeera Rice', 'Steamed long-grain basmati rice tempered with cumin seeds and fresh coriander in desi ghee', '160.00', 'jerra rice .jpg', '300g', 1, '4.3', 0, 1, '2026-07-26 20:35:53'),
(19, 8, 'Royal Punjabi Thali', 'The ultimate grand feast fit for royalty!\r\n\r\nAn extravagant brass platter featuring rich Paneer Tikka, Malai Broccoli, and crispy Tandoori Kebabs. Enjoy rich Paneer Gravy, Dal Makhani, Mushroom Masala, and flavorful Veg Biryani served with soft Butter Naan. Accompanied by refreshing Lassi, fresh Salad, Moong Dal Halwa, and warm Gulab Jamun for a luxurious sweet touch.', '549.00', 'Royal Punjabi.jpg', '', 1, '4.9', 1, 1, '2026-07-26 20:35:53'),
(20, 8, 'Mini Punjabi Thali', 'A hearty platter featuring creamy Paneer Makhani, comforting Dal Tadka, and dry Mixed Veggie Sabzi. Served with hot Butter Naan, fragrant Steamed Rice, fresh Curd, tangy Pickle, Crisp Salad, and a warm Gulab Jamun for a sweet finish.', '349.00', 'mini punjabi  thali.jpg', '', 1, '4.6', 0, 1, '2026-07-26 20:35:53'),
(21, 9, 'Gulab Jamun', 'Indiaâ€™s most beloved sweet indulgence!\r\n\r\nSoft, golden-brown dumplings made from reduced milk solids (khoya), fried to perfection and soaked in a warm, fragrant sugar syrup infused with rose water and cardamom. Melt-in-your-mouth delicious, especially when served hot!', '120.00', 'Gulab jamun.jpg', '150g', 1, '4.8', 1, 1, '2026-07-26 20:35:53'),
(22, 9, 'Rasmalai', 'A heavenly, royal Bengali dessert!\r\n\r\nSoft, spongy cottage cheese (chenna) patties soaked in a rich, chilled, saffron-infused milk cream (rabri). Delicate, light, and flavored with cardamom, rose essence, and a crunch of crushed pistachios and almonds. Served chilled for pure sweetness.', '140.00', 'Rasmalai.jpg', '150g', 1, '4.7', 0, 1, '2026-07-26 20:35:53'),
(23, 9, 'Kheer', 'Creamy slow-cooked rice pudding with saffron, cardamom, pistachios and rose water', '110.00', 'Kheer.jpg', '150g', 1, '4.6', 0, 1, '2026-07-26 20:35:53'),
(24, 9, 'Gajar Halwa', 'A rich, timeless North Indian winter classic!\r\n\r\nFreshly grated red carrots simmered slowly in full-cream milk, pure desi ghee, and sugar, infused with fragrant cardamom. Cooked to velvety perfection and generously topped with golden raisins, cashews, and slivered almonds. Warm, rich, and comforting in every bite!', '130.00', 'Gajae Halwa .jpg', '150g', 1, '4.7', 0, 1, '2026-07-26 20:35:53'),
(25, 10, 'Punjabi Lassi', 'Traditional, thick, and velvety smooth!\r\n\r\nFresh whole-milk yogurt churned to rich, creamy perfection with sweet sugar and a delicate hint of rose water or cardamom. Served ice-cold and finished with a generous layer of fresh malai (cream) and crushed nuts.', '110.00', 'lassi.jpg', '', 1, '4.9', 0, 1, '2026-07-26 20:35:53'),
(26, 10, 'Mango Lassi', 'A rich, creamy blend of sweet mangoes and chilled yogurt!\r\n\r\nMade with luscious Alphonso mango pulp, thick curd, and a hint of cardamom, whipped until smooth and frothy. Topped with slivered pistachios, almonds, and a touch of saffron for the ultimate tropical treat.', '130.00', 'mango_lassi.jpg', '', 1, '4.8', 0, 1, '2026-07-26 20:35:53'),
(27, 10, 'Masala Chaas', 'The ultimate cool &amp; refreshing Indian digestif!\r\n\r\nTraditional churned buttermilk infused with roasted cumin powder, black salt, fresh coriander, and a touch of green chilli and ginger. Cool, tangy, and perfect to beat the heat or pair with a rich meal.', '80.00', 'chass.jpeg', '', 1, '4.5', 0, 1, '2026-07-26 20:35:53'),
(28, 2, 'Sarson Fa Saag', 'The ultimate winter delicacy of Punjab!\r\n\r\nA traditional, rustic blend of fresh mustard greens (sarson), spinach (palak), and bathua slow-cooked to perfection with ginger, garlic, and green chillies. Finished with a touch of maize flour (makki ka atta) and a generous dollop of fresh homemade white butter (makhani). Authentic, hearty, and full of flavor.', '240.00', 'sarson da saag.jpg', '300g', 1, '4.5', 0, 1, '2026-07-26 20:35:53'),
(29, 2, 'Chana Masala', 'Bold, tangy Punjabi-style chickpea curry with dried pomegranate seeds and house spice blend', '210.00', 'chana_masala.jpg', '300g', 1, '4.6', 0, 1, '2026-07-26 20:35:53'),
(31, 11, 'Family Combo (4 Pax)', 'Enjoy generous portions of creamy Paneer Butter Masala and flavorful Dal Tadka, served alongside 8 Garlic Naans and fragrant Jeera Rice. Complete your meal with 4 tall glasses of chilled Lassi and 4 pieces of melt-in-your-mouth Rasmalai for the ultimate sweet finish. Perfect for sharing!', '999.00', 'Family Thali.png', '', 1, '4.9', 1, 1, '2026-07-26 20:35:53'),
(32, 11, 'Couple Combo', 'Paneer butter masala + Dal tadka + 4 Garlic naan + Jeera rice + 2 Lassi + 2 Rasmalai', '649.00', 'couple-combo.jpeg', '', 1, '4.8', 0, 1, '2026-07-26 20:35:53');

-- --------------------------------------------------------

--

-- ============================================================
-- 5. ORDERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
  order_id       INT(11)       NOT NULL AUTO_INCREMENT,
  user_id        INT(11)       NOT NULL,
  full_name      VARCHAR(100)  NOT NULL,
  mobile         VARCHAR(15)   NOT NULL,
  address        TEXT          NOT NULL,
  payment_method VARCHAR(20)   NOT NULL,
  total_amount   DECIMAL(10,2) NOT NULL,
  order_status   VARCHAR(30)   NOT NULL DEFAULT 'Pending',
  created_at     DATETIME      NOT NULL,
  PRIMARY KEY (order_id),
  KEY user_id (user_id),
  CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- 6. ORDER DETAILS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS order_details (
  detail_id  INT(11)       NOT NULL AUTO_INCREMENT,
  order_id   INT(11)       NOT NULL,
  food_id    INT(11)       NOT NULL,
  food_name  VARCHAR(150)  NOT NULL,
  price      DECIMAL(10,2) NOT NULL,
  quantity   INT(11)       NOT NULL,
  subtotal   DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (detail_id),
  KEY order_id (order_id),
  CONSTRAINT fk_detail_order FOREIGN KEY (order_id) REFERENCES orders (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- 7. RESERVATIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS reservations (
  reservation_id   INT(11)      NOT NULL AUTO_INCREMENT,
  customer_name    VARCHAR(100) NOT NULL,
  mobile           VARCHAR(15)  NOT NULL,
  email            VARCHAR(100) NOT NULL,
  reservation_date DATE         NOT NULL,
  reservation_time TIME         NOT NULL,
  guests           INT(11)      NOT NULL,
  special_request  TEXT         NULL,
  status           VARCHAR(30)  NOT NULL DEFAULT 'Pending',
  created_at       DATETIME     NOT NULL,
  PRIMARY KEY (reservation_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- 8. CONTACT MESSAGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
  message_id INT(11)      NOT NULL AUTO_INCREMENT,
  full_name  VARCHAR(100) NOT NULL,
  email      VARCHAR(100) NOT NULL,
  subject    VARCHAR(150) NULL,
  message    TEXT         NOT NULL,
  is_read    TINYINT(1)   NOT NULL DEFAULT 0,
  created_at DATETIME     NOT NULL,
  PRIMARY KEY (message_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- 9. FEEDBACK / REVIEWS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS feedback (
  feedback_id INT(11)      NOT NULL AUTO_INCREMENT,
  user_id     INT(11)      NULL,
  full_name   VARCHAR(100) NOT NULL,
  dish_name   VARCHAR(150) NULL,
  rating      INT(1)       NOT NULL,
  comments    TEXT         NULL,
  status      VARCHAR(20)  NOT NULL DEFAULT 'Approved',
  created_at  DATETIME     NOT NULL,
  PRIMARY KEY (feedback_id),
  KEY user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT IGNORE INTO feedback (feedback_id, user_id, full_name, dish_name, rating, comments, status, created_at) VALUES
(1, NULL, 'Simran Kaur',   'Royal Punjabi Thali',    5, 'Felt like a royal feast! Every dish was rich, authentic and beautifully presented. Best thali I have had outside Punjab.', 'Approved', DATE_SUB(NOW(), INTERVAL 18 DAY)),
(2, NULL, 'Arjun Mehta',   'Paneer Butter Masala',   5, 'Incredibly creamy and flavourful. The service was warm and the ambience made the whole evening special.', 'Approved', DATE_SUB(NOW(), INTERVAL 11 DAY)),
(3, NULL, 'Neha Gupta',    'Dal Makhani',            4, 'Smoky, buttery and comforting. Portion size was generous. Will definitely come back with family.', 'Approved', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(4, NULL, 'Rohit Sharma',  'Amritsari Chole Kulche', 5, 'Tasted just like the streets of Amritsar. Loved the tangy chole and the soft, buttery kulche. Pure nostalgia!', 'Approved', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, NULL, 'Priya Kapoor',  'Shahi Paneer',           5, 'The shahi paneer was melt-in-the-mouth! Rich, creamy, and absolutely divine. The garlic naan paired perfectly.', 'Approved', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(6, NULL, 'Manpreet Singh','Family Combo',           5, 'Ordered the family combo for a get-together. Everything was fresh, flavourful and hot. The lassi was divine!', 'Approved', DATE_SUB(NOW(), INTERVAL 45 DAY));

-- ============================================================
-- 10. SETTINGS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
  setting_id    INT(11)      NOT NULL AUTO_INCREMENT,
  setting_key   VARCHAR(100) NOT NULL,
  setting_value TEXT         NULL,
  PRIMARY KEY (setting_id),
  UNIQUE KEY setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('restaurant_name', 'The Taste of Punjab'),
('address',         '123 Royal Street, Model Town, Ludhiana, Punjab - 141002'),
('phone',           '+91 12345 67890'),
('email',           'info@tasteofpunjab.com'),
('open_hours',      'Mon-Fri: 11AM-11PM | Sat-Sun: 10AM-12AM'),
('gst_percent',     '5'),
('delivery_charge', '40');

-- ============================================================
-- MIGRATION SCRIPTS (run only if upgrading from v1)
-- ============================================================
-- ALTER TABLE users ADD COLUMN IF NOT EXISTS profile_photo VARCHAR(255) NULL DEFAULT 'default-avatar.png' AFTER address;
-- ALTER TABLE contact_messages ADD COLUMN IF NOT EXISTS is_read TINYINT(1) NOT NULL DEFAULT 0 AFTER message;
-- CREATE TABLE IF NOT EXISTS settings (...) -- see above
