<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkHospital();

$hospital_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vaccination_record_id = $_POST['vaccination_id'];
    $vaccination_status = $_POST['vaccination_status'];
    $next_dose_date = $_POST['next_dose_date'];

    $sql = "UPDATE vaccination_record SET status='$vaccination_status', next_dose_date='$next_dose_date' WHERE id=$vaccination_record_id AND hospital_id=$hospital_id";
    if($conn->query($sql) === TRUE) {
        $success = "Vaccination status updated successfully!";
    }
}

$sql = "SELECT vr.*, p.name, p.email, v.name as vaccine_name
        FROM vaccination_record vr 
        JOIN patient p ON vr.patient_id = p.id 
        JOIN vaccine v ON vr.vaccine_id = v.id 
        WHERE vr.hospital_id=$hospital_id 
        ORDER BY vr.vaccination_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Vaccination Status - Hospital</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

        <li>
            <a href="update_vaccination.php" class="active">
                <i class="bi bi-shield-check"></i> Vaccination
            </a>
        </li>

        <li><a href="patients.php"><i class="bi bi-people-fill"></i> Patients</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            <i class="bi bi-shield-check"></i>
            Update Vaccination Status
        </h1>

        <p>
            Update patient vaccination records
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
            <div class="card-title">
                <i class="bi bi-shield-check"></i>
                     accination Records
            </div>
            <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-person-fill"></i> Patient</th>
                        <th><i class="bi bi-envelope-fill"></i> Email</th>
                        <th><i class="bi bi-capsule"></i> Vaccine</th>
                        <th><i class="bi bi-123"></i> Dose</th>
                        <th><i class="bi bi-calendar-check"></i> Vaccination Date</th>
                        <th><i class="bi bi-patch-check-fill"></i> Status</th>
                        <th><i class="bi bi-calendar-plus"></i> Next Dose</th>
                        <th><i class="bi bi-gear-fill"></i> Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo $row['dose_number']; ?></td>
                        <td><?php echo $row['vaccination_date']; ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['next_dose_date'] ? $row['next_dose_date'] : 'N/A'; ?></td>
                        <td>
                            <button onclick="openModal(<?php echo $row['id']; ?>)"
                                class="btn btn-success"
                                style="padding:8px 14px; font-size:0.9em;">
                                <i class="bi bi-pencil-square"></i> Update
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

            <!-- Modal for updating vaccination -->
            <div id="vaccinationModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
                <div style="background:white; margin:50px auto; padding:30px; width:90%; max-width:600px; border-radius:8px;">
                    <h3>
                        <i class="bi bi-shield-check"></i>
                            Update Vaccination Status
                    </h3>
                    <form method="POST">
                        <input type="hidden" id="vaccination_id" name="vaccination_id">
                        
                        <div class="form-group">
                            <label>Vaccination Status:</label>
                            <select name="vaccination_status" required>
                                <option value="">Select Status</option>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Next Dose Date (if applicable):</label>
                            <input type="date" name="next_dose_date">
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle-fill"></i> Update
                        </button>
                        <button type="button" class="btn btn-danger" onclick="closeModal()">
                            <i class="bi bi-x-circle-fill"></i> Cancel
                        </button>
                    </form>
                </div>
            </div>

            <script>
            function openModal(vaccinationId) {
                document.getElementById('vaccination_id').value = vaccinationId;
                document.getElementById('vaccinationModal').style.display = 'block';
            }
            function closeModal() {
                document.getElementById('vaccinationModal').style.display = 'none';
            }
            window.onclick = function(event) {
                var modal = document.getElementById('vaccinationModal');
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
            </script>

            <?php else: ?>
            <div style="text-align:center;padding:40px;color:#777;">
                <i class="bi bi-shield-x" style="font-size:55px;color:#bbb;"></i>
                    <h3>No Vaccination Records Found</h3>
                    <p>There are currently no vaccination records available.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Hospital Panel</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
