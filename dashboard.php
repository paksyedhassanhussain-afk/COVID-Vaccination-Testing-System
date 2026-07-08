<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkAdmin();

$admin_id = $_SESSION['user_id'];
$sql = "SELECT COUNT(*) as total FROM patient";
$result = $conn->query($sql);
$total_patients = $result->fetch_assoc()['total'];

$sql = "SELECT COUNT(*) as total FROM hospital WHERE status='approved'";
$result = $conn->query($sql);
$approved_hospitals = $result->fetch_assoc()['total'];

$sql = "SELECT COUNT(*) as total FROM hospital WHERE status='pending'";
$result = $conn->query($sql);
$pending_hospitals = $result->fetch_assoc()['total'];

$sql = "SELECT COUNT(*) as total FROM test_request";
$result = $conn->query($sql);
$total_tests = $result->fetch_assoc()['total'];

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - COVID-19 Portal</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
<?php include '../includes/Admin_mobile.php'; ?>
<!-- Desktop Navbar -->
<nav class="navbar">

    <div class="logo">

        <a href="dashboard.php">

            <i class="bi bi-speedometer2"></i>

            Admin Dashboard

        </a>

    </div>

    <ul class="nav-links">

        <li>
            <a href="patients.php">
                <i class="bi bi-people-fill"></i>
                Patients
            </a>
        </li>

        <li>
            <a href="hospitals.php">
                <i class="bi bi-hospital-fill"></i>
                Hospitals
            </a>
        </li>

        <li>
            <a href="vaccines.php">
                <i class="bi bi-shield-plus"></i>
                Vaccines
            </a>
        </li>

        <li>
            <a href="reports.php">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                Reports
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
        </li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            Welcome, <?php echo $_SESSION['username']; ?> 👋
        </h1>

        <p>
            Manage hospitals, patients, vaccines and reports from one secure dashboard.
        </p>

    </div>

    <div class="dashboard-date">

        <i class="bi bi-calendar-event"></i>

        <?php echo date("d M Y"); ?>

    </div>

</div>

    <div class="container">
        <div class="grid">
<div class="card dashboard-card">

    <div class="card-icon">
        <i class="bi bi-people-fill"></i>
    </div>

    <h3>Total Patients</h3>

    <h1 class="dashboard-number">
        <?php echo $total_patients; ?>
    </h1>

    <a href="patients.php" class="btn">
        <i class="bi bi-eye-fill"></i>
        View Patients
    </a>

</div>

<div class="card dashboard-card">

    <div class="card-icon">
        <i class="bi bi-hospital-fill"></i>
    </div>

    <h3>Approved Hospitals</h3>

    <h1 class="dashboard-number">
        <?php echo $approved_hospitals; ?>
    </h1>

    <a href="hospitals.php" class="btn btn-success">
        <i class="bi bi-building"></i>
        View Hospitals
    </a>

</div>

<div class="card dashboard-card">

    <div class="card-icon">
        <i class="bi bi-hourglass-split"></i>
    </div>

    <h3>Pending Hospitals</h3>

    <h1 class="dashboard-number">
        <?php echo $pending_hospitals; ?>
    </h1>

    <a href="hospitals.php" class="btn btn-danger">
        <i class="bi bi-check2-square"></i>
        Approve / Reject
    </a>

</div>

<div class="card dashboard-card">

    <div class="card-icon">
        <i class="bi bi-clipboard2-pulse-fill"></i>
    </div>

    <h3>Total Tests</h3>

    <h1 class="dashboard-number">
        <?php echo $total_tests; ?>
    </h1>

    <a href="reports.php" class="btn btn-success">
        <i class="bi bi-file-earmark-bar-graph-fill"></i>
        View Reports
    </a>

</div>
        </div>

        <div class="card">
            <div class="card-title">Quick Actions</div>
            <ul style="margin-left: 20px; line-height: 2;">
                <li><a href="patients.php">View All Patient Details</a></li>
                <li><a href="hospitals.php">Manage Hospital Approvals</a></li>
                <li><a href="vaccines.php">Manage Vaccine List</a></li>
                <li><a href="reports.php">Generate Reports (Date/Week/Month Wise)</a></li>
                <li><a href="test_reports.php">COVID-19 Test Reports</a></li>
            </ul>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Admin Panel </p>
    </footer>
</body>
</html>
