<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Manage Reviews";
$base_path = "../";
$current_admin_page = "reviews";

if (isset($_GET['action']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'approve') {
        mysqli_query($conn, "UPDATE reviews SET is_approved = 1 WHERE review_id = $id");
    } elseif ($_GET['action'] == 'hide') {
        mysqli_query($conn, "UPDATE reviews SET is_approved = 0 WHERE review_id = $id");
    } elseif ($_GET['action'] == 'delete') {
        mysqli_query($conn, "DELETE FROM reviews WHERE review_id = $id");
    }
    header("Location: manage_reviews.php?msg=updated");
    exit;
}

$reviews = mysqli_query($conn, "SELECT r.*, u.full_name, u.email FROM reviews r JOIN users u ON r.user_id = u.user_id ORDER BY r.created_at DESC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Manage Reviews</h2>
            <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">Review updated successfully.</div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($reviews) === 0): ?>
            <div style="text-align:center; padding:60px 0; color:var(--text-muted);">
                <p>No reviews found.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>Customer</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($reviews)): ?>
                        <tr>
                            <td style="font-weight:600;"><?php echo htmlspecialchars($r['full_name']); ?></td>
                            <td style="color:var(--gold); font-size:12px;">
                                <?php 
                                for($i=1; $i<=5; $i++){
                                    if($i <= $r['rating']) echo '&#9733;';
                                    else echo '&#9734;';
                                }
                                ?>
                            </td>
                            <td style="max-width:250px; font-size:13px; line-height:1.5;">
                                "<?php echo htmlspecialchars($r['review_text']); ?>"
                            </td>
                            <td style="font-size:12px;"><?php echo date("d M Y", strtotime($r['created_at'])); ?></td>
                            <td><?php echo $r['is_approved'] ? '<span class="status-badge status-approved">Public</span>' : '<span class="status-badge status-hidden">Hidden</span>'; ?></td>
                            <td>
                                <?php if ($r['is_approved']): ?>
                                    <a href="?action=hide&id=<?php echo $r['review_id']; ?>" class="action-btn action-edit" title="Hide from public site">&#9432;</a>
                                <?php else: ?>
                                    <a href="?action=approve&id=<?php echo $r['review_id']; ?>" class="action-btn action-approve" title="Approve & Show on site">&#10004;</a>
                                <?php endif; ?>
                                <a href="?action=delete&id=<?php echo $r['review_id']; ?>" class="action-btn action-delete" onclick="return confirm('Delete this review permanently?')" title="Delete">&#10006;</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
