<?php
include 'db.php';

$message = "";

if (isset($_POST['generate'])) {

    $employee_id = $_POST['employee_id'];
    $month       = $_POST['month'];
    $year        = $_POST['year'];
    $basic       = $_POST['basic_salary'];
    $bonus       = $_POST['bonus'];
    $deductions  = $_POST['deductions'];

    $net = $basic + $bonus - $deductions;

    mysqli_query($conn, "INSERT INTO payroll 
        (employee_id, month, year, basic_salary, bonus, deductions, net_salary)
        VALUES ('$employee_id','$month','$year','$basic','$bonus','$deductions','$net')"
    );

    $message = "Payroll Generated Successfully!";
}

/* DELETE FUNCTION */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM payroll WHERE id=$id");
    header("Location: payroll.php");
    exit();
}

include("sidebar.php");
?>



<!DOCTYPE html>
<html>
<head>  
    <title>Payroll Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-content">
<div class="payroll-wrapper">

    <!-- Generate Payroll Card -->
    <div class="card payroll-card">
        <h2>Generate Payroll</h2>

        <?php if ($message != "") { ?>
            <p style="color:green; font-weight:bold;">
                <?php echo $message; ?>
            </p>
        <?php } ?>

        <form method="POST">

            <select name="employee_id" required>
                <option value="">Select Employee</option>
                <?php
                $emp = mysqli_query($conn, "SELECT * FROM employees");
                while ($row = mysqli_fetch_assoc($emp)) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>

            <select name="month" required>
                <option value="">Select Month</option>
                <option>January</option>
                <option>February</option>
                <option>March</option>
                <option>April</option>
                <option>May</option>
                <option>June</option>
                <option>July</option>
                <option>August</option>
                <option>September</option>
                <option>October</option>
                <option>November</option>
                <option>December</option>
            </select>

            <input type="number" name="year" placeholder="Year (2026)" required>
            <input type="number" name="basic_salary" placeholder="Basic Salary" required>
            <input type="number" name="bonus" placeholder="Bonus">
            <input type="number" name="deductions" placeholder="Deductions">

            <button type="submit" name="generate">Generate Payroll</button>
        </form>
    </div>

    <!-- Payroll Records Card -->
    <div class="card payroll-card payroll-records">
        <h2>Payroll Records</h2>

        <table>
            <tr>
                <th>Employee</th>
                <th>Month</th>
                <th>Year</th>
                <th>Basic</th>
                <th>Bonus</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Action</th>
            </tr>

            <?php
            $result = mysqli_query($conn, "
                SELECT payroll.*, employees.name 
                FROM payroll 
                JOIN employees ON payroll.employee_id = employees.id
                ORDER BY payroll.id DESC
            ");

            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['month']; ?></td>
                    <td><?php echo $row['year']; ?></td>
                    <td><?php echo $row['basic_salary']; ?></td>
                    <td><?php echo $row['bonus']; ?></td>
                    <td><?php echo $row['deductions']; ?></td>
                    <td><strong><?php echo $row['net_salary']; ?></strong></td>
                    <td>
                        <form method="GET" action="payroll.php" style="display:inline;">
                            <input type="hidden" name="delete" value="<?php echo $row['id']; ?>">
                            <button type="submit"
                                onclick='return confirm("Delete this payroll?")'
                                style="background:#ff4d6d;
                                       color:white;
                                       border:none;
                                       padding:6px 14px;
                                       border-radius:20px;
                                       cursor:pointer;
                                       font-weight:600;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php } ?>

        </table>
    </div>

</div>
</div>

</body>
</html>