<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: index.php");
include("sidebar.php");


// Queries
$totalEmp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM employees"));
$totalSalary = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(salary) as total_salary FROM employees"));
$topEmployee = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name, salary FROM employees ORDER BY salary DESC LIMIT 1"));
$rankedEmployees = mysqli_query($conn, "SELECT name, salary FROM employees ORDER BY salary DESC");
?>

<div id="main-dashboard" class="main-content">
    <h2 id="dashboard-title">Dashboard</h2>

    <!-- Dashboard Cards -->
    <div id="dashboard-cards" class="cards">
        <div id="total-employees" class="card">
            <h3>Total Employees</h3>
            <p><?php echo $totalEmp['total']; ?></p>
        </div>

        <div id="total-salary" class="card">
            <h3>Total Salary Expense</h3>
            <p>Rs <?php echo $totalSalary['total_salary'] ?? 0; ?></p>
        </div>

        <div id="highest-paid" class="card">
            <h3>Highest Paid Employee</h3>
            <?php if($topEmployee) { ?>
                <p><?php echo $topEmployee['name']; ?> <br> Rs <?php echo $topEmployee['salary']; ?></p>
            <?php } ?>
        </div>
    </div>

    <!-- Employee Ranking Table -->
    <h3 id="ranking-title">Salary Ranking</h3>
    <table id="ranking-table">
        <tr>
            <th>Rank</th>
            <th>Name</th>
            <th>Salary</th>
        </tr>
        <?php
        $rank = 1;
        while($row = mysqli_fetch_assoc($rankedEmployees)) { ?>
        <tr>
            <td><?php echo $rank++; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['salary']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
