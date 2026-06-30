<?php
session_start();
include("includes/db.php");
include("includes/auth.php");

$username = $_SESSION['username'];

// Fetch student details
$student_query = mysqli_query($conn, "SELECT * FROM students WHERE username='$username'");
$student = mysqli_fetch_assoc($student_query);

// Fetch registered courses
$course_query = mysqli_query($conn, "
    SELECT courses.course_code, courses.course_title, timetable.day, timetable.start_time, timetable.end_time
    FROM registrations
    JOIN courses ON registrations.course_id = courses.id
    JOIN timetable ON courses.id = timetable.course_id
    WHERE registrations.username = '$username'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:#f4f6f9;">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#2c3e50;">
  <div class="container-fluid">
    <span class="navbar-brand">Smart Registration</span>
    <div class="d-flex">
      <span class="text-white me-3">Welcome, <?php echo $student['full_name']; ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm" style="border-radius:15px;">
                <div class="card-body text-center">
                    <h5>Register Courses</h5>
                    <a href="register.php" class="btn btn-primary">Go</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm" style="border-radius:15px;">
                <div class="card-body text-center">
                    <h5>View Timetable</h5>
                    <a href="timetable.php" class="btn btn-success">View</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm" style="border-radius:15px;">
                <div class="card-body text-center">
                    <h5>My Courses</h5>
                    <button class="btn btn-info" id="showCourses">Show</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Registered Courses Table -->
    <div class="card shadow" style="border-radius:15px; display:none;" id="coursesSection">
        <div class="card-body">
            <h5 class="mb-3">Registered Courses</h5>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($course_query)){ ?>
                    <tr>
                        <td><?php echo $row['course_code']; ?></td>
                        <td><?php echo $row['course_title']; ?></td>
                        <td><?php echo $row['day']; ?></td>
                        <td><?php echo $row['start_time']; ?></td>
                        <td><?php echo $row['end_time']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
$(document).ready(function(){
    $("#showCourses").click(function(){
        $("#coursesSection").fadeToggle();
    });
});
</script>

</body>
</html>