<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard - COVID-19 Portal</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
<div class="mobile-navbar">

<div class="logo">
<a href="dashboard.php">
<i class="bi bi-hospital-fill"></i> Hospital
</a>
</div>

<i class="bi bi-list menu-btn"></i>

<div class="mobile-menu">

<a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="requests.php"><i class="bi bi-clipboard-check"></i> Requests</a>

<a href="appointments.php"><i class="bi bi-calendar-check"></i> Appointments</a>

<a href="update_results.php"><i class="bi bi-file-medical"></i> Results</a>

<a href="patients.php"><i class="bi bi-people-fill"></i> Patients</a>

<a href="update_vaccination.php"><i class="bi bi-shield-check"></i> Vaccination</a>

<a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

</div>
<script>

const menuBtn=document.querySelector(".menu-btn");
const mobileMenu=document.querySelector(".mobile-menu");

menuBtn.addEventListener("click",()=>{

mobileMenu.classList.toggle("active");

if(mobileMenu.classList.contains("active")){
menuBtn.className="bi bi-x-lg menu-btn";
}
else{
menuBtn.className="bi bi-list menu-btn";
}

});

</script>
</body>
</html>