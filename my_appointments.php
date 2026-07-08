<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkPatient();

$patient_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hospital_id = $_POST['hospital_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $appointment_type = $_POST['appointment_type'];

    $sql = "INSERT INTO appointment (patient_id, hospital_id, appointment_date, appointment_time, appointment_type, status) 
            VALUES ($patient_id, $hospital_id, '$appointment_date', '$appointment_time', '$appointment_type', 'booked')";
    
    if($conn->query($sql) === TRUE) {
        $success = "Appointment booked successfully!";
    }
}

// Get approved test requests for booking
$sql = "SELECT DISTINCT tr.hospital_id, h.name as hospital_name 
        FROM test_request tr 
        JOIN hospital h ON tr.hospital_id = h.id 
        WHERE tr.patient_id=$patient_id AND tr.status='approved'";
$approved_hospitals = $conn->query($sql);

// Get my appointments
$sql = "SELECT a.*, h.name as hospital_name, h.phone, h.email 
        FROM appointment a 
        JOIN hospital h ON a.hospital_id = h.id 
        WHERE a.patient_id=$patient_id 
        ORDER BY a.appointment_date DESC";
$appointments = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - COVID-19 Portal</title>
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

        <li><a href="my_appointments.php" class="active"><i class="bi bi-calendar-check-fill"></i> Appointments</a></li>

        <li><a href="view_results.php"><i class="bi bi-file-medical-fill"></i> Results</a></li>

        <li><a href="profile.php"><i class="bi bi-person-fill"></i> Profile</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            My Appointments
        </h1>

        <p>
            Book and manage your hospital appointments.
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

        <?php if($approved_hospitals->num_rows > 0): ?>
        <div class="form-container" style="max-width: 600px;">
            <h3>
                <i class="bi bi-calendar-plus-fill"></i>
                Book New Appointment
            </h3>
            <form method="POST">
                <div class="form-group">
                    <label><i class="bi bi-hospital-fill"></i> Select Hospital</label>
                    <select name="hospital_id" required>
                        <option value="">Select Hospital</option>
                        <?php $approved_hospitals = $conn->query($sql); ?>
                        <?php while($hospital = $approved_hospitals->fetch_assoc()): ?>
                        <option value="<?php echo $hospital['hospital_id']; ?>"><?php echo $hospital['hospital_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-calendar-event-fill"></i> Appointment Date</label>
                    <input type="date" name="appointment_date" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-clock-fill"></i> Appointment Time</label>
                    <input type="time" name="appointment_time" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-clipboard2-pulse-fill"></i> Appointment Type</label>
                    <select name="appointment_type" required>
                        <option value="">Select Type</option>
                        <option value="covid_test">COVID-19 Test</option>
                        <option value="vaccination">Vaccination</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-calendar-check-fill"></i>
                    Book Appointment
                </button>
            </form>
        </div>
        <?php endif; ?>

        <div class="card" style="margin-top: 30px;">
            <div class="card-title">
                <i class="bi bi-calendar2-check-fill"></i>
                    My Booked Appointments
            </div>
            <?php if($appointments->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-hospital-fill"></i> Hospital</th>
                        <th><i class="bi bi-clipboard2-pulse-fill"></i> Type</th>
                        <th><i class="bi bi-calendar-event-fill"></i> Date</th>
                        <th><i class="bi bi-clock-fill"></i> Time</th>
                        <th><i class="bi bi-patch-check-fill"></i> Status</th>
                        <th><i class="bi bi-telephone-fill"></i> Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['hospital_name']; ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $row['appointment_type'])); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($row['appointment_date'])); ?></td>
                        <td><?php echo $row['appointment_time']; ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['phone'] . ' / ' . $row['email']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
            <?php else: ?>
            <p style="text-align:center;padding:20px;">

                <i class="bi bi-info-circle-fill"></i>

                    No appointments booked yet.

                <br><br>

                <a href="search_hospital.php" class="btn">

                    <i class="bi bi-hospital"></i>

                    Request From Hospital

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
