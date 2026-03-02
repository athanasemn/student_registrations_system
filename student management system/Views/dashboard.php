<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page = $_GET['page'] ?? 'home';

// Get user data
$user_name = $_SESSION['user_name'] ?? 'User';
$user_sector = $_SESSION['user_sector'] ?? 'N/A';
$user_initial = strtoupper(substr($user_name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">Students Dashboard</div>
            </div>
            
            <div class="user-profile">
                <div class="avatar"><?php echo $user_initial; ?></div>
                <div class="user-info">
                    <h4><?php echo htmlspecialchars($user_name); ?></h4>
                    <p><?php echo htmlspecialchars($user_sector); ?></p>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="dashboard.php?page=home" class="<?php echo $page == 'home' ? 'active' : ''; ?>">
                            <span class="icon">📊</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="dashboard.php?page=users" class="<?php echo $page == 'users' ? 'active' : ''; ?>">
                            <span class="icon">👥</span>
                            <span>Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="dashboard.php?page=add" class="<?php echo $page == 'add' ? 'active' : ''; ?>">
                            <span class="icon">➕</span>
                            <span>Add User</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <a href="../Controllers/Logout.php" class="logout-btn">
                <span class="icon">🚪</span>
                <span>Logout</span>
            </a>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h2>
                        <?php
                        switch($page) {
                            case 'home': echo 'Dashboard Overview'; break;
                            case 'users': echo 'User Management'; break;
                            case 'add': echo 'Add New User'; break;
                            case 'edit': echo 'Edit User'; break;
                            default: echo 'Dashboard';
                        }
                        ?>
                    </h2>
                    <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
                <div class="date-badge">
                    <?php echo date('l, F j, Y'); ?>
                </div>
            </div>
            
            <!-- Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">❌</span>
                    <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <!-- Content -->
            <div class="content-card">
                <div class="card-body">
                    <?php
                    $file = __DIR__ . "/$page.php";
                    
                    if (file_exists($file)) {
                        include $file;
                    } else {
                        // Default dashboard home with stats
                        require_once __DIR__ . "/../Models/db.php";
                        
                        // Get counts
                        $total_users = $connect->query("SELECT COUNT(*) as count FROM l4_sod_b")->fetch_assoc()['count'];
                        ?>
                        
                        <!-- Stats Grid -->
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon">👥</div>
                                <div class="stat-info">
                                    <h3>Total Users</h3>
                                    <div class="stat-number"><?php echo $total_users; ?></div>
                                    <div class="stat-change">Registered users</div>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon">📧</div>
                                <div class="stat-info">
                                    <h3>Sectors</h3>
                                    <div class="stat-number">3</div>
                                    <div class="stat-change">MMP, NIT, SOD</div>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon">🕒</div>
                                <div class="stat-info">
                                    <h3>Last Login</h3>
                                    <div class="stat-number">Today</div>
                                    <div class="stat-change"><?php echo date('h:i A'); ?></div>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon">⚡</div>
                                <div class="stat-info">
                                    <h3>System Status</h3>
                                    <div class="stat-number">Active</div>
                                    <div class="stat-change">All systems operational</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recent Activity -->
                        <h3 style="margin: 2rem 0 1rem;">Recent Users</h3>
                        <?php
                        $recent = $connect->query("SELECT username, email, sector FROM l4_sod_b ORDER BY id DESC LIMIT 5");
                        
                        if ($recent->num_rows > 0) {
                            echo '<table class="table">';
                            echo '<thead><tr><th>Name</th><th>Email</th><th>Sector</th></tr></thead>';
                            echo '<tbody>';
                            while ($row = $recent->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['username']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                echo '<td><span class="badge badge-primary">' . htmlspecialchars($row['sector']) . '</span></td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<div class="empty-state">';
                            echo '<div class="icon">👋</div>';
                            echo '<h4>No users yet</h4>';
                            echo '<p>Get started by adding your first user</p>';
                            echo '<a href="dashboard.php?page=add" class="btn btn-primary" style="margin-top: 1rem;">Add User</a>';
                            echo '</div>';
                        }
                        ?>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>