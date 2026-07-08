<?php
// session_start();

// Check if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit();
    }
}

// Check admin login
function checkAdmin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        header("Location: ../index.php");
        exit();
    }
}

// Check hospital login
function checkHospital() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hospital') {
        header("Location: ../index.php");
        exit();
    }
}

// Check patient login
function checkPatient() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
        header("Location: ../index.php");
        exit();
    }
}

// Logout function
function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit();
}

// Get user role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}
?>
