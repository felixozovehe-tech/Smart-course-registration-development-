<?php
session_start();
include("../includes/db.php");

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

$admin = $_SESSION['admin'];

// Counts (for dashboard stats)
$students_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM students"));
$courses_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM courses"));
$registrations_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM registrations"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:#f4f6f9;">

<!-- Top Navbar -->
<nav class="navbar navbar-dark" style="background:#1f2d3d;">
  <div class="container-fluid">
    <span class="navbar-brand">Admin Panel</span>
    <div>
        <span class="text-white me-3">Welcome, <?php echo $admin; ?></span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <h3 class="mb-4">Dashboard Overview</h3>

    <!-- Stats Cards -->
    <div class="row">

        <div class="col-md-4">
            <div class="card shadow-sm text-center" style="border-radius:15px;">
                <div class="card-body">
                    <h5>Total Students</h5>
                    <h2><?php echo $students_count; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center" style="border-radius:15px;">
                <div class="card-body">
                    <h5>Total Courses</h5>
                    <h2><?php echo $courses_count; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center" style="border-radius:15px;">
                <div class="card-body">
                    <h5>Registrations</h5>
                    <h2><?php echo $registrations_count; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Management Section -->
    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3" style="border-radius:15px;">
                <h5>Manage Students</h5>
                <a href="manage_students.php" class="btn btn-primary mt-2">Open</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3" style="border-radius:15px;">
                <h5>Manage Courses</h5>
                <a href="manage_courses.php" class="btn btn-success mt-2">Open</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3" style="border-radius:15px;">
                <h5>Manage Timetable</h5>
                <a href="manage_timetable.php" class="btn btn-dark mt-2">Open</a>
            </div>
        </div>

    </div>

</div>

<script>
$(document).ready(function(){
    $(".card").hide().fadeIn(800);
});
</script>

</body>
</html>
