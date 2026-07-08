<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkAdmin();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$vaccine_id = isset($_GET['id']) ? $_GET['id'] : '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['vaccine_name'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $sql = "INSERT INTO vaccine (name, description, quantity, status) VALUES ('$name', '$description', $quantity, '$status')";
    if($conn->query($sql) === TRUE) {
        $success = "Vaccine added successfully!";
    }
}

if($action == 'delete' && $vaccine_id) {
    $sql = "DELETE FROM vaccine WHERE id=$vaccine_id";
    if($conn->query($sql) === TRUE) {
        $success = "Vaccine deleted successfully!";
    }
}

$sql = "SELECT * FROM vaccine ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccine Management - Admin</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

            <i class="bi bi-shield-plus"></i>

            Vaccine Management

        </h1>

        <p>

            Add, update and manage available vaccines.

        </p>

    </div>

</div>

    <div class="container">
        <?php if(isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

<div class="form-container vaccine-form">
<h2 class="card-title">

    <i class="bi bi-plus-circle-fill"></i>

    Add New Vaccine

</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Vaccine Name:</label>
                    <input type="text" name="vaccine_name" required>
                </div>

                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" required>
                </div>

                <div class="form-group">
                    <label>Status:</label>
                    <select name="status" required>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>

                <button type="submit">Add Vaccine</button>
            </form>
        </div>

<div class="card vaccine-table">
            <div class="table-header">

    <h2 class="card-title">

        <i class="bi bi-capsule"></i>

        Available Vaccines

    </h2>

    <div class="table-tools">

        <input type="text" id="vaccineSearch" placeholder="Search vaccine...">

    </div>

</div>
            <?php if($result->num_rows > 0): ?>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Vaccine Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="vaccine-row">
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo substr($row['description'], 0, 50) . '...'; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>
                            <span class="status status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
<a href="vaccines.php?action=delete&id=<?php echo $row['id']; ?>"
   class="btn btn-danger"
   onclick="return confirm('Are you sure?')">

    <i class="bi bi-trash-fill"></i>

    Delete

</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php else: ?>
            <p>No vaccines added yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System | Admin Panel </p>
    </footer>
<script>

const vaccineSearch=document.getElementById("vaccineSearch");

if(vaccineSearch){

vaccineSearch.addEventListener("keyup",function(){

let filter=this.value.toLowerCase();

document.querySelectorAll(".vaccine-row").forEach(function(row){

row.style.display=row.innerText.toLowerCase().includes(filter)?"":"none";

});

});

}

</script>
</body>
</html>

<?php $conn->close(); ?>
