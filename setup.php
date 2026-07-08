<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - COVID-19 Portal</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<nav class="navbar">

    <div class="logo">

        <a href="index.php">

            <i class="bi bi-shield-check"></i>

            COVID-19 Portal

        </a>

    </div>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            Database Setup
        </h1>

        <p>
            Initialize the COVID-19 Vaccination & Testing System.
        </p>

    </div>

    <div class="dashboard-date">

        <i class="bi bi-calendar-event"></i>

        <?php echo date("d M Y"); ?>

    </div>

</div>

    <div class="container">
        <div class="card">
            <h2 style="text-align:center; margin-bottom:30px; color:#667eea;">

                <i class="bi bi-database-fill-check"></i>

                    Welcome to COVID-19 Vaccination & Testing System

            </h2>
            
            <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h2 style="text-align:center; margin-bottom:30px; color:#667eea;">

                    <i class="bi bi-database-fill-check"></i>

                        Welcome to COVID-19 Vaccination & Testing System

                </h2>
                <p>This application requires a database. Please follow these steps:</p>
                <br>
                <ol style="margin-left: 30px;">
                    <li><strong>Start XAMPP:</strong> Make sure Apache and MySQL services are running</li>
                    <li><strong>Create Database:</strong> Click the button below to create all required tables</li>
                    <li><strong>Add Admin User:</strong> Create your admin account to access admin panel</li>
                    <li><strong>Start Using:</strong> Register as Patient or Hospital and begin!</li>
                </ol>
            </div>

            <div style="text-align: center; margin: 40px 0;">
                <form action="setup_db.php" method="GET">
                   <button type="submit" class="btn btn-success" style="padding:15px 40px; font-size:1.1rem;">
                        <i class="bi bi-database-fill-add"></i>
                            Create Database Tables
                    </button>
                </form>
            </div>

            <hr>

            <h3>
                <i class="bi bi-person-plus-fill"></i>
                    Create Admin Account
            </h3>
            <form method="POST" action="admin_setup.php" class="form-container" style="margin-top: 30px; max-width: 500px;">
                <div class="form-group">
                    <label><i class="bi bi-person-fill"></i> Admin Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-envelope-fill"></i> Admin Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-person-badge-fill"></i> Admin Full Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-lock-fill"></i> Admin Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-shield-lock-fill"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-person-check-fill"></i>
                        Create Admin Account
                </button>
            </form>

            <div style="background: #e8f4f8; padding: 20px; border-radius: 8px; margin: 30px 0; border-left: 4px solid #667eea;">
                <h4>
                    <i class="bi bi-info-circle-fill"></i>
                        Default Access Information
                </h4>
                <ul style="margin-left: 20px;">
                    <li><strong>Admin:</strong> Access the admin panel with your created credentials</li>
                    <li><strong>Patient:</strong> Register a new account or use test account</li>
                    <li><strong>Hospital:</strong> Register hospital and wait for admin approval</li>
                </ul>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Setup Wizard</p>
    </footer>
</body>
</html>
