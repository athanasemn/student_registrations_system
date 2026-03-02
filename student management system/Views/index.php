<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">🎓 Student System</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        </nav>
    </header>
    
    <section class="hero">
        <h1>Welcome to Our Student Registration System</h1>
        <p>Our system helps manage student registrations easily and efficiently. Students can register online, administrators can manage records, and everything is stored securely.</p>
        <a href="register.php" class="btn btn-primary">Get Started</a>
        <a href="login.php" class="btn btn-secondary">Admin Login</a>
    </section>
    
    <section class="section">
        <h2>System Features</h2>
        <div class="features">
            <div class="feature-box">
                <h3>📋 Easy Registration</h3>
                <p>Students can register quickly using a simple online form.</p>
            </div>
            <div class="feature-box">
                <h3>🗂 Manage Records</h3>
                <p>Admin can view, edit, and delete student information.</p>
            </div>
            <div class="feature-box">
                <h3>🔐 Secure Data</h3>
                <p>All student data is securely stored in the database.</p>
            </div>
            <div class="feature-box">
                <h3>⚡ Fast & Responsive</h3>
                <p>Modern design that works perfectly on mobile and desktop.</p>
            </div>
        </div>
    </section>
    
    <footer>
        © <?php echo date("Y"); ?> Student Registration System | All Rights Reserved
    </footer>
</body>
</html>