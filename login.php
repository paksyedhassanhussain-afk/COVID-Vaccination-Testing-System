<?php
session_start();
include 'includes/config.php';

$role = isset($_GET['role']) ? $_GET['role'] : 'patient';
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Admin Login
    if($role == 'admin') {
        $sql = "SELECT * FROM admin WHERE email='$email'";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if(($password = $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = 'admin';
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Admin not found!";
        }
    }
    // Hospital Login
    elseif($role == 'hospital') {
        $sql = "SELECT * FROM hospital WHERE email='$email'";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if($row['status'] != 'approved') {
                $error = "Your hospital account is not approved yet!";
            } elseif(($password = $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = 'hospital';
                header("Location: hospital/dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Hospital not found!";
        }
    }
    // Patient Login
    elseif($role == 'patient') {
        $sql = "SELECT * FROM patient WHERE email='$email'";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if(($password = $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = 'patient';
                header("Location: patient/dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Patient not found!";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - COVID-19 Portal</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
<?php include 'includes/mobile_auth_navbar.php'; ?>
   <nav class="navbar">

    <div class="logo">

        <a href="index.php">

            <i class="bi bi-shield-check"></i>

            COVID-19 Portal

        </a>

    </div>

    <ul class="nav-links">

        <li>

            <a href="index.php">

                <i class="bi bi-arrow-left-circle"></i>

                Back to Home

            </a>

        </li>

    </ul>

</nav>

    <div class="container">
        <div class="form-container">
           <h2 class="login-title">

    <i class="bi bi-person-circle"></i>

    Login to Your Account

</h2>
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
              <div class="form-group">

    <label>
        <i class="bi bi-person-badge"></i>
        Login As
    </label>

    <select name="role" required onchange="location='login.php?role='+this.value;">

        <option value="patient" <?php echo $role == 'patient' ? 'selected' : ''; ?>>
            Patient
        </option>

        <option value="hospital" <?php echo $role == 'hospital' ? 'selected' : ''; ?>>
            Hospital
        </option>

        <option value="admin" <?php echo $role == 'admin' ? 'selected' : ''; ?>>
            Administrator
        </option>

    </select>

</div>

<div class="form-group">

    <label>
        <i class="bi bi-envelope-fill"></i>
        Email Address
    </label>

    <input
        type="email"
        name="email"
        placeholder="Enter your email address"
        required
    >

</div>

<div class="form-group">

    <label>
        <i class="bi bi-lock-fill"></i>
        Password
    </label>

    <input
        type="password"
        name="password"
        placeholder="Enter your password"
        required
    >

</div>

<button type="submit" class="btn login-btn">
    <i class="bi bi-box-arrow-in-right"></i>
    Login
</button>
            </form>

            <?php if($role != 'admin'): ?>
<div class="register-link">

    <p>
        Don't have an account?
    </p>

    <a href="register.php?role=<?php echo $role; ?>" class="btn btn-success">

        <i class="bi bi-person-plus-fill"></i>

        Register Now

    </a>

</div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 COVID-19 Vaccination & Testing System. All rights reserved.</p>
    </footer>
</body>
</html>
