<?php
// ============================================================
// Database Configuration - Taste of Punjab
// Uses mysqli (procedural style) for PHP 5.x / WAMP compatibility
// ============================================================

// WAMP 2.4 = PHP 5.4, which does NOT have password_hash()/password_verify()
// (those were only added in PHP 5.5). This polyfill fixes:
//   "Fatal error: Call to undefined function password_hash()"
// On newer PHP it does nothing and the native functions are used instead.
require_once __DIR__ . '/password_compat.php';

$DB_HOST = "127.0.0.1";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "taste_of_punjab";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Start session on every page that includes this file
if (session_id() == '') {
    session_start();
}

// Helper to generate offline vector SVG avatars instantly without external network calls
if (!function_exists('get_offline_avatar')) {
    function get_offline_avatar($name = 'User') {
        $name = trim($name);
        $initials = 'U';
        if (!empty($name)) {
            $parts = explode(' ', $name);
            if (count($parts) >= 2) {
                $initials = strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
            } else {
                $initials = strtoupper(substr($name, 0, 2));
            }
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">'
             . '<rect width="100" height="100" rx="50" fill="#D4AF37"/>'
             . '<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#111111" font-size="38" font-weight="bold" font-family="sans-serif">' . htmlspecialchars($initials) . '</text>'
             . '</svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}

// Simple helper to clean user input (PHP 5.x safe, no null-coalescing)
function clean_input($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

$check_admin = @mysqli_query($conn, "SELECT * FROM admin LIMIT 1");
if ($check_admin && mysqli_num_rows($check_admin) === 0) {
    @mysqli_query($conn, "INSERT INTO admin (username, password, full_name, email, created_at) VALUES ('admin', 'Admin@123', 'Restaurant Admin', 'admin@tasteofpunjab.com', NOW())");
}

// 2. Add portion_weight column if not exists
$col_check = @mysqli_query($conn, "SHOW COLUMNS FROM food_items LIKE 'portion_weight'");
if ($col_check && mysqli_num_rows($col_check) === 0) {
    @mysqli_query($conn, "ALTER TABLE food_items ADD COLUMN portion_weight VARCHAR(30) NOT NULL DEFAULT '300g'");
}

// 3. Remove Chinese category and its items
@mysqli_query($conn, "DELETE FROM food_items WHERE category_id IN (SELECT category_id FROM categories WHERE category_name = 'Chinese' OR category_slug = 'chinese')");
@mysqli_query($conn, "DELETE FROM categories WHERE category_name = 'Chinese' OR category_slug = 'chinese'");

// 4. Update Portion Weights by Category
// - Remove grams from Indian Bread, Beverages, Punjabi Thali, Special Combo
@mysqli_query($conn, "UPDATE food_items f JOIN categories c ON f.category_id = c.category_id SET f.portion_weight = '' WHERE c.category_name IN ('Indian Bread', 'Beverages', 'Punjabi Thali', 'Special Combo')");
// - Starters = 250g
@mysqli_query($conn, "UPDATE food_items f JOIN categories c ON f.category_id = c.category_id SET f.portion_weight = '250g' WHERE c.category_name IN ('Starter', 'Starters', 'Appetizers')");
// - Desserts = 150g
@mysqli_query($conn, "UPDATE food_items f JOIN categories c ON f.category_id = c.category_id SET f.portion_weight = '150g' WHERE c.category_name IN ('Desserts', 'Dessert')");

// 4. Auto-create reviews table if it doesn't exist
@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    rating INT NOT NULL DEFAULT 5,
    review_text TEXT,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 5. Clean up raw image paths stored in database so only filename remains
@mysqli_query($conn, "UPDATE food_items SET image = SUBSTRING_INDEX(image, '/', -1) WHERE image LIKE '%/%'");
@mysqli_query($conn, "UPDATE food_items SET image = SUBSTRING_INDEX(image, '\\\\', -1) WHERE image LIKE '%\\\\%'");

