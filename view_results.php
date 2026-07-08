<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkPatient();

$patient_id = $_SESSION['user_id'];

// Get test results
$sql = "SELECT tr.*, h.name as hospital_name, result.result, result.report_details 
        FROM test_request tr 
        JOIN hospital h ON tr.hospital_id = h.id 
        LEFT JOIN test_result result ON tr.id = result.test_request_id
        WHERE tr.patient_id=$patient_id AND tr.result IS NOT NULL
        ORDER BY tr.result_date DESC";
$test_results = $conn->query($sql);

// Get vaccination records
$sql = "SELECT vr.*, h.name as hospital_name, v.name as vaccine_name 
        FROM vaccination_record vr 
        JOIN hospital h ON vr.hospital_id = h.id 
        JOIN vaccine v ON vr.vaccine_id = v.id 
        WHERE vr.patient_id=$patient_id 
        ORDER BY vr.vaccination_date DESC";
$vaccinations = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - COVID-19 Portal</title>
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

        <li><a href="my_requests.php"><i class="bi bi-clipboard-check-fill"></i> Requests</a></li>

        <li><a href="my_appointments.php"><i class="bi bi-calendar-check-fill"></i> Appointments</a></li>

        <li><a href="view_results.php" class="active"><i class="bi bi-file-medical-fill"></i> Results</a></li>

        <li><a href="profile.php"><i class="bi bi-person-fill"></i> Profile</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            My Results
        </h1>

        <p>
            View your COVID-19 test reports and vaccination records.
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
                <i class="bi bi-file-medical-fill"></i>
                    COVID-19 Test Results
            </div>
            <?php if($test_results->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-hospital-fill"></i> Hospital</th>
                        <th><i class="bi bi-calendar-event-fill"></i> Test Date</th>
                        <th><i class="bi bi-patch-check-fill"></i> Result</th>
                        <th><i class="bi bi-file-earmark-medical-fill"></i> Report Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $test_results->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['hospital_name']; ?></td>
                        <td><?php echo $row['result_date']; ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['result']); ?>">
                                <?php echo ucfirst($row['result']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['report_details']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
            <?php else: ?>
            <p style="text-align:center;padding:20px;">
                <i class="bi bi-info-circle-fill"></i>
                    No test results available yet.
            </p>
            <?php endif; ?>
        </div>

        <div class="card" style="margin-top: 30px;">
            <div class="card-title">
                <i class="bi bi-shield-check"></i>
                    Vaccination Records
            </div>
            <?php if($vaccinations->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-hospital-fill"></i> Hospital</th>
                        <th><i class="bi bi-capsule"></i> Vaccine</th>
                        <th><i class="bi bi-123"></i> Dose</th>
                        <th><i class="bi bi-calendar-check-fill"></i> Vaccination Date</th>
                        <th><i class="bi bi-patch-check-fill"></i> Status</th>
                        <th><i class="bi bi-calendar-plus-fill"></i> Next Dose</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $vaccinations->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['hospital_name']; ?></td>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo $row['dose_number']; ?></td>
                        <td><?php echo $row['vaccination_date']; ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['next_dose_date'] ? $row['next_dose_date'] : 'N/A'; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align:center;padding:20px;">
                <i class="bi bi-info-circle-fill"></i>
                    No vaccination records available yet.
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
