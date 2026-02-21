<?php
if(!isset($_SESSION)) session_start();
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div class="container">

<div class="sidebar">
    <h2><i class="fa-solid fa-briefcase"></i> EMS</h2>

    <a href="dashboard.php">
        <i class="fa-solid fa-chart-line"></i> Dashboard
    </a>

    <a href="payroll.php">
        <i class="fa-solid fa-money-bill-wave"></i> Payroll
    </a>

    <a href="add_employee.php">
        <i class="fa-solid fa-user-plus"></i> Add Employee
    </a>

    <a href="view_employee.php">
        <i class="fa-solid fa-users"></i> View Employees
    </a>

    <a href="logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</div>