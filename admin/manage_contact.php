<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Contact Messages";
$base_path = "../";
$current_admin_page = "contact";

// Add is_read column if it doesn't exist (migration safety)
mysqli_query($conn, "ALTER TABLE contact_messages ADD COLUMN IF NOT EXISTS is_read TINYINT(1) NOT NULL DEFAULT 0");

// Mark as read
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $mid = (int) $_GET['read'];
    mysqli_query($conn, "UPDATE contact_messages SET is_read = 1 WHERE message_id = $mid");
    header("Location: manage_contact.php");
    exit;
}

// Delete message
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $mid = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE message_id = $mid");
    header("Location: manage_contact.php");
    exit;
}

$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Contact Messages</h2>
            <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
        </div>

        <?php if (mysqli_num_rows($messages) === 0): ?>
        <div style="text-align:center; padding:80px 0; color:var(--text-muted);">
            <span style="font-size:56px; color:var(--gold); opacity:0.3; margin-bottom:20px; display:inline-block;">&#9993;</span>
            <p>No messages yet.</p>
        </div>
        <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while ($msg = mysqli_fetch_assoc($messages)): ?>
                    <tr style="<?php echo !$msg['is_read'] ? 'background:rgba(212,175,55,0.05);' : ''; ?>">
                        <td>
                            <?php if (!$msg['is_read']): ?>
                                <span style="display:inline-block;width:8px;height:8px;background:var(--gold);border-radius:50%;margin-right:6px;"></span>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($msg['full_name']); ?>
                        </td>
                        <td><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" style="color:var(--gold);"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                        <td><?php echo htmlspecialchars($msg['subject'] ?: '—'); ?></td>
                        <td style="max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?php echo htmlspecialchars($msg['message']); ?>">
                            <?php echo htmlspecialchars(substr($msg['message'], 0, 80)) . (strlen($msg['message']) > 80 ? '...' : ''); ?>
                        </td>
                        <td><?php echo date("d M Y, h:i A", strtotime($msg['created_at'])); ?></td>
                        <td>
                            <?php if ($msg['is_read']): ?>
                                <span class="status-badge status-approved">Read</span>
                            <?php else: ?>
                                <span class="status-badge status-pending">Unread</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!$msg['is_read']): ?>
                                <a href="?read=<?php echo $msg['message_id']; ?>" class="action-btn action-approve">Mark Read</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $msg['message_id']; ?>"
                               class="action-btn action-delete"
                               onclick="return confirm('Delete this message permanently?')">Delete</a>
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
