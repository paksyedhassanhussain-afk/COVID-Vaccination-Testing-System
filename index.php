<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVID-19 Vaccination & Testing System</title>

    <link rel="stylesheet" href="assets/style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php include 'includes/mobile_index_navbar.php'; ?>
    <nav class="navbar">

    <div class="logo">
        <a href="index.php">
            <i class="bi bi-shield-check"></i>
            COVID-19 Portal
        </a>
    </div>

    <ul class="nav-links">

        <?php if(isset($_SESSION['user_id'])): ?>

            <li>
                <a href="logout.php">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout (<?php echo $_SESSION['role']; ?>)
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="login.php">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </a>
            </li>

        <?php endif; ?>

    </ul>

</nav>

    <header class="hero">

    <div class="hero-content">

        <h1>
            COVID-19 Vaccination
            <br>
            & Testing System
        </h1>

        <p>
            Safe, Secure & Convenient Healthcare Management
        </p>

        <?php if(!isset($_SESSION['user_id'])): ?>

            <a href="login.php" class="btn hero-btn">
                <i class="bi bi-arrow-right-circle"></i>
                Get Started
            </a>

        <?php endif; ?>

    </div>

</header>

    <div class="container">
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="card">
                <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
                <p>You are logged in as: <strong><?php echo strtoupper($_SESSION['role']); ?></strong></p>
                <br>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn btn-success">Go to Admin Dashboard</a>
                <?php elseif($_SESSION['role'] == 'hospital'): ?>
                    <a href="hospital/dashboard.php" class="btn btn-success">Go to Hospital Dashboard</a>
                <?php elseif($_SESSION['role'] == 'patient'): ?>
                    <a href="patient/dashboard.php" class="btn btn-success">Go to Patient Dashboard</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="grid">
                <div class="card">

    <div class="card-icon">
        <i class="bi bi-person-circle"></i>
    </div>

    <h3>Patient Portal</h3>

    <p>
        Register or login to book vaccination appointments,
        request COVID-19 tests and view your health reports.
    </p>

    <a href="login.php?role=patient" class="btn">
        <i class="bi bi-box-arrow-in-right"></i>
        Login as Patient
    </a>

    <br><br>

    <a href="register.php?role=patient" class="btn btn-success">
        <i class="bi bi-person-plus"></i>
        Register as Patient
    </a>

</div>

               <div class="card">

    <div class="card-icon">
        <i class="bi bi-hospital"></i>
    </div>

    <h3>Hospital Portal</h3>

    <p>
        Register your hospital to manage appointments,
        update COVID-19 test results and serve patients efficiently.
    </p>

    <a href="login.php?role=hospital" class="btn">
        <i class="bi bi-box-arrow-in-right"></i>
        Login as Hospital
    </a>

    <br><br>

    <a href="register.php?role=hospital" class="btn btn-success">
        <i class="bi bi-building-add"></i>
        Register Hospital
    </a>

</div>

<div class="card">

    <div class="card-icon">
        <i class="bi bi-speedometer2"></i>
    </div>

    <h3>Administrator Portal</h3>

    <p>
        Access the administration panel to manage hospitals,
        patients, vaccines, appointments and system reports.
    </p>

    <a href="login.php?role=admin" class="btn">
        <i class="bi bi-shield-lock"></i>
        Admin Login
    </a>

</div>
            </div>

         <div class="card about-card">

    <h3>
        <i class="bi bi-info-circle"></i>
        About This Portal
    </h3>

    <p>
        This platform connects patients, hospitals and administrators
        through a centralized COVID-19 vaccination and testing system.
    </p>

    <ul class="feature-list">

        <li>
            <i class="bi bi-check-circle-fill"></i>
            Online registration for patients and hospitals
        </li>

        <li>
            <i class="bi bi-check-circle-fill"></i>
            Appointment booking and management
        </li>

        <li>
            <i class="bi bi-check-circle-fill"></i>
            COVID-19 test request and result tracking
        </li>

        <li>
            <i class="bi bi-check-circle-fill"></i>
            Vaccination schedules and status updates
        </li>

        <li>
            <i class="bi bi-check-circle-fill"></i>
            Comprehensive reporting system
        </li>

        <li>
            <i class="bi bi-check-circle-fill"></i>
            Real-time approval and rejection workflow
        </li>

    </ul>

</div>
        <?php endif; ?>
    </div>

   <footer class="footer">

    <p>
        © 2026 COVID-19 Vaccination & Testing System
    </p>

    <p>
        Secure • Reliable • Modern Healthcare Management
    </p>

</footer>
</body>
</html>
