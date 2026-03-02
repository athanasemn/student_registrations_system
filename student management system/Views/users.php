<?php
require_once __DIR__ . "/../Models/db.php";

// Get all users
$result = $connect->query("SELECT * FROM L4_SOD_B ORDER BY id DESC");
$total_users = $result->num_rows;
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h3 style="font-size: 1.3rem;">All Users (<?php echo $total_users; ?>)</h3>
    <a href="dashboard.php?page=add" class="btn btn-primary">
        <span>➕</span> Add New User
    </a>
</div>

<?php if ($total_users > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Sector</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div style="width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                            <?php echo strtoupper(substr($row['username'], 0, 1)); ?>
                        </div>
                        <?php echo htmlspecialchars($row['username']); ?>
                    </div>
                </td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                    <span class="badge badge-primary">
                        <?php echo strtoupper(htmlspecialchars($row['sector'])); ?>
                    </span>
                </td>
                <td>
                    <div class="action-group">
                        <a href="dashboard.php?page=edit&id=<?php echo $row['id']; ?>" class="btn btn-edit">
                            ✏️ Edit
                        </a>
                        <a href="../Controllers/delete.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('Are you sure you want to delete this user?')">
                            🗑️ Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="empty-state">
        <div class="icon">👥</div>
        <h4>No users found</h4>
        <p>Get started by adding your first user</p>
        <a href="dashboard.php?page=add" class="btn btn-primary" style="margin-top: 1rem;">Add User</a>
    </div>
<?php endif; ?>