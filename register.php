<?php
session_start();
include 'includes/config.php';

$role = isset($_GET['role']) ? $_GET['role'] : 'patient';
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role'];

    // Patient Registration
    if($role == 'patient') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $phone = $_POST['phone'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $pincode = $_POST['pincode'];

        $sql = "INSERT INTO patient (name, email, password, phone, age, gender, address, city, state, pincode)
                VALUES ('$name', '$email', '$password', '$phone', $age, '$gender', '$address', '$city', '$state', '$pincode')";
        
        if($conn->query($sql) === TRUE) {
            $success = "Registration successful! <a href='login.php?role=patient'>Login here</a>";
        } else {
            if(strpos($conn->error, 'Duplicate entry') !== false) {
                $error = "Email already registered!";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
    // Hospital Registration
    elseif($role == 'hospital') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $pincode = $_POST['pincode'];

        $sql = "INSERT INTO hospital (name, email, password, phone, address, city, state, pincode, status)
                VALUES ('$name', '$email', '$password', '$phone', '$address', '$city', '$state', '$pincode', 'pending')";
        
        if($conn->query($sql) === TRUE) {
            $success = "Registration successful! Your hospital is pending admin approval. You will be able to login after approval.";
        } else {
            if(strpos($conn->error, 'Duplicate entry') !== false) {
                $error = "Email already registered!";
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
    <title>Register - COVID-19 Portal</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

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
<?php include '../includes/mobile_auth_navbar.php'; ?>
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
                <i class="bi bi-house-door-fill"></i>
                Home
            </a>
        </li>

    </ul>

</nav>

    <div class="container">
        <div class="form-container">
            <h2 style="text-align:center;color:#667eea;margin-bottom:30px;">
                <i class="bi bi-person-plus-fill"></i>
                    Create New Account
            </h2>

            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if(!$success): ?>
            <form method="POST">
                <div class="form-group">
                    <label>
                        <i class="bi bi-person-badge-fill"></i>
                            Register As
                    </label>
                    <select name="role" required onchange="location = 'register.php?role=' + this.value;">
                        <option value="patient" <?php echo $role == 'patient' ? 'selected' : ''; ?>>Patient</option>
                        <option value="hospital" <?php echo $role == 'hospital' ? 'selected' : ''; ?>>Hospital</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-person-fill"></i>
                            <?php echo $role == 'hospital' ? 'Hospital Name' : 'Full Name'; ?>
                    </label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-envelope-fill"></i>
                            Email Address
                    </label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-lock-fill"></i>
                            Password
                    </label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-telephone-fill"></i>
                            Phone Number
                    </label>
                    <input type="text" name="phone" required>
                </div>

                <?php if($role == 'patient'): ?>
                <div class="form-group">
                    <label>
                        <i class="bi bi-calendar2-week-fill"></i>
                            Age
                    </label>
                    <input type="number" name="age" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-gender-ambiguous"></i>
                            Gender
                    </label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>
                        <i class="bi bi-geo-alt-fill"></i>
                            Address
                    </label>
                    <textarea name="address" required></textarea>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-buildings-fill"></i>
                            City
                    </label>
                    <input type="text" name="city" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-map-fill"></i>
                            State
                    </label>
                    <input type="text" name="state" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-mailbox2"></i>
                            Pincode
                    </label>
                    <input type="text" name="pincode" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-person-check-fill"></i>
                        Register
                </button>
            </form>

            <div class="nav-links">
                <p style="text-align:center;">
                    Already have an account?
                <a href="login.php?role=<?php echo $role; ?>">
                <i class="bi bi-box-arrow-in-right" style = "color: grey"></i>
                    <span style = "color: grey">Login Here</span>
                </a>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 COVID-19 Vaccination & Testing System | Registration Portal</p>
    </footer>
</body>
</html>
