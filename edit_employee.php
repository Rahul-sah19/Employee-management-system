<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: index.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM employees WHERE id=$id"));

if(isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE employees SET 
    name='$_POST[name]',
    email='$_POST[email]',
    department='$_POST[department]',
    salary='$_POST[salary]'
    WHERE id=$id");

    header("Location: view_employee.php");
}
?>

<link rel="stylesheet" href="style.css">
<?php include("sidebar.php"); ?>

<div class="main-content">
    <div id="edit-employee-wrapper">
        <div id="edit-employee-card">
            <h2>Edit Employee</h2>
            <form method="POST">
                <div class="ee-group">
                    <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
                    <label>Name</label>
                </div>

                <div class="ee-group">
                    <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
                    <label>Email</label>
                </div>

                <div class="ee-group">
                    <input type="text" name="department" value="<?php echo $data['department']; ?>" required>
                    <label>Department</label>
                </div>

                <div class="ee-group">
                    <input type="number" name="salary" value="<?php echo $data['salary']; ?>" required>
                    <label>Salary</label>
                </div>

                <button type="submit" name="update" class="ee-btn">Update</button>
            </form>
        </div>
    </div>
</div>