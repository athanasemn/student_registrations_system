<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../Models/db.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['error'] = "Invalid user ID!";
    header("Location: dashboard.php?page=users");
    exit();
}

$stmt = $connect->prepare("SELECT * FROM L4_SOD_B WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    $_SESSION['error'] = "User not found!";
    header("Location: dashboard.php?page=users");
    exit();
}
?>

<h3 style="margin-bottom: 1.5rem;">Edit User</h3>

<div class="form-container">
    <form action="../Controllers/EditController.php?id=<?php echo $id; ?>" method="POST">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="form-group">
            <label for="sector">Sector</label>
            <select id="sector" name="sector" class="form-control" required>
                <option value="mmp" <?php echo $user['sector'] == 'mmp' ? 'selected' : ''; ?>>MMP (Marketing)</option>
                <option value="nit" <?php echo $user['sector'] == 'nit' ? 'selected' : ''; ?>>NIT (IT)</option>
                <option value="sod" <?php echo $user['sector'] == 'sod' ? 'selected' : ''; ?>>SOD (Finance)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="password">New Password (leave blank to keep current)</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password">
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" name="update" class="btn btn-primary" style="padding: 0.85rem 2rem;">
                💾 Update User
            </button>
            <a href="dashboard.php?page=users" class="btn" style="background: var(--gray-light); color: var(--dark);">
                Cancel
            </a>
        </div>
    </form>
</div>