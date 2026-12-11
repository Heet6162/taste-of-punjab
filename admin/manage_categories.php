<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Manage Categories";
$base_path = "../";
$current_admin_page = "categories";

// Handle Delete
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id = (int)$_GET['del'];
    // Check if category is used
    $check = mysqli_query($conn, "SELECT 1 FROM food_items WHERE category_id = $id LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        $msg_error = "Cannot delete category because it contains food items.";
    } else {
        mysqli_query($conn, "DELETE FROM categories WHERE category_id = $id");
        header("Location: manage_categories.php?msg=deleted");
        exit;
    }
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_cat'])) {
    $id = (int)$_POST['category_id'];
    $name = clean_input($conn, $_POST['category_name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    if ($id > 0) {
        mysqli_query($conn, "UPDATE categories SET category_name='$name', category_slug='$slug' WHERE category_id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO categories (category_name, category_slug) VALUES ('$name', '$slug')");
    }
    header("Location: manage_categories.php?msg=saved");
    exit;
}

$categories = mysqli_query($conn, "SELECT c.*, (SELECT COUNT(*) FROM food_items WHERE category_id = c.category_id) as item_count FROM categories c ORDER BY category_name ASC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Manage Categories</h2>
            <div class="top-actions">
                <button type="button" class="btn btn-primary btn-sm btn-ripple" onclick="openCatModal(0, '')">+ Add Category</button>
                <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">Category <?php echo $_GET['msg']; ?> successfully.</div>
        <?php endif; ?>
        <?php if(isset($msg_error)): ?>
            <div class="alert alert-error"><?php echo $msg_error; ?></div>
        <?php endif; ?>

        <div style="max-width:800px;">
            <table class="data-table">
                <thead>
                    <tr><th>ID</th><th>Category Name</th><th>Slug</th><th>Food Items</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                    <tr>
                        <td><?php echo $c['category_id']; ?></td>
                        <td style="font-weight:600; color:var(--gold);"><?php echo htmlspecialchars($c['category_name']); ?></td>
                        <td><?php echo htmlspecialchars($c['category_slug']); ?></td>
                        <td><?php echo $c['item_count']; ?> items</td>
                        <td>
                            <button class="action-btn action-edit" onclick="openCatModal(<?php echo $c['category_id']; ?>, '<?php echo addslashes($c['category_name']); ?>')">&#9998; Edit</button>
                            <a href="?del=<?php echo $c['category_id']; ?>" class="action-btn action-delete" onclick="return confirm('Delete this category?')">&#10006;</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="cat-modal">
    <div class="modal-box" style="display:block; padding:30px; max-width:400px;">
        <button class="modal-close" onclick="document.getElementById('cat-modal').classList.remove('open')">&#10006;</button>
        <h3 style="margin-bottom:20px; color:var(--gold);" id="cm-title">Add Category</h3>
        <form method="POST" action="manage_categories.php">
            <input type="hidden" name="category_id" id="cm-id" value="0">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" id="cm-name" required>
            </div>
            <button type="submit" name="save_cat" class="btn btn-primary btn-ripple btn-full mt-10">Save Category</button>
        </form>
    </div>
</div>

<script src="../assets/js/main.js"></script>
<script>
function openCatModal(id, name) {
    document.getElementById('cat-modal').classList.add('open');
    document.getElementById('cm-id').value = id;
    document.getElementById('cm-name').value = name;
    document.getElementById('cm-title').innerText = id === 0 ? "Add Category" : "Edit Category";
}
</script>
</body>
</html>
