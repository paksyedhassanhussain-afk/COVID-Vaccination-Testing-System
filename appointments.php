<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkHospital();

$hospital_id = $_SESSION['user_id'];

$sql = "SELECT a.*, p.name, p.email, p.phone 
        FROM appointment a 
        JOIN patient p ON a.patient_id = p.id 
        WHERE a.hospital_id=$hospital_id 
        ORDER BY a.appointment_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Hospital</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
<?php include '../includes/hospital_mobile.php'; ?>
<nav class="navbar">

    <div class="logo">
        <a href="dashboard.php">
            <i class="bi bi-hospital-fill"></i>
            Hospital Dashboard
        </a>
    </div>

    <ul class="nav-links">

        <li><a href="dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a></li>

        <li><a href="requests.php"><i class="bi bi-clipboard-check-fill"></i> Requests</a></li>

        <li><a href="appointments.php"><i class="bi bi-calendar-check-fill"></i> Appointments</a></li>

        <li><a href="update_results.php"><i class="bi bi-file-medical-fill"></i> Results</a></li>

        <li><a href="patients.php"><i class="bi bi-people-fill"></i> Patients</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>
<div class="dashboard-header">

    <div>

        <h1>Patient Appointments</h1>

        <p>Manage and monitor all scheduled patient appointments.</p>

    </div>

    <div class="dashboard-date">

        <i class="bi bi-calendar-event"></i>

        <?php echo date("d M Y"); ?>

    </div>

</div>

    <div class="container">
        <div class="card">
<h2 class="card-title">
    <i class="bi bi-calendar-check-fill"></i> Appointments
</h2>
            <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
<tr>
    <th><i class="bi bi-person-fill"></i> Patient</th>
    <th><i class="bi bi-envelope-fill"></i> Email</th>
    <th><i class="bi bi-telephone-fill"></i> Phone</th>
    <th><i class="bi bi-calendar-date-fill"></i> Date</th>
    <th><i class="bi bi-clock-fill"></i> Time</th>
    <th><i class="bi bi-clipboard2-pulse-fill"></i> Type</th>
    <th><i class="bi bi-patch-check-fill"></i> Status</th>
</tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo date('Y-m-d', strtotime($row['appointment_date'])); ?></td>
                        <td><?php echo $row['appointment_time']; ?></td>
                        <td><?php echo ucfirst($row['appointment_type']); ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
            <?php else: ?>
<div class="info" style="text-align:center; padding:30px;">
    <i class="bi bi-calendar-x" style="font-size:45px;"></i>

    <h3 style="margin-top:15px;">No Appointments Found</h3>

    <p>No patient appointments are available at the moment.</p>
</div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Hospital Panel</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
