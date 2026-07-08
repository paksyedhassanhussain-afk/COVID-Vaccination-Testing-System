<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkAdmin();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$hospital_id = isset($_GET['id']) ? $_GET['id'] : '';

if($action == 'approve' && $hospital_id) {
    $sql = "UPDATE hospital SET status='approved' WHERE id=$hospital_id";
    if($conn->query($sql) === TRUE) {
        $success = "Hospital approved successfully!";
    }
}

if($action == 'reject' && $hospital_id) {
    $sql = "DELETE FROM hospital WHERE id=$hospital_id";
    if($conn->query($sql) === TRUE) {
        $success = "Hospital request rejected!";
    }
}

$sql = "SELECT * FROM hospital ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management - Admin</title>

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

            <i class="bi bi-hospital-fill"></i>

            Hospital Management

        </h1>

        <p>

            Review, approve and manage hospital registrations.

        </p>

    </div>

</div>

    <div class="container">
        <?php if(isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card">
<div class="table-header">

    <h2 class="card-title">

        <i class="bi bi-building"></i>

        Hospital Registrations

    </h2>

    <div class="table-tools">

        <input type="text" id="hospitalSearch" placeholder="Search hospitals...">

    </div>

</div>
            <?php if($result->num_rows > 0): ?>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hospital-row">
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['city']; ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['status'] == 'pending'): ?>
<a href="hospitals.php?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success">
    <i class="bi bi-check-circle-fill"></i>
    Approve
</a>

<a href="hospitals.php?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-danger">
    <i class="bi bi-x-circle-fill"></i>
    Reject
</a>
                            <?php else: ?>
                                <span class="status status-approved">Approved</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php else: ?>
            <p>No hospitals registered yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Admin Panel</p>
    </footer>
<script>

const hospitalSearch=document.getElementById("hospitalSearch");

if(hospitalSearch){

hospitalSearch.addEventListener("keyup",function(){

let filter=this.value.toLowerCase();

document.querySelectorAll(".hospital-row").forEach(function(row){

row.style.display=row.innerText.toLowerCase().includes(filter)?"":"none";

});

});

}

</script>
</body>
</html>

<?php $conn->close(); ?>
