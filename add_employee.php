<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $joining_date = $_POST['joining_date'];

    mysqli_query($conn, "INSERT INTO employees 
    (name,email,phone,department,salary,joining_date)
    VALUES ('$name','$email','$phone','$department','$salary','$joining_date')");

    header("Location: view_employee.php");
}

include("sidebar.php");
?>

<div class="main-content">

<div id="add-employee-page">

    <div id="add-employee-card">
        <h2>Add Employee</h2>

        <form method="POST">

            <div class="ae-group">
                <input type="text" name="name" required>
                <label>Name</label>
            </div>

            <div class="ae-group">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="ae-group">
                <input type="text" name="phone" required>
                <label>Phone</label>
            </div>

            <div class="ae-group">
                <input type="text" name="department" required>
                <label>Department</label>
            </div>

            <div class="ae-group">
                <input type="number" name="salary" required>
                <label>Salary</label>
            </div>

 <div class="ae-group date-row">
    <label>Joining Date</label>
    <input type="date" name="joining_date" required>
</div>

            <button name="submit" class="ae-btn">Add Employee</button>

        </form>

    </div>

</div>

</div>
