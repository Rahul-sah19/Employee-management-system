<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit; // important to stop execution
}

// Check if id is set and is a number
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM employees WHERE id=$id");
}

// Redirect back to employee list
header("Location: view_employee.php");
exit;
?>