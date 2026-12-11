<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Edit Food";
$base_path = "../";
$current_admin_page = "food";

$food_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error_msg = "";

$food_result = mysqli_query($conn, "SELECT * FROM food_items WHERE food_id = $food_id LIMIT 1");
if (!$food_result || mysqli_num_rows($food_result) === 0) {
    header("Location: manage_food.php");
    exit;
}
$food = mysqli_fetch_assoc($food_result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id    = (int) $_POST['category_id'];
    $food_name      = clean_input($conn, $_POST['food_name']);
    $description    = clean_input($conn, $_POST['description']);
    $price          = floatval($_POST['price']);
    $portion_weight = clean_input($conn, $_POST['portion_weight']);
    $is_veg         = isset($_POST['is_veg']) ? 1 : 0;
    $rating         = floatval($_POST['rating']);
    $is_feat        = isset($_POST['is_featured']) ? 1 : 0;
    $is_today       = isset($_POST['is_today']) ? 2 : 0;
    $is_featured    = $is_feat + $is_today;
    $status         = isset($_POST['status']) ? 1 : 0;
    $image_name = $food['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0 && $_FILES['image']['size'] > 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'webp');
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image_name = 'food_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../images/' . $image_name);
        }
    }

    if ($food_name == '' || $price <= 0) {
        $error_msg = "Please fill all required fields.";
    } else {
        $sql = "UPDATE food_items SET category_id=$category_id, food_name='$food_name', description='$description',
                price=$price, portion_weight='$portion_weight', image='$image_name', is_veg=$is_veg, rating=$rating, is_featured=$is_featured, status=$status
                WHERE food_id = $food_id";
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
        <h2 style="margin-bottom:30px;">Edit Food Item</h2>

        <div class="form-wrap wide">
            <?php if ($error_msg): ?><div class="alert alert-error"><?php echo $error_msg; ?></div><?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Food Name</label>
                        <input type="text" name="food_name" value="<?php echo htmlspecialchars($food['food_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <?php mysqli_data_seek($categories, 0); while ($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?php echo $c['category_id']; ?>" <?php echo $c['category_id']==$food['category_id']?'selected':''; ?>><?php echo htmlspecialchars($c['category_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?php echo htmlspecialchars($food['description']); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price (&#8377;)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $food['price']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Portion Weight</label>
                        <select name="portion_weight">
                            <?php
                            $weights = array('150g','250g','300g','400g','500g','750g','1 kg','1.5 kg','2 kg');
                            foreach ($weights as $w) {
                                $sel = (isset($food['portion_weight']) && $food['portion_weight'] === $w) ? 'selected' : '';
                                echo "<option value=\"$w\" $sel>$w</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Rating (0-5)</label>
                        <input type="number" step="0.1" max="5" min="0" name="rating" value="<?php echo $food['rating']; ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Replace Image (optional)</label>
                    <input type="file" name="image" accept="image/*">
                    <img src="../assets/images/food/<?php echo htmlspecialchars($food['image']); ?>" onerror="this.src='https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=100&q=80'" style="width:70px; margin-top:10px; border-radius:8px;">
                </div>
                <div class="form-row">
                    <div class="form-group"><label><input type="checkbox" name="is_veg" <?php echo $food['is_veg']?'checked':''; ?>> Vegetarian</label></div>
                    <div class="form-group"><label><input type="checkbox" name="is_featured" <?php echo ($food['is_featured']==1 || $food['is_featured']==3)?'checked':''; ?>> Featured Menu</label></div>
                    <div class="form-group"><label><input type="checkbox" name="is_today" <?php echo ($food['is_featured']==2 || $food['is_featured']==3)?'checked':''; ?>> Today Special (Show on Homepage)</label></div>
                </div>
                <div class="form-group"><label><input type="checkbox" name="status" <?php echo $food['status']?'checked':''; ?>> Active (visible on site)</label></div>
                <button type="submit" class="btn btn-primary btn-ripple">Update Food Item</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
