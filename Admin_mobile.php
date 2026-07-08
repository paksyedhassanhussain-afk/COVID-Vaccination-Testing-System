<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - COVID-19 Portal</title>

    <link rel="stylesheet" href="../assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
<div class="mobile-navbar">

<div class="logo">
<a href="dashboard.php">
<i class="bi bi-shield-lock-fill"></i> Admin
</a>
</div>

<i class="bi bi-list menu-btn"></i>

<div class="mobile-menu">

<a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="hospitals.php"><i class="bi bi-hospital"></i> Hospitals</a>

<a href="vaccines.php"><i class="bi bi-capsule-pill"></i> Vaccines</a>

<a href="reports.php"><i class="bi bi-graph-up"></i> Reports</a>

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