<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Manage Food Items";
$base_path = "../";
$current_admin_page = "food";

// Handle Delete
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id = (int)$_GET['del'];
    mysqli_query($conn, "DELETE FROM food_items WHERE food_id = $id");
    header("Location: manage_food.php?msg=deleted");
    exit;
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_food'])) {
    $id = (int)$_POST['food_id'];
    $cat_id = (int)$_POST['category_id'];
    $name = clean_input($conn, $_POST['food_name']);
    $desc = clean_input($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $portion_weight = clean_input($conn, $_POST['portion_weight']);
    $is_veg = (int)$_POST['is_veg'];
    $is_feat = (int)$_POST['is_featured'];
    $is_today = (int)$_POST['is_today'];
    $is_featured = $is_feat + $is_today;
    $status = (int)$_POST['status'];

    $image = $_POST['existing_image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== 4) { // 4 means NO file was uploaded
        if ($_FILES['image']['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                $image = 'food_' . time() . '.' . $ext;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../images/' . $image)) {
                    die("Failed to move uploaded file. Check folder permissions.");
                }
            } else {
                die("Invalid image format. Allowed: jpg, jpeg, png, webp.");
            }
        } else {
            die("Image upload error! Code: " . $_FILES['image']['error'] . " (If code is 1, the image is larger than PHP upload_max_filesize. Please try a smaller image under 2MB).");
        }
    }

    if ($id > 0) {
        $q = "UPDATE food_items SET category_id=$cat_id, food_name='$name', description='$desc', price=$price, portion_weight='$portion_weight', image='$image', is_veg=$is_veg, is_featured=$is_featured, status=$status WHERE food_id=$id";
    } else {
        $q = "INSERT INTO food_items (category_id, food_name, description, price, portion_weight, image, is_veg, is_featured, status, created_at) 
              VALUES ($cat_id, '$name', '$desc', $price, '$portion_weight', '$image', $is_veg, $is_featured, $status, NOW())";
    }
    mysqli_query($conn, $q);
    header("Location: manage_food.php?msg=saved");
    exit;
}

$foods = mysqli_query($conn, "SELECT f.*, c.category_name FROM food_items f JOIN categories c ON f.category_id = c.category_id ORDER BY f.food_id DESC");
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
$cat_options = '';
while($c = mysqli_fetch_assoc($categories)) {
    $cat_options .= '<option value="'.$c['category_id'].'">'.htmlspecialchars($c['category_name']).'</option>';
}

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Manage Food Items</h2>
            <div class="top-actions">
                <button type="button" class="btn btn-primary btn-sm btn-ripple" onclick="openFoodModal(0)">+ Add New Item</button>
                <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">Food item <?php echo $_GET['msg']; ?> successfully.</div>
        <?php endif; ?>

        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Type</th><th>Featured</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while ($f = mysqli_fetch_assoc($foods)): ?>
                    <tr>
                        <td><img src="../images/<?php echo $f['image']; ?>" style="width:40px;height:40px;object-fit:cover;border-radius:4px;" onerror="this.src='../assets/images/logo.jpg'"></td>
                        <td style="font-weight:600;"><?php echo htmlspecialchars($f['food_name']); ?></td>
                        <td><span style="font-size:10.5px;text-transform:uppercase;color:var(--text-muted);"><?php echo htmlspecialchars($f['category_name']); ?></span></td>
                        <td style="color:var(--gold);font-weight:700;">&#8377;<?php echo number_format($f['price'], 2); ?></td>
                        <td><?php echo $f['is_veg'] ? '<span style="color:var(--green);font-size:11px;font-weight:700;">&#9827; VEG</span>' : '<span style="color:var(--red);font-size:11px;font-weight:700;">NON-VEG</span>'; ?></td>
                        <td><?php echo $f['is_featured'] ? '<span style="color:var(--gold);">&#9733;</span> Yes' : '<span style="color:var(--text-faint);">No</span>'; ?></td>
                        <td><?php echo $f['status'] ? '<span class="status-badge status-approved">Active</span>' : '<span class="status-badge status-hidden">Hidden</span>'; ?></td>
                        <td>
                            <button class="action-btn action-edit" onclick='openFoodModal(<?php echo json_encode($f); ?>)'>&#9998; Edit</button>
                            <a href="?del=<?php echo $f['food_id']; ?>" class="action-btn action-delete" onclick="return confirm('Delete this food item?')">&#10006;</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Food Add/Edit Modal -->
<div class="modal-overlay" id="food-modal">
    <div class="modal-box" style="display:block; padding:30px; max-width:600px;">
        <button class="modal-close" onclick="document.getElementById('food-modal').classList.remove('open')">&#10006;</button>
        <h3 style="margin-bottom:20px; color:var(--gold);" id="fm-title">Add Food Item</h3>
        
        <form method="POST" action="manage_food.php" enctype="multipart/form-data">
            <input type="hidden" name="food_id" id="fm-id" value="0">
            <input type="hidden" name="existing_image" id="fm-image" value="">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Food Name</label>
                    <input type="text" name="food_name" id="fm-name" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" id="fm-cat" required>
                        <option value="">Select Category</option>
                        <?php echo $cat_options; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Price (&#8377;)</label>
                    <input type="number" step="0.01" name="price" id="fm-price" required>
                </div>
                <div class="form-group">
                    <label>Food Type</label>
                    <select name="is_veg" id="fm-veg">
                        <option value="1">100% Veg</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Portion (Grams)</label>
                    <select name="portion_weight" id="fm-weight">
                        <option value="150g">150g</option>
                        <option value="250g">250g</option>
                        <option value="300g" selected>300g</option>
                        <option value="400g">400g</option>
                        <option value="500g">500g</option>
                        <option value="750g">750g</option>
                        <option value="1 kg">1 kg</option>
                        <option value="1.5 kg">1.5 kg</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="fm-desc" style="min-height:70px;" required></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Featured Menu?</label>
                    <select name="is_featured" id="fm-feat">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Today Special?</label>
                    <select name="is_today" id="fm-today">
                        <option value="0">No</option>
                        <option value="2">Yes (Show on Homepage)</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="fm-status">
                        <option value="1">Active (Visible)</option>
                        <option value="0">Inactive (Hidden)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Food Image</label>
                <input type="file" name="image" accept="image/*">
                <small style="color:var(--text-muted);">Leave empty to keep existing image</small>
            </div>

            <button type="submit" name="save_food" class="btn btn-primary btn-ripple btn-full mt-10">Save Food Item</button>
        </form>
    </div>
</div>

<script src="../assets/js/main.js"></script>
<script>
function openFoodModal(data) {
    document.getElementById('food-modal').classList.add('open');
    if (data === 0) {
        document.getElementById('fm-title').innerText = "Add Food Item";
        document.getElementById('fm-id').value = "0";
        document.getElementById('fm-name').value = "";
        document.getElementById('fm-cat').value = "";
        document.getElementById('fm-feat').value = "0";
        document.getElementById('fm-today').value = "0";
        document.getElementById('fm-weight').value = "300g";
        document.getElementById('fm-name').value = "";
        document.getElementById('fm-price').value = "";
        document.getElementById('fm-desc').value = "";
        document.getElementById('fm-image').value = "";
    } else {
        document.getElementById('fm-title').innerText = "Edit Food Item";
        document.getElementById('fm-id').value = data.food_id;
        document.getElementById('fm-name').value = data.food_name;
        document.getElementById('fm-cat').value = data.category_id;
        document.getElementById('fm-price').value = data.price;
        document.getElementById('fm-desc').value = data.description;
        document.getElementById('fm-veg').value = data.is_veg;
        
        var feat = parseInt(data.is_featured);
        document.getElementById('fm-feat').value = (feat === 1 || feat === 3) ? 1 : 0;
        document.getElementById('fm-today').value = (feat === 2 || feat === 3) ? 2 : 0;
        
        document.getElementById('fm-weight').value = data.portion_weight ? data.portion_weight : "300g";
        document.getElementById('fm-status').value = data.status;
        document.getElementById('fm-image').value = data.image;
    }
}
</script>
</body>
</html>
