<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkAdmin();

$sql = "SELECT * FROM patient ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Details - Admin</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

            <i class="bi bi-people-fill"></i>

            Patient Management

        </h1>

        <p>

            View and manage all registered patients.

        </p>

    </div>

</div>

    <div class="container">
<div class="card">
           <div class="table-header">
<h2 class="card-title">

        <i class="bi bi-people-fill"></i>

        All Registered Patients

    </h2>

    <div class="table-tools">

        <input type="text" id="patientSearch" placeholder="Search patient...">

    </div>

</div>
            <?php if($result->num_rows > 0): ?>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>City</th>
                        <th>Registered Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="patient-row">
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['age']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['city']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php else: ?>
            <p>No patients found.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Admin Panel</p>
    </footer>
<script>

const search=document.getElementById("patientSearch");

if(search){

search.addEventListener("keyup",function(){

let filter=this.value.toLowerCase();

let rows=document.querySelectorAll(".patient-row");

rows.forEach(function(row){

let text=row.innerText.toLowerCase();

row.style.display=text.includes(filter)?"":"none";

});

});

}

</script>
</body>
</html>

<?php $conn->close(); ?>
