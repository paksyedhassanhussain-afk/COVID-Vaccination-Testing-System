<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkPatient();

$patient_id = $_SESSION['user_id'];

$sql = "SELECT tr.*, h.name as hospital_name, h.phone, h.email 
        FROM test_request tr 
        JOIN hospital h ON tr.hospital_id = h.id 
        WHERE tr.patient_id=$patient_id 
        ORDER BY tr.requested_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - COVID-19 Portal</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php include '../includes/Patient_mobile.php'; ?>
<nav class="navbar">

    <div class="logo">
        <a href="dashboard.php">
            <i class="bi bi-person-circle"></i>
            Patient Dashboard
        </a>
    </div>

    <ul class="nav-links">

        <li><a href="dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a></li>

        <li><a href="search_hospital.php"><i class="bi bi-hospital"></i> Hospitals</a></li>

        <li><a href="my_requests.php" class="active"><i class="bi bi-clipboard-check-fill"></i> Requests</a></li>

        <li><a href="my_appointments.php"><i class="bi bi-calendar-check-fill"></i> Appointments</a></li>

        <li><a href="view_results.php"><i class="bi bi-file-medical-fill"></i> Results</a></li>

        <li><a href="profile.php"><i class="bi bi-person-fill"></i> Profile</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            My Requests
        </h1>

        <p>
            Track the status of your COVID-19 test and vaccination requests.
        </p>

    </div>

    <div class="dashboard-date">

        <i class="bi bi-calendar-event"></i>

        <?php echo date("d M Y"); ?>

    </div>

</div>

    <div class="container">
        <div class="card">
            <div class="card-title">
                <i class="bi bi-clipboard-check-fill"></i>
                Request Status
            </div>
            <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <th><i class="bi bi-hospital-fill"></i> Hospital</th>
                    <th><i class="bi bi-clipboard2-pulse-fill"></i> Request Type</th>
                    <th><i class="bi bi-patch-check-fill"></i> Status</th>
                    <th><i class="bi bi-calendar-event"></i> Requested Date</th>
                    <th><i class="bi bi-calendar-check-fill"></i> Appointment Date</th>
                    <th><i class="bi bi-telephone-fill"></i> Contact</th>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['hospital_name']; ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $row['request_type'])); ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['requested_date']; ?></td>
                        <td><?php echo $row['appointment_date'] ? $row['appointment_date'] : 'Pending'; ?></td>
                        <td><?php echo $row['phone'] . ' / ' . $row['email']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
            <?php else: ?>
            <p style="text-align:center;padding:20px;">

                <i class="bi bi-info-circle-fill"></i>

                    No requests found.

                <br><br>

                <a href="search_hospital.php" class="btn">

                <i class="bi bi-plus-circle-fill"></i>

                   Send New Request

                </a>

            </p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Patient Panel</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
