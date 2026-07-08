<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkAdmin();

$report_type = isset($_GET['type']) ? $_GET['type'] : 'date';
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$sql = "SELECT t.*, p.name as patient_name, h.name as hospital_name 
        FROM test_request t 
        JOIN patient p ON t.patient_id = p.id 
        JOIN hospital h ON t.hospital_id = h.id 
        ORDER BY t.requested_date DESC";

if($report_type == 'date') {
    $sql = "SELECT t.*, p.name as patient_name, h.name as hospital_name 
            FROM test_request t 
            JOIN patient p ON t.patient_id = p.id 
            JOIN hospital h ON t.hospital_id = h.id 
            WHERE DATE(t.requested_date) = '$filter_date'
            ORDER BY t.requested_date DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php include '../includes/Admin_mobile.php'; ?>
<nav class="navbar">

    <div class="logo">

        <a href="dashboard.php">

            <i class="bi bi-speedometer2"></i>

            Admin Dashboard

        </a>

    </div>

    <ul class="nav-links">

        <li><a href="dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a></li>

        <li><a href="patients.php"><i class="bi bi-people-fill"></i> Patients</a></li>

        <li><a href="hospitals.php"><i class="bi bi-hospital-fill"></i> Hospitals</a></li>

        <li><a href="vaccines.php"><i class="bi bi-shield-plus"></i> Vaccines</a></li>

        <li><a href="reports.php"><i class="bi bi-file-earmark-bar-graph-fill"></i> Reports</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>

            <i class="bi bi-file-earmark-bar-graph-fill"></i>

            Reports

        </h1>

        <p>

            Generate and print COVID-19 test reports.

        </p>

    </div>

</div>
    <div class="container">
        <div class="card">
<h2 class="card-title">

    <i class="bi bi-funnel-fill"></i>

    Filter Reports

</h2>
                <form method="GET" class="report-filter">
                    <label>Report Type:</label>
                    <select name="type" onchange="this.form.submit();">
                        <option value="date" <?php echo $report_type == 'date' ? 'selected' : ''; ?>>Date Wise</option>
                        <option value="all" <?php echo $report_type == 'all' ? 'selected' : ''; ?>>All Reports</option>
                    </select>
                </div>

                <?php if($report_type == 'date'): ?>
                <div>
                    <label>Select Date:</label>
                    <input type="date" name="date" value="<?php echo $filter_date; ?>" required>
                </div>
                <?php endif; ?>

                <button type="submit">Generate Report</button>
                <button type="button" onclick="window.print();" class="btn btn-success">Print Report</button>
            </form>
        </div>

            <div class="card report-table-card">
<div class="table-header">

    <h2 class="card-title">

        <i class="bi bi-table"></i>

        Test Requests Report

    </h2>

</div>
            <?php if($result->num_rows > 0): ?>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Hospital Name</th>
                        <th>Request Type</th>
                        <th>Status</th>
                        <th>Requested Date</th>
                        <th>Appointment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['patient_name']; ?></td>
                        <td><?php echo $row['hospital_name']; ?></td>
                        <td><?php echo ucfirst($row['request_type']); ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['requested_date']; ?></td>
                        <td><?php echo $row['appointment_date'] ? $row['appointment_date'] : 'N/A'; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php else: ?>
            <p>No test requests found for the selected filter.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Admin Panel </p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
