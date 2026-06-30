<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Course Registration</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:#f5f7fa;">

<nav class="navbar navbar-expand-lg navbar-dark" style="background:#2c3e50;">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Smart Registration</a>

        <div class="d-flex">
            <?php if(isset($_SESSION['username'])){ ?>
                <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
                <a href="register.php" class="btn btn-primary btn-sm me-2">Register</a>
                <a href="timetable.php" class="btn btn-success btn-sm me-2">Timetable</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php } ?>
        </div>
    </div>
</nav>

<div class="container mt-4">