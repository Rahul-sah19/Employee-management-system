<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: index.php");

$result = mysqli_query($conn, "SELECT * FROM employees");

include("sidebar.php");
?>

<div class="main-content">

<div id="view-employee-page">

    <div id="employee-table-card">

        <h2 class="employee-list-heading">Employee List</h2>

        <table class="employee-table">
            <tr>
                <th>No.</th> <!-- changed from ID to No. -->
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Salary</th>
                <th>Action</th>
            </tr>

            <?php 
            $count = 1; // ✅ Add this before while loop
            while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $count++; ?></td> <!-- use counter instead of $row['id'] -->
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td>₹ <?php echo $row['salary']; ?></td>
                <td class="action-buttons">
                    <a class="edit-btn" href="edit_employee.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a class="delete-btn" href="delete_employee.php?id=<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>

    </div>

</div>

</div>