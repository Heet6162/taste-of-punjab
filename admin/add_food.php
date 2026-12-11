<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Add Food";
$base_path = "../";
$current_admin_page = "food";

$msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id  = (int) $_POST['category_id'];
    $food_name     = clean_input($conn, $_POST['food_name']);
    $description   = clean_input($conn, $_POST['description']);
    $price         = floatval($_POST['price']);
    $portion_weight= clean_input($conn, $_POST['portion_weight']);
    $is_veg        = isset($_POST['is_veg']) ? 1 : 0;
    $rating        = floatval($_POST['rating']);
    $is_feat       = isset($_POST['is_featured']) ? 1 : 0;
    $is_today      = isset($_POST['is_today']) ? 2 : 0;
    $is_featured   = $is_feat + $is_today;

    $image_name = 'default-food.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== 4) {
        if ($_FILES['image']['error'] === 0) {
            $allowed = array('jpg', 'jpeg', 'png', 'webp');
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $image_name = 'food_' . time() . '.' . $ext;
                $upload_path = __DIR__ . '/../images/' . $image_name;
                move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
            } else {
                $error_msg = "Invalid image format. Allowed: jpg, jpeg, png, webp.";
            }
        } else {
            $error_msg = "Image upload error! Code: " . $_FILES['image']['error'] . " (If code is 1, the image is too large, try under 2MB).";
        }
    }

    if ($food_name == '' || $price <= 0) {
        $error_msg = "Please fill all required fields.";
    }

    if ($error_msg == '') {
        $sql = "INSERT INTO food_items (category_id, food_name, description, price, portion_weight, image, is_veg, rating, is_featured, status, created_at)
                VALUES ($category_id, '$food_name', '$description', $price, '$portion_weight', '$image_name', $is_veg, $rating, $is_featured, 1, NOW())";
        if (mysqli_query($conn, $sql)) {
            header("Location: manage_food.php");
            exit;
        } else {
            $error_msg = "Database error. Please try again.";
        }
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <h2 style="margin-bottom:30px;">Add New Food Item</h2>

        <div class="form-wrap wide">
            <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Food Name</label>
                        <input type="text" name="food_name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <?php mysqli_data_seek($categories, 0); while ($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price (&#8377;)</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Portion Weight (e.g. 250g, 500g, 1 kg)</label>
                        <select name="portion_weight">
                            <option value="150g">150g</option>
                            <option value="250g">250g</option>
                            <option value="300g" selected>300g</option>
                            <option value="400g">400g</option>
                            <option value="500g">500g</option>
                            <option value="750g">750g</option>
                            <option value="1 kg">1 kg</option>
                            <option value="1.5 kg">1.5 kg</option>
                            <option value="2 kg">2 kg</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Rating (0-5)</label>
                        <input type="number" step="0.1" max="5" min="0" name="rating" value="4.5">
                    </div>
                </div>
                <div class="form-group">
                    <label>Food Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-row">
                    <div class="form-group"><label><input type="checkbox" name="is_veg" checked> Vegetarian</label></div>
                    <div class="form-group"><label><input type="checkbox" name="is_featured"> Featured Menu</label></div>
                    <div class="form-group"><label><input type="checkbox" name="is_today"> Today Special (Show on Homepage)</label></div>
                </div>
                <button type="submit" class="btn btn-primary btn-ripple">Save Food Item</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
