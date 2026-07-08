<?php
include 'includes/config.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO admin (username, email, password, name) VALUES ('$username', '$email', '$password_hash', '$name')";
        
        if($conn->query($sql) === TRUE) {
            $success = "Admin account created successfully! You can now <a href='login.php?role=admin'>login as Admin</a>";
        } else {
            if(strpos($conn->error, 'Duplicate entry') !== false) {
                $error = "Username or Email already exists!";
            } else {
                $error = "Error: " . $conn->error;
            }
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
    <title>Admin Setup - COVID-19 Portal</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<!-- Mobile navbar -->


<!-- desktop navbar -->
<nav class="navbar">

    <div class="logo">

        <a href="setup.php">

            <i class="bi bi-arrow-left-circle-fill"></i>

            Back to Setup

        </a>

    </div>

</nav>

    <div class="container">
        <div class="form-container" style="margin-top: 50px;">
            <h2 style="text-align:center;color:#667eea;margin-bottom:30px;">

                <i class="bi bi-person-gear"></i>

                    Admin Account Setup

            </h2>
            <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
            <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label><i class="bi bi-person-fill"></i> Admin Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-envelope-fill"></i> Admin Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-person-badge-fill"></i> Admin Full Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-lock-fill"></i> Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-shield-lock-fill"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-person-check-fill"></i>
                        Create Admin Account
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Admin Setup</p>
    </footer>
</body>
</html>
