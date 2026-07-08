<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkHospital();

$hospital_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $result_status = $_POST['result_status'];
    $report_details = $_POST['report_details'];

    $sql = "UPDATE test_request SET result='$result_status', result_date=NOW() WHERE id=$request_id AND hospital_id=$hospital_id";
    if($conn->query($sql) === TRUE) {
        $sql = "INSERT INTO test_result (test_request_id, result, report_details) VALUES ($request_id, '$result_status', '$report_details')";
        $conn->query($sql);
        $success = "Test result updated successfully!";
    }
}

$sql = "SELECT tr.*, p.name, p.email 
        FROM test_request tr 
        JOIN patient p ON tr.patient_id = p.id 
        WHERE tr.hospital_id=$hospital_id AND tr.status='approved' AND tr.result IS NULL
        ORDER BY tr.appointment_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Test Results - Hospital</title>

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

        <h1>Update Test Results</h1>

        <p>Manage and submit COVID-19 test results for approved patients.</p>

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
    <i class="bi bi-file-medical-fill"></i> Pending Test Results
</h2>
            <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
<tr>
    <th><i class="bi bi-person-fill"></i> Patient</th>
    <th><i class="bi bi-envelope-fill"></i> Email</th>
    <th><i class="bi bi-calendar-check-fill"></i> Appointment</th>
    <th><i class="bi bi-gear-fill"></i> Action</th>
</tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['appointment_date']; ?></td>
                        <td>
<button onclick="openModal(<?php echo $row['id']; ?>)" class="btn btn-success">
    <i class="bi bi-file-earmark-medical-fill"></i> Enter Result
</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
            <!-- Modal for entering result -->
<div id="resultModal"
style="
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(15,23,42,.65);
backdrop-filter:blur(5px);
z-index:9999;
padding:30px;
overflow:auto;
">

<div
style="
background:#fff;
margin:40px auto;
padding:35px;
width:100%;
max-width:650px;
border-radius:18px;
box-shadow:0 20px 60px rgba(0,0,0,.25);
animation:fadeIn .3s ease;
">

<h2 class="card-title" style="margin-bottom:25px;">
    <i class="bi bi-file-earmark-medical-fill"></i>
    Enter Test Result
</h2>
                    <form method="POST">
                        <input type="hidden" id="request_id" name="request_id">
                        
                        <div class="form-group">
                            <label>Result Status:</label>
                            <select name="result_status" required>
                                <option value="">Select Result</option>
                                <option value="positive">Positive</option>
                                <option value="negative">Negative</option>
                                <option value="inconclusive">Inconclusive</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Report Details:</label>
                            <textarea name="report_details" required></textarea>
                        </div>

<button type="submit" class="btn btn-success">
    <i class="bi bi-check-circle-fill"></i>
    Submit Result
</button>
<button type="button" class="btn btn-danger" onclick="closeModal()">
    <i class="bi bi-x-circle-fill"></i>
    Cancel
</button>
                    </form>
                </div>
            </div>

            <script>
            function openModal(requestId) {
                document.getElementById('request_id').value = requestId;
                document.getElementById('resultModal').style.display = 'block';
            }
            function closeModal() {
                document.getElementById('resultModal').style.display = 'none';
            }
            window.onclick = function(event) {
                var modal = document.getElementById('resultModal');
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
            </script>

            <?php else: ?>
<div class="info" style="text-align:center;padding:35px;">
    <i class="bi bi-check2-circle" style="font-size:50px;"></i>

    <h3 style="margin-top:15px;">All Results Updated</h3>

    <p>There are no pending COVID-19 test results to submit.</p>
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
