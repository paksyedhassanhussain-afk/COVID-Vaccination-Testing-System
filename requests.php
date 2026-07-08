<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkHospital();

$hospital_id = $_SESSION['user_id'];
$action = isset($_GET['action']) ? $_GET['action'] : '';
$request_id = isset($_GET['id']) ? $_GET['id'] : '';

if($action == 'approve' && $request_id) {
    $appointment_date = isset($_POST['appointment_date']) ? $_POST['appointment_date'] : date('Y-m-d');
    $sql = "UPDATE test_request SET status='approved', appointment_date='$appointment_date' WHERE id=$request_id AND hospital_id=$hospital_id";
    if($conn->query($sql) === TRUE) {
        $success = "Request approved successfully!";
    }
}

if($action == 'reject' && $request_id) {
    $sql = "UPDATE test_request SET status='rejected' WHERE id=$request_id AND hospital_id=$hospital_id";
    if($conn->query($sql) === TRUE) {
        $success = "Request rejected successfully!";
    }
}

$sql = "SELECT tr.*, p.name, p.email, p.phone 
        FROM test_request tr 
        JOIN patient p ON tr.patient_id = p.id 
        WHERE tr.hospital_id=$hospital_id 
        ORDER BY tr.requested_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Requests - Hospital</title>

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

        <h1>Patient Requests</h1>

        <p>

            Review, approve and manage patient requests.

        </p>

    </div>

    <div class="dashboard-date">

        <i class="bi bi-calendar-event"></i>

        <?php echo date("d M Y"); ?>

    </div>

</div>
    <div class="container">
        <?php if(isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

<div class="card">
<h2 class="card-title">

<i class="bi bi-clipboard-check-fill"></i>

Patient Requests

</h2>
            <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th><i class="bi bi-person-fill"></i> Patient</th>
                        <th><i class="bi bi-envelope-fill"></i> Email</th>
                        <th><i class="bi bi-telephone-fill"></i> Phone</th>
                        <th><i class="bi bi-file-medical-fill"></i> Type</th>
                        <th><i class="bi bi-check-circle-fill"></i> Status</th>
                        <th><i class="bi bi-calendar3"></i> Date</th>
                        <th><i class="bi bi-gear-fill"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo ucfirst($row['request_type']); ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['requested_date']; ?></td>
                        <td style="white-space: nowrap;">
                            <?php if($row['status'] == 'pending'): ?>
                                <form method="POST" action="requests.php?action=approve&id=<?php echo $row['id']; ?>" style="display: inline;">
                                    <input type="date" name="appointment_date" required style="padding: 5px; width: 120px;">
                                    <button type="submit" class="btn btn-success" style="padding: 8px 12px; font-size: 0.9em;">Approve</button>
                                </form>
                                <a href="requests.php?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding: 8px 12px; font-size: 0.9em;" onclick="return confirm('Are you sure?')">Reject</a>
                            <?php else: ?>
                                <span class="status status-<?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
            <?php else: ?>
            <p>No patient requests found.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Hospital Panel</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
