<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkPatient();

$patient_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hospital_id = $_POST['hospital_id'];
    $request_type = $_POST['request_type'];

    $sql = "INSERT INTO test_request (patient_id, hospital_id, request_type, status) 
            VALUES ($patient_id, $hospital_id, '$request_type', 'pending')";
    
    if($conn->query($sql) === TRUE) {
        $success = "Request sent successfully! Waiting for hospital approval.";
    } else {
        $error = "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM hospital WHERE status='approved' ORDER BY name ASC";
$hospitals = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Hospitals - COVID-19 Portal</title>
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

        <li><a href="search_hospital.php" class="active"><i class="bi bi-hospital"></i> Hospitals</a></li>

        <li><a href="my_requests.php"><i class="bi bi-clipboard-check-fill"></i> Requests</a></li>

        <li><a href="my_appointments.php"><i class="bi bi-calendar-check-fill"></i> Appointments</a></li>

        <li><a href="view_results.php"><i class="bi bi-file-medical-fill"></i> Results</a></li>

        <li><a href="profile.php"><i class="bi bi-person-fill"></i> Profile</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            Search Hospitals
        </h1>

        <p>
            Find approved hospitals and send COVID-19 test or vaccination requests.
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

        <?php if(isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="grid">
            <?php if($hospitals->num_rows > 0): ?>
                <?php while($row = $hospitals->fetch_assoc()): ?>
                <div class="card">
                    <h3>
                        <i class="bi bi-hospital-fill"></i>
                            <?php echo $row['name']; ?>
                    </h3>
                        <p><i class="bi bi-envelope-fill"></i> <strong>Email:</strong> <?php echo $row['email']; ?></p>

                        <p><i class="bi bi-telephone-fill"></i> <strong>Phone:</strong> <?php echo $row['phone']; ?></p>

                        <p><i class="bi bi-geo-alt-fill"></i> <strong>Address:</strong> <?php echo $row['address']; ?></p>

                        <p><i class="bi bi-buildings-fill"></i> <strong>City:</strong> <?php echo $row['city']; ?></p>
                    
                    <form method="POST">
                        <input type="hidden" name="hospital_id" value="<?php echo $row['id']; ?>">
                        <div class="form-group">
                            <label>
                                <i class="bi bi-clipboard2-pulse-fill"></i>
                                Request Type
                            </label>
                            <select name="request_type" required>
                                <option value="">Select Type</option>
                                <option value="covid_test">COVID-19 Test</option>
                                <option value="vaccination">Vaccination</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-send-fill"></i>
                            Send Request
                        </button>
                    </form>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
            <div class="card" style="grid-column: 1 / -1;">
                <p>No hospitals available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Patient Panel</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
