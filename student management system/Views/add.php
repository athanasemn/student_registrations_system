<h3 style="margin-bottom: 1.5rem;">Add New User</h3>

<div class="form-container">
    <form action="../Controllers/AddController.php" method="POST">
        <div class="form-group">
            <label for="username">Full Name</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Enter full name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="form-group">
            <label for="sector">Select Sector</label>
            <select id="sector" name="sector" class="form-control" required>
                <option value="">-- Choose Sector --</option>
                <option value="mmp">MMP </option>
                <option value="nit">NIT </option>
                <option value="sod">SOD </option>
            </select>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" name="add" class="btn btn-primary" style="padding: 0.85rem 2rem;">
                ➕ Add User
            </button>
            <a href="dashboard.php?page=users" class="btn" style="background: var(--gray-light); color: var(--dark);">
                Cancel
            </a>
        </div>
    </form>
</div>