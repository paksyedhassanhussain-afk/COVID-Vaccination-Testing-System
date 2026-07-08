<?php
session_start();
include '../includes/config.php';
include '../includes/session.php';


checkPatient();

$patient_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get patient info
$sql = "SELECT * FROM patient WHERE id=$patient_id";
$result = $conn->query($sql);
$patient = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    $sql = "UPDATE patient SET name='$name', phone='$phone', age=$age, gender='$gender', 
            address='$address', city='$city', state='$state', pincode='$pincode' 
            WHERE id=$patient_id";
    
    if($conn->query($sql) === TRUE) {
        $success = "Profile updated successfully!";
        // Update session
        $_SESSION['username'] = $name;
        // Refresh patient data
        $sql = "SELECT * FROM patient WHERE id=$patient_id";
        $result = $conn->query($sql);
        $patient = $result->fetch_assoc();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - COVID-19 Portal</title>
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

        <li><a href="view_results.php"><i class="bi bi-file-medical-fill"></i> Results</a></li>

        <li><a href="profile.php" class="active"><i class="bi bi-person-fill"></i> Profile</a></li>

        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>

    </ul>

</nav>

<div class="dashboard-header">

    <div>

        <h1>
            My Profile
        </h1>

        <p>
            Update and manage your personal information.
        </p>

    </div>

    <div class="dashboard-date">

        <i class="bi bi-calendar-event"></i>

        <?php echo date("d M Y"); ?>

    </div>

</div>

    <div class="container">
        <?php if($success): ?>
        <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container" style="max-width: 600px;">
            <h3>
                <i class="bi bi-person-lines-fill"></i>
                    Personal Information
            </h3>
            <form method="POST">
                <div class="form-group">
                    <label><i class="bi bi-person-fill"></i> Full Name</label>
                    <input type="text" name="name" value="<?php echo $patient['name']; ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-envelope-fill"></i> Email</label>
                    <input type="email" value="<?php echo $patient['email']; ?>" readonly style="background: #f0f0f0;">
                </div>

                <div class="form-group">
                    <label><i class="bi bi-telephone-fill"></i> Phone Number</label>
                    <input type="text" name="phone" value="<?php echo $patient['phone']; ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-calendar2-week-fill"></i> Age</label>
                    <input type="number" name="age" value="<?php echo $patient['age']; ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-gender-ambiguous"></i> Gender</label>
                    <select name="gender" required>
                        <option value="Male" <?php echo $patient['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo $patient['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo $patient['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-geo-alt-fill"></i> Address</label>
                    <textarea name="address" required><?php echo $patient['address']; ?></textarea>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-buildings-fill"></i> City</label>
                    <input type="text" name="city" value="<?php echo $patient['city']; ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-map-fill"></i> State</label>
                    <input type="text" name="state" value="<?php echo $patient['state']; ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-mailbox2"></i> Pincode</label>
                    <input type="text" name="pincode" value="<?php echo $patient['pincode']; ?>" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle-fill"></i>
                        Update Profile
                </button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Patient Panel</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
